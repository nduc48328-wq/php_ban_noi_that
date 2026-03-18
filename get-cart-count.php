<?php
require_once __DIR__ . '/core/functions.php';
header('Content-Type: application/json; charset=utf-8');
$count = getCartCount();
echo json_encode(['count' => (int)$count]);
