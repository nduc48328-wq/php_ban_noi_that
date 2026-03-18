<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';

$db = new Database();
$pdo = $db->getPdo();

echo "====== FIX ORDERS TABLE ======\n\n";

try {
    // 1. Check if users table exists
    echo "1. Checking users table...\n";
    $result = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($result->rowCount() === 0) {
        echo "   Creating users table...\n";
        $pdo->exec("
            CREATE TABLE users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                first_name VARCHAR(255),
                last_name VARCHAR(255),
                email VARCHAR(255) NOT NULL UNIQUE,
                phone VARCHAR(20),
                password_hash VARCHAR(255) NOT NULL,
                provider VARCHAR(50),
                provider_id VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        echo "   OK: Users table created\n";
    } else {
        echo "   OK: Users table exists\n";
    }

    // 2. Check user_id column in orders
    echo "\n2. Checking orders.user_id column...\n";
    $result = $pdo->query("SHOW COLUMNS FROM orders LIKE 'user_id'");
    if ($result->rowCount() === 0) {
        echo "   Adding user_id column to orders...\n";
        $pdo->exec("ALTER TABLE orders ADD COLUMN user_id INT NULL AFTER id");
        $pdo->exec("ALTER TABLE orders ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL");
        echo "   OK: user_id column added\n";
    } else {
        echo "   OK: user_id column exists\n";
    }

    // 3. Check test user
    echo "\n3. Checking test user...\n";
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute(['ngothanhphuchau2104200@gmail.com']);
    
    if ($stmt->rowCount() === 0) {
        echo "   Creating test user...\n";
        $hash = password_hash('123456', PASSWORD_BCRYPT);
        $stmt2 = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, password_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt2->execute(['Ngo', 'Thanh Phuc Hau', 'ngothanhphuchau2104200@gmail.com', '0123456789', $hash]);
        $userId = $pdo->lastInsertId();
        echo "   OK: Test user created (ID: " . $userId . ")\n";
    } else {
        $row = $stmt->fetch();
        $userId = $row['id'];
        echo "   OK: Test user exists (ID: " . $userId . ")\n";
    }

    // 4. Create sample orders
    echo "\n4. Creating sample orders...\n";
    $stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM orders WHERE user_id = ?");
    $stmt->execute([$userId]);
    $count = $stmt->fetch()['cnt'];
    
    if ($count === 0) {
        echo "   Adding 3 sample orders...\n";
        
        // Order 1
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, email, address, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, 'Ngo Thanh Phuc Hau', '0123456789', 'ngothanhphuchau2104200@gmail.com', '123 Duong Le Loi', 39900000, 'completed', date('Y-m-d H:i:s', strtotime('-15 days'))]);
        $orderId1 = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$orderId1, 1, 1, 39900000]);
        
        // Order 2
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, email, address, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, 'Ngo Thanh Phuc Hau', '0123456789', 'ngothanhphuchau2104200@gmail.com', '123 Duong Le Loi', 27990000, 'processing', date('Y-m-d H:i:s', strtotime('-7 days'))]);
        $orderId2 = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$orderId2, 4, 2, 2890000]);
        $stmt->execute([$orderId2, 5, 1, 7200000]);
        
        // Order 3
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, email, address, total_price, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, 'Ngo Thanh Phuc Hau', '0123456789', 'ngothanhphuchau2104200@gmail.com', '123 Duong Le Loi', 14500000, 'pending', date('Y-m-d H:i:s', strtotime('-2 days'))]);
        $orderId3 = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$orderId3, 13, 1, 14500000]);
        
        echo "   OK: 3 sample orders created\n";
    } else {
        echo "   INFO: User already has " . $count . " orders\n";
    }

    echo "\n====== SUCCESS ======\n\n";
    echo "Test User:\n";
    echo "  Email: ngothanhphuchau2104200@gmail.com\n";
    echo "  Password: 123456\n\n";

} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>
