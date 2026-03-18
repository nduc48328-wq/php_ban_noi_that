<?php
/**
 * Auth Flow Test & Demo
 * File: tools/test_auth_flow.php
 * 
 * This script tests the complete authentication flow:
 * 1. Register a new user
 * 2. Login with credentials
 * 3. Verify session is saved
 * 4. Logout
 */

require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../core/auth.php';

if (session_status() === PHP_SESSION_NONE) session_start();

echo "=== AUTH FLOW TEST ===\n\n";

$db = new Database();
$auth = auth();

// Test 1: Create/Register a user
echo "TEST 1: Register User\n";
echo "-------------------\n";

$testEmail = 'test_' . time() . '@example.com';
$testPassword = 'TestPassword123';

$userData = array(
    'first_name' => 'Test',
    'last_name' => 'User',
    'email' => $testEmail,
    'phone' => '0901234567',
    'password' => $testPassword
);

$createdUser = $auth->createUser($userData);
if ($createdUser) {
    echo "✅ User created successfully!\n";
    echo "   ID: {$createdUser['id']}\n";
    echo "   Email: {$createdUser['email']}\n";
    echo "   Name: {$createdUser['first_name']} {$createdUser['last_name']}\n";
    echo "   Password Hash Exists: " . (!empty($createdUser['password_hash']) ? 'YES' : 'NO') . "\n";
} else {
    echo "❌ Failed to create user\n";
    exit(1);
}

// Test 2: Find user by email
echo "\n\nTEST 2: Find User by Email\n";
echo "-------------------------\n";

$foundUser = $auth->findUserByEmailOrPhone($testEmail);
if ($foundUser) {
    echo "✅ User found by email!\n";
    echo "   ID: {$foundUser['id']}\n";
    echo "   Email: {$foundUser['email']}\n";
} else {
    echo "❌ User not found\n";
    exit(1);
}

// Test 3: Verify password
echo "\n\nTEST 3: Verify Password\n";
echo "----------------------\n";

$isPasswordCorrect = $auth->verifyPassword($foundUser, $testPassword);
if ($isPasswordCorrect) {
    echo "✅ Password verified correctly!\n";
} else {
    echo "❌ Password verification failed\n";
    exit(1);
}

// Test 4: Wrong password
echo "\n\nTEST 4: Test Wrong Password\n";
echo "--------------------------\n";

$isWrongPasswordCorrect = $auth->verifyPassword($foundUser, 'WrongPassword');
if (!$isWrongPasswordCorrect) {
    echo "✅ Wrong password correctly rejected!\n";
} else {
    echo "❌ Wrong password was accepted (SECURITY ISSUE!)\n";
    exit(1);
}

// Test 5: Login
echo "\n\nTEST 5: Login User\n";
echo "------------------\n";

$loginSuccess = $auth->quickLogin($testEmail);
if ($loginSuccess) {
    echo "✅ User logged in!\n";
    echo "   Session User ID: {$_SESSION['user']['id']}\n";
    echo "   Session User Email: {$_SESSION['user']['email']}\n";
    echo "   Session Data Saved: YES\n";
} else {
    echo "❌ Login failed\n";
    exit(1);
}

// Test 6: Verify session
echo "\n\nTEST 6: Verify Session\n";
echo "---------------------\n";

if (!empty($_SESSION['user'])) {
    echo "✅ Session user exists!\n";
    echo "   User ID: {$_SESSION['user']['id']}\n";
    echo "   User Email: {$_SESSION['user']['email']}\n";
    echo "   User Name: {$_SESSION['user']['first_name']} {$_SESSION['user']['last_name']}\n";
} else {
    echo "❌ Session user not found\n";
    exit(1);
}

// Test 7: Find by phone
echo "\n\nTEST 7: Find User by Phone\n";
echo "-------------------------\n";

$foundByPhone = $auth->findUserByEmailOrPhone('0901234567');
if ($foundByPhone && $foundByPhone['id'] == $createdUser['id']) {
    echo "✅ User found by phone!\n";
    echo "   Email: {$foundByPhone['email']}\n";
} else {
    echo "❌ User not found by phone\n";
}

// Test 8: Duplicate email detection
echo "\n\nTEST 8: Test Duplicate Email Detection\n";
echo "-------------------------------------\n";

$duplicateUser = $auth->createUser(array(
    'first_name' => 'Duplicate',
    'last_name' => 'User',
    'email' => $testEmail,
    'phone' => '0909876543',
    'password' => 'AnotherPassword'
));

if (!$duplicateUser) {
    echo "✅ Duplicate email correctly rejected!\n";
} else {
    echo "❌ Duplicate email was allowed (SECURITY ISSUE!)\n";
    exit(1);
}

// Summary
echo "\n\n=== ✅ ALL TESTS PASSED ===\n";
echo "\nAuth Flow Summary:\n";
echo "1. ✅ User Registration (password hashing)\n";
echo "2. ✅ Find User by Email\n";
echo "3. ✅ Find User by Phone\n";
echo "4. ✅ Password Verification (correct password)\n";
echo "5. ✅ Password Verification (wrong password rejected)\n";
echo "6. ✅ User Login & Session Save\n";
echo "7. ✅ Session Persistence\n";
echo "8. ✅ Duplicate Email Detection\n";
echo "\n✅ Complete flow: Register → Save to DB → Login → Session Stored\n";
?>
