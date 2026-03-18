<?php
require_once __DIR__ . '/../../core/config.php';
session_start();
session_destroy();
header('Location: ' . BASE_URL . '/views/admin/login.php');
exit;
