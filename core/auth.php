<?php
require_once __DIR__ . '/database_new.php';

class Auth {
    private $db;
    public function __construct() {
        $this->db = new Database();
    }

    public function findUserByEmailOrPhone($identifier) {
        $sql = "SELECT * FROM users WHERE email = ? OR phone = ? LIMIT 1";
        return $this->db->queryOne($sql, [$identifier, $identifier]);
    }

    public function createUser($data) {
        $exists = $this->findUserByEmailOrPhone($data['email'] ?? $data['phone'] ?? '');
        if ($exists) return false;
        $passwordHash = isset($data['password']) && $data['password'] !== '' ? password_hash($data['password'], PASSWORD_DEFAULT) : null;
        $sql = "INSERT INTO users (first_name, last_name, email, phone, password_hash, provider, provider_id, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        $this->db->execute($sql, [
            $data['first_name'] ?? null,
            $data['last_name'] ?? null,
            $data['email'] ?? null,
            $data['phone'] ?? null,
            $passwordHash,
            $data['provider'] ?? null,
            $data['provider_id'] ?? null,
        ]);
        return $this->db->queryOne("SELECT * FROM users WHERE id = LAST_INSERT_ID() LIMIT 1");
    }

    public function verifyPassword($user, $password) {
        if (!$user) return false;
        if (empty($user['password_hash'])) return false;
        return password_verify($password, $user['password_hash']);
    }

    public function loginById($id) {
        $user = $this->db->queryOne("SELECT * FROM users WHERE id = ? LIMIT 1", [$id]);
        if ($user) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    public function quickLogin($identifier) {
        $user = $this->findUserByEmailOrPhone($identifier);
        if ($user) {
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    // Create or return existing user from social provider (provider, provider_id, name, email)
    public function findOrCreateFromProvider($provider, $providerId, $fullName = '', $email = null) {
        $user = $this->db->queryOne("SELECT * FROM users WHERE provider = ? AND provider_id = ? LIMIT 1", [$provider, $providerId]);
        if ($user) return $user;
        // split name
        $first = null; $last = null;
        if ($fullName) {
            $parts = explode(' ', $fullName);
            $first = array_shift($parts);
            $last = implode(' ', $parts);
        }
        $this->db->execute("INSERT INTO users (first_name, last_name, email, provider, provider_id, created_at) VALUES (?, ?, ?, ?, ?, NOW())",
            [$first, $last, $email, $provider, $providerId]
        );
        return $this->db->queryOne("SELECT * FROM users WHERE provider = ? AND provider_id = ? LIMIT 1", [$provider, $providerId]);
    }
}

// Helper function for legacy code
function auth() {
    static $a;
    if (!$a) $a = new Auth();
    return $a;
}

?>