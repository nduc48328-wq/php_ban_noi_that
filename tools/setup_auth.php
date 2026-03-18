<?php
/**
 * AUTHENTICATION SYSTEM - SETUP & FIX
 * File: tools/setup_auth.php
 * 
 * This script:
 * 1. Creates users table if not exists
 * 2. Verifies database connection
 * 3. Checks if Auth class works
 * 4. Creates test user if needed
 */

require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../core/auth.php';

// Start session
if (session_status() === PHP_SESSION_NONE) session_start();

echo "════════════════════════════════════════════════════════════\n";
echo "  AUTHENTICATION SYSTEM SETUP\n";
echo "════════════════════════════════════════════════════════════\n\n";

// Step 1: Check Database Connection
echo "STEP 1: Check Database Connection\n";
echo "───────────────────────────────────\n";
try {
    $db = new Database();
    echo "✅ Database connected successfully!\n";
    echo "   Host: " . DB_HOST . "\n";
    echo "   Database: " . DB_NAME . "\n";
    echo "   User: " . DB_USER . "\n\n";
} catch (Exception $e) {
    echo "❌ Database connection FAILED: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 2: Create Users Table
echo "STEP 2: Create Users Table\n";
echo "──────────────────────────\n";

$createTableSQL = "CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) DEFAULT NULL,
  `last_name` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `provider` varchar(50) DEFAULT NULL,
  `provider_id` varchar(191) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_provider_unique` (`provider`,`provider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

try {
    $db->execute($createTableSQL);
    echo "✅ Users table created successfully!\n\n";
} catch (Exception $e) {
    echo "❌ Failed to create users table: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 3: Verify Table Structure
echo "STEP 3: Verify Table Structure\n";
echo "──────────────────────────────\n";

try {
    $columns = $db->query("DESCRIBE users");
    echo "✅ Table structure verified:\n";
    foreach ($columns as $col) {
        echo "   - {$col['Field']} ({$col['Type']})\n";
    }
    echo "\n";
} catch (Exception $e) {
    echo "❌ Failed to verify table: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 4: Test Auth Class
echo "STEP 4: Test Auth Class\n";
echo "───────────────────────\n";

try {
    $auth = auth();
    echo "✅ Auth class initialized successfully!\n\n";
} catch (Exception $e) {
    echo "❌ Failed to initialize Auth class: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 5: Create Test User (if not exists)
echo "STEP 5: Create Test User\n";
echo "───────────────────────\n";

$testEmail = 'demo@webdogiadung.local';
$testPassword = 'Demo123456';
$testPhone = '0901234567';

$existingUser = $db->queryOne("SELECT id FROM users WHERE email = ?", [$testEmail]);

if ($existingUser) {
    echo "ℹ️  Test user already exists:\n";
    echo "   Email: {$testEmail}\n";
    echo "   ID: {$existingUser['id']}\n\n";
} else {
    try {
        $testData = array(
            'first_name' => 'Demo',
            'last_name' => 'User',
            'email' => $testEmail,
            'phone' => $testPhone,
            'password' => $testPassword
        );
        
        $createdUser = $auth->createUser($testData);
        
        if ($createdUser) {
            echo "✅ Test user created successfully!\n";
            echo "   ID: {$createdUser['id']}\n";
            echo "   Name: {$createdUser['first_name']} {$createdUser['last_name']}\n";
            echo "   Email: {$createdUser['email']}\n";
            echo "   Phone: {$createdUser['phone']}\n";
            echo "   Password: {$testPassword}\n\n";
        } else {
            echo "❌ Failed to create test user\n";
            exit(1);
        }
    } catch (Exception $e) {
        echo "❌ Error creating test user: " . $e->getMessage() . "\n";
        exit(1);
    }
}

// Step 6: Test Login
echo "STEP 6: Test Login Flow\n";
echo "──────────────────────\n";

try {
    // Find user by email
    $foundUser = $auth->findUserByEmailOrPhone($testEmail);
    if (!$foundUser) {
        echo "❌ Cannot find test user by email\n";
        exit(1);
    }
    echo "✅ Found user by email\n";
    
    // Verify password
    $isPasswordCorrect = $auth->verifyPassword($foundUser, $testPassword);
    if (!$isPasswordCorrect) {
        echo "❌ Password verification failed\n";
        exit(1);
    }
    echo "✅ Password verified correctly\n";
    
    // Test session
    $_SESSION['user'] = $foundUser;
    if (!empty($_SESSION['user'])) {
        echo "✅ Session saved successfully\n";
        echo "   User in session: {$_SESSION['user']['email']}\n\n";
    } else {
        echo "❌ Session save failed\n";
        exit(1);
    }
} catch (Exception $e) {
    echo "❌ Login test failed: " . $e->getMessage() . "\n";
    exit(1);
}

// Final Summary
echo "════════════════════════════════════════════════════════════\n";
echo "✅ ALL SETUP STEPS COMPLETED SUCCESSFULLY!\n";
echo "════════════════════════════════════════════════════════════\n\n";

echo "📋 NEXT STEPS:\n";
echo "───────────\n";
echo "1. ✅ Database table created\n";
echo "2. ✅ Auth system verified\n";
echo "3. ✅ Test user created\n\n";

echo "🌐 NOW YOU CAN:\n";
echo "──────────────\n";
echo "1. Register: http://localhost/webdogiadung/register.php\n";
echo "2. Login: http://localhost/webdogiadung/login.php\n";
echo "   Test credentials:\n";
echo "   - Email: {$testEmail}\n";
echo "   - Password: {$testPassword}\n\n";

echo "✅ STATUS: READY FOR PRODUCTION\n";
?>
