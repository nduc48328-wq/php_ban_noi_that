<?php
class Order {
    private $db;
    public function __construct($db){ $this->db = $db; }

    // Ensure status history table exists
    private function ensureHistoryTable(){
        $sql = "CREATE TABLE IF NOT EXISTS order_status_history (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            status VARCHAR(50) NOT NULL,
            note TEXT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX(order_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        try { $this->db->execute($sql); } catch (Exception $e) { /* ignore */ }
    }

    // Simple examples for admin
    public function all(){
        // Return all orders, newest first. Admin UI highlights recent 'pending' orders separately.
        return $this->db->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
    }

    public function find($id){
        $order = $this->db->queryOne("SELECT * FROM orders WHERE id = ?", [$id]);
        if ($order) {
            // include product name and image for admin display
            $order['items'] = $this->db->query("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?", [$id])->fetchAll();
            // Load status history
            $this->ensureHistoryTable();
            $order['history'] = $this->getStatusHistory($id);
        }
        return $order;
    }

    public function getByUserId($userId){
        $stmt = $this->db->query("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC", [$userId]);
        return $stmt->fetchAll();
    }

    // Get orders by user's email (for orders placed without login)
    public function getByEmail($email){
        $stmt = $this->db->query("SELECT * FROM orders WHERE email = ? AND user_id IS NULL ORDER BY created_at DESC", [$email]);
        return $stmt->fetchAll();
    }

    // Return minimal order rows for a given status (id and created_at)
    public function getOrdersByStatus($status){
        $stmt = $this->db->query("SELECT id, created_at FROM orders WHERE status = ?", [$status]);
        return $stmt->fetchAll();
    }

    public function updateStatus($id, $status, $note = null){
        // Update status and append history. Also set paid_at if completed.
        $this->ensureHistoryTable();
        $id = (int)$id; // Ensure ID is integer
        
        // Normalize status inputs to canonical values
        $status = trim(strtolower($status));
        $normalize = [
            'new' => 'pending', 'new_order' => 'pending',
            'pending' => 'pending',
            'processing' => 'processing', 'process' => 'processing',
            'packing' => 'packing', 'prepare' => 'packing', 'prepared' => 'packing',
            'shipped' => 'shipping', 'shipping' => 'shipping',
            'delivered' => 'completed', 'completed' => 'completed', 'done' => 'completed',
            'cancel' => 'cancelled', 'cancelled' => 'cancelled', 'canceled' => 'cancelled'
        ];
        if (isset($normalize[$status])) $status = $normalize[$status];
        
        $now = date('Y-m-d H:i:s');
        
        try {
            $pdo = $this->db->getPdo();
            
            // Update the status
            $updateSql = "UPDATE orders SET status = ? WHERE id = ?";
            $stmt = $pdo->prepare($updateSql);
            $executed = $stmt->execute([$status, $id]);
            
            if (!$executed) {
                error_log("Failed to execute UPDATE for order $id");
                return false;
            }
            
            // Check if any rows were actually updated
            $rowCount = $stmt->rowCount();
            error_log("Order $id status update: $rowCount rows affected, new status: $status");
            
            if ($rowCount > 0) {
                // If moved to completed, mark paid_at if not set
                if ($status === 'completed'){
                    try { 
                        $stmt2 = $pdo->prepare("UPDATE orders SET paid_at = COALESCE(paid_at, ?) WHERE id = ?");
                        $stmt2->execute([$now, $id]); 
                    } catch (Exception $e) {
                        error_log("Failed to set paid_at: " . $e->getMessage());
                    }
                }
                
                // Record in history
                $this->addStatusHistory($id, $status, $note);
                return true;
            }
            
            error_log("Order $id not found or status unchanged");
            return false;
            
        } catch (Exception $e) {
            error_log("Order status update failed for ID $id: " . $e->getMessage());
            return false;
        }
    }

    public function addStatusHistory($orderId, $status, $note = null){
        $this->ensureHistoryTable();
        try{
            return $this->db->execute("INSERT INTO order_status_history (order_id, status, note, created_at) VALUES (?, ?, ?, NOW())", [$orderId, $status, $note]);
        } catch (Exception $e){
            return false;
        }
    }

    public function getStatusHistory($orderId){
        $this->ensureHistoryTable();
        $stmt = $this->db->query("SELECT * FROM order_status_history WHERE order_id = ? ORDER BY created_at ASC", [$orderId]);
        return $stmt->fetchAll();
    }

    // Auto-update statuses across orders following the configured timeline.
    // Timeline in seconds: pending->processing (60s), processing->packing (5m), packing->shipping (15m), shipping->completed (60m)
    public function autoUpdateStatuses(){
        // Auto-update disabled to allow manual control
        /*
        $transitions = [
            'pending' => ['processing', 60],
            'processing' => ['packing', 5 * 60],
            'packing' => ['shipping', 15 * 60],
            'shipping' => ['completed', 60 * 60],
        ];
        $now = time();
        foreach($transitions as $cur => [$next, $delay]){
            $rows = $this->getOrdersByStatus($cur);
            foreach($rows as $r){
                $ts = strtotime($r['created_at']);
                if ($now - $ts >= $delay){
                    $this->updateStatus($r['id'], $next, 'Auto-transition');
                }
            }
        }
        */
    }

    /**
     * Create order with items (transaction)
     * $items = [ ['product_id'=>int,'quantity'=>int,'price'=>int], ... ]
     */
    public function create($customer_name, $phone, $address, $total_price, $items, $email = null, $user_id = null){
        $pdo = $this->db->getPdo();
        try{
            $pdo->beginTransaction();
            
            // Try to insert with user_id first, if fails then without user_id
            try {
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, email, address, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$user_id, $customer_name, $phone, $email, $address, $total_price, 'pending']);
            } catch (Exception $inner) {
                // If user_id column doesn't exist, insert without it
                $stmt = $pdo->prepare("INSERT INTO orders (customer_name, phone, email, address, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$customer_name, $phone, $email, $address, $total_price, 'pending']);
            }
            
            $orderId = $pdo->lastInsertId();
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            foreach($items as $it){
                $stmtItem->execute([$orderId, $it['product_id'], $it['quantity'], $it['price']]);
            }
            $pdo->commit();
            return $orderId;
        } catch (Exception $e){
            $pdo->rollBack();
            // Log error for debugging
            error_log("Order creation failed: " . $e->getMessage());
            $_SESSION['order_error'] = $e->getMessage();
            return false;
        }
    }
    /**
     * Get sales data for the last $days days
     * Returns array of [date => 'YYYY-MM-DD', revenue => float]
     */
    public function getSalesData($days = 7){
        $days = (int)$days;
        $sql = "SELECT DATE(created_at) as date, SUM(total_price) as revenue 
                FROM orders 
                WHERE status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(created_at) 
                ORDER BY date ASC";
        $stmt = $this->db->query($sql, [$days]);
        $data = $stmt->fetchAll();
        
        // Fill in missing days with 0 revenue
        $result = [];
        $endDate = new DateTime();
        $startDate = (new DateTime())->modify("-$days days");
        
        // Create a map of existing data
        $salesMap = [];
        foreach($data as $row){
            $salesMap[$row['date']] = $row['revenue'];
        }
        
        for($i = 0; $i <= $days; $i++){
            $d = (clone $startDate)->modify("+$i days");
            $dateStr = $d->format('Y-m-d');
            $result[] = [
                'date' => $dateStr,
                'revenue' => $salesMap[$dateStr] ?? 0
            ];
        }
        
        return $result;
    }
}
?>
