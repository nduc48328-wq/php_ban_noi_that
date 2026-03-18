<?php
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/auth.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$provider = $_GET['provider'] ?? 'google';
// This is a simulated social-login endpoint for local development.
// In production, you'd use the provider's OAuth flow.
$provider = strtolower($provider);
// Create a deterministic provider id for demo purposes
$providerId = 'sim-' . $provider . '-' . uniqid();
$fakeEmail = $provider . '.user+' . rand(1000,9999) . '@example.com';
$fullName = ucfirst($provider) . ' User';

$user = auth()->findOrCreateFromProvider($provider, $providerId, $fullName, $fakeEmail);
if ($user) {
    $_SESSION['user'] = $user;
    $_SESSION['flash_message'] = "Đăng nhập bằng $provider thành công";
}
header('Location: ' . BASE_URL);
exit;
?>