<?php
class User {
    private $db;
    public function __construct($db){
        // $db is Database instance
        $this->db = $db;
    }

    // ========== ADMIN METHODS ==========
    
    // Find admin user by username
    public function findAdminByUsername($username){
        return $this->db->queryOne("SELECT * FROM admin_users WHERE username = ?", [$username]);
    }

    // Get all registered users (for admin)
    public function getAllUsers() {
        return $this->db->query("SELECT * FROM users ORDER BY created_at DESC");
    }

    // Static convenience wrapper
    public static function findAdmin($username){
        require_once __DIR__ . '/../core/database_new.php';
        $db = new Database();
        $u = new self($db);
        return $u->findAdminByUsername($username);
    }
    
    // ========== CUSTOMER METHODS ==========
    
    /**
     * Register a new customer user
     */
    public function register($email, $password, $name, $phone = null, $address = null) {
        // Check if email already exists
        $existing = $this->db->queryOne("SELECT id FROM users WHERE email = ?", [$email]);
        if ($existing) {
            return ['success' => false, 'message' => 'Email đã được sử dụng'];
        }
        
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Generate email verification token
        $verificationToken = bin2hex(random_bytes(32));
        
        // Insert user
        $sql = "INSERT INTO users (email, password, name, phone, address, email_verification_token) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $this->db->execute($sql, [$email, $hashedPassword, $name, $phone, $address, $verificationToken]);
        
        $userId = $this->db->lastInsertId();
        
        return [
            'success' => true, 
            'user_id' => $userId,
            'verification_token' => $verificationToken
        ];
    }
    
    /**
     * Verify email with token
     */
    public function verifyEmail($token) {
        $user = $this->db->queryOne(
            "SELECT id FROM users WHERE email_verification_token = ? AND email_verified = 0", 
            [$token]
        );
        
        if (!$user) {
            return false;
        }
        
        $this->db->execute(
            "UPDATE users SET email_verified = 1, email_verification_token = NULL WHERE id = ?",
            [$user['id']]
        );
        
        return true;
    }
    
    /**
     * Login customer user
     */
    public function login($email, $password) {
        $user = $this->db->queryOne("SELECT * FROM users WHERE email = ?", [$email]);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng'];
        }
        
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Email hoặc mật khẩu không đúng'];
        }
        
        if (!$user['email_verified']) {
            return ['success' => false, 'message' => 'Vui lòng xác thực email trước khi đăng nhập'];
        }
        
        // Remove sensitive data
        unset($user['password']);
        unset($user['email_verification_token']);
        
        return ['success' => true, 'user' => $user];
    }
    
    /**
     * Get user by ID
     */
    public function getById($id) {
        $user = $this->db->queryOne("SELECT * FROM users WHERE id = ?", [$id]);
        if ($user) {
            unset($user['password']);
            unset($user['email_verification_token']);
        }
        return $user;
    }
    
    /**
     * Update user profile
     */
    public function update($id, $data) {
        $fields = [];
        $values = [];
        
        if (isset($data['name'])) {
            $fields[] = 'name = ?';
            $values[] = $data['name'];
        }
        if (isset($data['phone'])) {
            $fields[] = 'phone = ?';
            $values[] = $data['phone'];
        }
        if (isset($data['address'])) {
            $fields[] = 'address = ?';
            $values[] = $data['address'];
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $values[] = $id;
        $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
        
        return $this->db->execute($sql, $values);
    }
    
    /**
     * Change password
     */
    public function changePassword($id, $oldPassword, $newPassword) {
        $user = $this->db->queryOne("SELECT password FROM users WHERE id = ?", [$id]);
        
        if (!$user || !password_verify($oldPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Mật khẩu cũ không đúng'];
        }
        
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->execute("UPDATE users SET password = ? WHERE id = ?", [$hashedPassword, $id]);
        
        return ['success' => true];
    }
    
    /**
     * Create password reset token
     */
    public function createPasswordResetToken($email) {
        $user = $this->db->queryOne("SELECT id FROM users WHERE email = ?", [$email]);
        
        if (!$user) {
            return ['success' => false, 'message' => 'Email không tồn tại'];
        }
        
        // Delete old tokens
        $this->db->execute("DELETE FROM password_resets WHERE email = ?", [$email]);
        
        // Create new token
        $token = bin2hex(random_bytes(32));
        $this->db->execute(
            "INSERT INTO password_resets (email, token) VALUES (?, ?)",
            [$email, $token]
        );
        
        return ['success' => true, 'token' => $token];
    }
    
    /**
     * Reset password with token
     */
    public function resetPassword($token, $newPassword) {
        // Check if token exists and is not expired (24 hours)
        $reset = $this->db->queryOne(
            "SELECT email FROM password_resets 
             WHERE token = ? AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)",
            [$token]
        );
        
        if (!$reset) {
            return ['success' => false, 'message' => 'Token không hợp lệ hoặc đã hết hạn'];
        }
        
        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->db->execute(
            "UPDATE users SET password = ? WHERE email = ?",
            [$hashedPassword, $reset['email']]
        );
        
        // Delete used token
        $this->db->execute("DELETE FROM password_resets WHERE token = ?", [$token]);
        
        return ['success' => true];
    }
    
    /**
     * Get user's orders
     */
    public function getOrders($userId) {
        return $this->db->query(
            "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
            [$userId]
        );
    }
}
?>
