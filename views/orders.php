<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../models/Order.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Giả sử user đã đăng nhập, lấy email từ session
$email = $_SESSION['user']['email'] ?? '';
$db = new Database();
$orderModel = new Order($db);
$orders = $email ? $db->query("SELECT * FROM orders WHERE email = ? ORDER BY created_at DESC", [$email])->fetchAll() : [];
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Lịch sử đơn hàng</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <style>
    .orders-history-box {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 24px rgba(15,23,36,0.08);
      padding: 32px 36px;
      max-width: 820px;
      margin: 40px auto;
      font-family: 'Inter', Arial, sans-serif;
    }
    .orders-history-title {
      font-size: 2rem;
      font-weight: 800;
      color: #2ecc71;
      margin-bottom: 24px;
      text-align: center;
    }
    .orders-history-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 18px;
    }
    .orders-history-table th, .orders-history-table td {
      padding: 10px 8px;
      text-align: left;
      border-bottom: 1px solid #f3efe9;
      font-size: 1rem;
    }
    .orders-history-table th {
      background: #f9f9f9;
      color: #888;
      font-weight: 700;
    }
    .orders-history-table td {
      color: #333;
    }
    .orders-history-status {
      display: inline-block;
      background: #f7e7c3;
      color: #b48a3a;
      border-radius: 8px;
      padding: 4px 16px;
      font-weight: 700;
      font-size: 1rem;
    }
    .orders-history-empty {
      text-align: center;
      color: #888;
      font-size: 1.15rem;
      margin: 32px 0;
    }
    @media (max-width: 800px) {
      .orders-history-box { padding: 18px 8px; }
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/layouts/header.php'; ?>
  <main class="container" style="padding-top:60px;">
    <div class="orders-history-box">
      <div class="orders-history-title">Lịch sử đơn hàng</div>
      <?php if (empty($orders)): ?>
        <div class="orders-history-empty">Bạn chưa có đơn hàng nào.</div>
      <?php else: ?>
        <table class="orders-history-table">
          <thead><tr><th>Mã đơn hàng</th><th>Ngày đặt</th><th>Trạng thái</th><th>Tổng tiền</th></tr></thead>
          <tbody>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td>ORD-<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></td>
                <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                <td><span class="orders-history-status"><?= htmlspecialchars($order['status'] ?? 'Đang xử lý') ?></span></td>
                <td><?= number_format($order['total_price'],0,',','.') ?> đ</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
