<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';

session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}

$db = new Database();

// Mapping of synonyms to canonical statuses
$map = [
    'pending' => ['new','new_order','pending'],
    'processing' => ['processing','process'],
    'packing' => ['packing','prepare','prepared'],
    'shipping' => ['shipping','shipped'],
    'completed' => ['completed','delivered','done'],
    'cancelled' => ['cancelled','cancel','canceled']
];

$results = [];
foreach($map as $target => $sources){
    $list = implode(',', array_map(function($s){ return "'" . strtolower($s) . "'"; }, $sources));
    // Use LOWER(status) to match case-insensitive
    $sql = "UPDATE orders SET status = ? WHERE LOWER(status) IN ($list)";
    $stmt = $db->execute($sql, [$target]);
    // get affected rows count using a safe select (some DB wrappers don't return affected rows)
    $countRow = $db->queryOne("SELECT COUNT(*) AS c FROM orders WHERE status = ?", [$target]);
    $results[$target] = (int)($countRow['c'] ?? 0);
}

?><!doctype html>
<html>
<head><meta charset="utf-8"><title>Normalize Order Statuses</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin">
<?php include __DIR__ . '/header.php'; ?>
<main class="admin-main" style="padding:24px;">
  <h2>Chuẩn hóa trạng thái đơn hàng</h2>
  <p>Đã cập nhật trạng thái các đơn hàng sang các giá trị chuẩn:</p>
  <ul>
  <?php foreach($results as $status => $cnt): ?>
    <li><strong><?= htmlspecialchars($status) ?></strong>: <?= $cnt ?> đơn</li>
  <?php endforeach; ?>
  </ul>
  <p><a class="btn" href="<?= BASE_URL ?>/views/admin/orders.php">Quay về Đơn hàng</a></p>
</main>
</body>
</html>
