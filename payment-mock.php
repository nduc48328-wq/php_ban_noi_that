<?php
// Simple mock payment gateway page for testing
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/database_new.php';
require_once __DIR__ . '/models/Order.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$pending = $_SESSION['pending_order'] ?? null;
if (!$pending){
    echo "No pending payment found."; exit;
}

// Handle payment actions for mock gateway
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $db = new Database();
  $orderModel = new Order($db);

  // online immediate payment
  if (isset($_POST['pay']) && ($pending['payment_method'] ?? 'online') === 'online'){
    $orderId = $orderModel->create($pending['customer_name'],$pending['phone'],$pending['address'],$pending['total_price'],$pending['items'], $pending['email'] ?? null, $pending['user_id'] ?? null);
    if ($orderId){
      // Send Email
      if (!empty($pending['email'])) {
          require_once __DIR__ . '/core/email_service.php';
          $sent = sendOrderConfirmationEmail($orderId, $pending['customer_name'], $pending['email'], $pending['items'], $pending['total_price'], 'Thanh toán Online');
          $_SESSION['email_result'] = ['success' => $sent, 'email' => $pending['email']];
      }

      // mark as completed
      $orderModel->updateStatus($orderId, 'completed');
      // clear
      unset($_SESSION['pending_order']);
      $_SESSION['cart'] = [];
      header('Location: ' . BASE_URL . '/order-success.php?id=' . $orderId); exit;
    } else {
      $error = 'Failed to create order';
    }
  }

  // bank transfer: user confirms they made transfer
  if (isset($_POST['bank_confirm']) && ($pending['payment_method'] ?? '') === 'bank'){
    $orderId = $orderModel->create($pending['customer_name'],$pending['phone'],$pending['address'],$pending['total_price'],$pending['items'], $pending['email'] ?? null, $pending['user_id'] ?? null);
    if ($orderId){
      // Send Email
      if (!empty($pending['email'])) {
          require_once __DIR__ . '/core/email_service.php';
          $sent = sendOrderConfirmationEmail($orderId, $pending['customer_name'], $pending['email'], $pending['items'], $pending['total_price'], 'Chuyển khoản ngân hàng');
          $_SESSION['email_result'] = ['success' => $sent, 'email' => $pending['email']];
      }

      // mark as processing (payment received, awaiting fulfillment)
      $orderModel->updateStatus($orderId, 'processing');
      unset($_SESSION['pending_order']);
      $_SESSION['cart'] = [];
      header('Location: ' . BASE_URL . '/order-success.php?id=' . $orderId); exit;
    } else {
      $error = 'Failed to create order (bank)';
    }
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Mock Payment</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/views/layouts/header.php'; ?>
  <main class="container" style="padding-top:100px">
    <h2>Thanh toán trực tuyến (Mock)</h2>
    <p>Khách hàng: <?= htmlspecialchars($pending['customer_name']) ?></p>
    <p>Tổng: <strong><?= number_format($pending['total_price'],0,',','.') ?> ₫</strong></p>
    <?php if (!empty($error)): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>

    <?php if (isset($pending['payment_method']) && $pending['payment_method'] === 'bank'): ?>
      <div style="background:#fff;padding:18px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.06);max-width:600px;">
        <h3>Thông tin chuyển khoản</h3>
        <p>Vui lòng chuyển khoản tới tài khoản sau để hoàn tất đơn hàng:</p>
        <ul>
          <li><strong>Chủ tài khoản:</strong> NGO THANH PHUC HAU</li>
          <li><strong>Số tài khoản:</strong> 37051817</li>
          <li><strong>Ngân hàng:</strong> ACB</li>
        </ul>
        <p>Quét mã QR để chuyển khoản nhanh:</p>
        <?php $qrPath = BASE_URL . '/assets/images/acb-qr.png';
              $qrFile = __DIR__ . '/assets/images/acb-qr.png'; ?>
        <?php if (file_exists($qrFile)): ?>
          <div style="margin:12px 0;"><img src="<?= $qrPath ?>" alt="ACB QR" style="max-width:260px;height:auto;border-radius:8px;border:1px solid #eee;"></div>
        <?php else: ?>
          <div style="margin:12px 0;padding:12px;border:1px dashed #ddd;color:#666;">Ảnh mã QR không tìm thấy. Vui lòng upload hình mã QR vào <code>assets/images/acb-qr.png</code></div>
        <?php endif; ?>
        <p><strong>Lưu ý:</strong> Sau khi chuyển khoản, bấm nút <em>Tôi đã chuyển khoản</em> để xác nhận. Bộ phận bán hàng sẽ kiểm tra và tiếp tục xử lý.</p>
        <form method="post">
          <button class="btn" name="bank_confirm" type="submit">Tôi đã chuyển khoản</button>
          <a class="btn" href="<?= BASE_URL ?>/checkout.php">Quay lại</a>
        </form>
      </div>
    <?php else: ?>
      <form method="post">
        <button class="btn" name="pay" type="submit">Thanh toán (Mô phỏng)</button>
        <a class="btn" href="<?= BASE_URL ?>/checkout.php">Quay lại</a>
      </form>
    <?php endif; ?>
  </main>
</body>
</html>
