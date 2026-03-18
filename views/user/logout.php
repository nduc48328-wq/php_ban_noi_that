<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../core/config.php';

// Unset user session
if (isset($_SESSION['user'])) {
    unset($_SESSION['user']);
}

// Redirect to home or login page
header('Location: ' . BASE_URL . '/views/user/login.php');
exit;
