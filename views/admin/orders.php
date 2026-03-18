<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../core/functions.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}
$db = new Database();
$orderModel = new Order($db);
$successMsg = null;

// Run auto-update on each admin load (lightweight)
// $orderModel->autoUpdateStatuses();

if (isset($_GET['id'])){
    $order = $orderModel->find((int)$_GET['id']);
}
else {
    $orders = $orderModel->all();
}

// Count new orders to notify admin (pending and created within NEW_WINDOW seconds)
$newWindow = 300; // 5 minutes
$newOrdersCount = $db->queryOne("SELECT COUNT(*) AS c FROM orders WHERE status = 'pending' AND UNIX_TIMESTAMP() - UNIX_TIMESTAMP(created_at) <= ?", [$newWindow])['c'] ?? 0;

// Handle status update from admin detail view
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])){
  $oid = (int)$_POST['order_id'];
  $newStatus = trim($_POST['status'] ?? 'pending');
  // Debug: log the update attempt
  error_log("Admin updating order $oid to status: $newStatus");
  $result = $orderModel->updateStatus($oid, $newStatus);
  error_log("Update result: " . ($result ? 'success' : 'failed'));
  // Refresh the order data after update
  $order = $orderModel->find($oid);
  // Show success message
  $successMsg = "Trạng thái đã được cập nhật thành công!";
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Đơn hàng</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin">
  <?php include __DIR__ . '/header.php'; ?>
  <?php if (!empty($successMsg)): ?>
    <div style="background:linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);border:2px solid #10b981;padding:16px 24px;margin:24px auto;border-radius:12px;color:#065f46;max-width:1400px;box-shadow:0 4px 12px rgba(16, 185, 129, 0.2);">
      <strong style="font-size:1.1rem;">✓ Thành công:</strong> <?= htmlspecialchars($successMsg) ?>
    </div>
  <?php endif; ?>
  <?php if ($newOrdersCount > 0): ?>
    <div style="background:linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);border:2px solid #f59e0b;padding:16px 24px;margin:24px auto;border-radius:12px;max-width:1400px;box-shadow:0 4px 12px rgba(245, 158, 11, 0.2);">
      <strong style="color:#92400e;font-size:1.1rem;">🔔 Có <?= (int)$newOrdersCount ?> đơn hàng mới</strong> — kiểm tra ngay hoặc làm mới trang để xem chi tiết.
    </div>
  <?php endif; ?>
  <main class="admin-main container" style="padding:32px 0 60px;">
    <?php if (!empty($order)): ?>
      <div style="margin-bottom:24px;">
        <h1 style="font-size:2.2rem;font-weight:800;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;margin-bottom:8px;">
          Đơn hàng #<?= $order['id'] ?>
        </h1>
        <?php 
          $statusColors = [
            'pending' => ['bg' => 'linear-gradient(135deg, #fef3c7 0%, #fde68a 100%)', 'text' => '#92400e', 'label' => 'Mới / Chờ xử lý'],
            'processing' => ['bg' => 'linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%)', 'text' => '#1e40af', 'label' => 'Đang xử lý'],
            'packing' => ['bg' => 'linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%)', 'text' => '#3730a3', 'label' => 'Chuẩn bị'],
            'shipping' => ['bg' => 'linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%)', 'text' => '#5b21b6', 'label' => 'Đang giao'],
            'completed' => ['bg' => 'linear-gradient(135deg, #fce4ec 0%, #f8bbd0 100%)', 'text' => '#ad1457', 'label' => 'Giao thành công'],
            'cancelled' => ['bg' => 'linear-gradient(135deg, #fee2e2 0%, #fecaca 100%)', 'text' => '#991b1b', 'label' => 'Đã hủy']
          ];
          $currentStatus = $statusColors[$order['status'] ?? 'pending'] ?? $statusColors['pending'];
        ?>
        <span style="display:inline-block;background:<?= $currentStatus['bg'] ?>;color:<?= $currentStatus['text'] ?>;padding:8px 16px;border-radius:20px;font-weight:700;font-size:0.9rem;">
          <?= $currentStatus['label'] ?>
        </span>
      </div>
      <div style="display:flex;gap:24px;align-items:flex-start;margin-bottom:16px;">
        <div style="flex:1;">
          <p><strong>Khách:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
          <p><strong>SĐT:</strong> <?= htmlspecialchars($order['phone']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
          <p><strong>Địa chỉ:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?></p>
        </div>
          <div style="min-width:260px; text-align:right;">
          <p><strong>Tổng:</strong> <?= number_format($order['total_price'],0,',','.') ?> ₫</p>
            <p><strong>Ngày thanh toán:</strong> <?= date('d/m/Y H:i:s', strtotime($order['created_at'])) ?></p>
          <form method="post" style="margin-top:8px;" id="statusForm">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <label style="display:block;margin-bottom:8px;font-weight:600;color:#444;">Cập nhật trạng thái</label>
            <?php if (($order['status'] ?? '') === 'completed'): ?>
                <div style="padding:10px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;color:#166534;font-size:0.9rem;display:flex;align-items:center;gap:8px;">
                    <span>🔒</span> Đơn hàng đã hoàn thành và không thể thay đổi trạng thái.
                </div>
            <?php else: ?>
                <select name="status" id="statusSelect" style="padding:8px 10px;border-radius:8px;border:1px solid #ddd;">
                  <option value="pending" <?= ($order['status'] ?? '')=='pending' ? 'selected' : '' ?>>Mới / Chờ xử lý</option>
                  <option value="processing" <?= ($order['status'] ?? '')=='processing' ? 'selected' : '' ?>>Đang xử lý</option>
                  <option value="packing" <?= ($order['status'] ?? '')=='packing' ? 'selected' : '' ?>>Chuẩn bị</option>
                  <option value="shipping" <?= ($order['status'] ?? '')=='shipping' ? 'selected' : '' ?>>Đang giao</option>
                  <option value="completed" <?= ($order['status'] ?? '')=='completed' ? 'selected' : '' ?>>Giao thành công</option>
                  <option value="cancelled" <?= ($order['status'] ?? '')=='cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                </select>
                <input type="hidden" name="update_status" value="1">
                <div style="margin-top:10px;">
                  <button class="btn" type="submit" id="submitBtn">Lưu trạng thái</button>
                </div>
            <?php endif; ?>
          </form>
          <script>
            document.getElementById('statusSelect').addEventListener('change', function(){
              document.getElementById('submitBtn').textContent = 'Đang cập nhật...';
              document.getElementById('statusForm').submit();
            });
          </script>
        </div>
      </div>

      <table class="admin-table" style="width:100%;background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(198,164,126,0.07);overflow:hidden;">
        <thead><tr><th>Ảnh</th><th>Sản phẩm</th><th style="text-align:center;">Số lượng</th><th style="text-align:right;">Giá</th><th style="text-align:right;">Thành tiền</th></tr></thead>
        <tbody>
        <?php if (!empty($order['items'])): ?>
          <?php foreach ($order['items'] as $it): ?>
            <?php $thumb = productImageUrl($it['image'] ?? '', $it['name'] ?? null); ?>
            <tr>
              <td style="width:80px;"><img src="<?= htmlspecialchars($thumb) ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:6px;"></td>
              <td><?= htmlspecialchars($it['name'] ?? $it['product_name'] ?? '') ?></td>
              <td style="text-align:center;"><?= (int)($it['quantity'] ?? 0) ?></td>
              <td style="text-align:right;"><?= number_format($it['price'] ?? 0,0,',','.') ?> ₫</td>
              <td style="text-align:right;"><?= number_format((($it['price'] ?? 0) * (int)($it['quantity'] ?? 0)),0,',','.') ?> ₫</td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" style="text-align:center;color:#666;padding:22px;">Không có sản phẩm trong đơn này.</td></tr>
        <?php endif; ?>
        </tbody>
        <tfoot>
          <tr style="background:#f9f9f9;font-weight:700;"><td colspan="3"></td><td style="text-align:right;padding:12px;border:1px solid #eee;">Tổng cộng:</td><td style="text-align:right;padding:12px;border:1px solid #eee;color:#ff6b35;"><?= number_format($order['total_price'] ?? 0,0,',','.') ?> ₫</td></tr>
        </tfoot>
    <?php else: ?>
      <div style="margin-bottom:32px;">
        <h1 style="font-size:2.2rem;font-weight:800;color:#1e293b;margin-bottom:4px;">Quản lý đơn hàng</h1>
        <p style="color:#475569;font-size:1rem;font-weight:500;">Theo dõi và quản lý tất cả đơn hàng</p>
      </div>
      <table class="admin-table" style="width:100%;background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(198,164,126,0.07);overflow:hidden;"><thead><tr><th>ID</th><th>Khách</th><th>Tổng</th><th>Thanh toán</th><th>Trạng thái</th><th>Hành động</th></tr></thead><tbody>
        <?php foreach ($orders as $o): ?>
          <?php $isNew = ($o['status'] === 'pending') && (time() - strtotime($o['created_at']) <= $newWindow); ?>
          <tr style="<?= $isNew ? 'background:#fffef6;border-left:4px solid #ffb84d;' : '' ?>">
            <td><?= $o['id'] ?> <?= $isNew ? '<small style="color:#b85b00;margin-left:6px;">MỚI</small>' : '' ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= number_format($o['total_price'],0,',','.') ?> ₫</td>
            <td><?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></td>
            <td><?php $map = ['pending'=>'Mới','processing'=>'Đang xử lý','packing'=>'Chuẩn bị','shipping'=>'Đang giao','completed'=>'Giao thành công','cancelled'=>'Đã hủy']; echo htmlspecialchars($map[$o['status']] ?? $o['status']); ?></td>
            <td><a href="<?= BASE_URL ?>/views/admin/orders.php?id=<?= $o['id'] ?>">Xem</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table>
      <script>
        // Auto-refresh the admin orders list every 30 seconds to surface new orders and status changes
        (function(){
          if (!window.location.search.includes('id=')){
            setTimeout(function(){ window.location.reload(); }, 30000);
          }
        })();
      </script>
    <?php endif; ?>
  </main>
</body>
</html>
