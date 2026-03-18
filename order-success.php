<?php
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/database_new.php';
require_once __DIR__ . '/models/Order.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = new Database();
$orderModel = new Order($db);
$order = $orderModel->find($id);
if (!$order){ echo 'Order not found'; exit; }

// If user is logged in, redirect to account page after 5 seconds
$auto_redirect = false;
if (!empty($_SESSION['user'])) {
    $auto_redirect = true;
}
?>

<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đặt hàng thành công</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php if ($auto_redirect): ?>
  <meta http-equiv="refresh" content="5;url=<?= BASE_URL ?>/views/account.php">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <style>
    .order-success-box {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 24px rgba(15,23,36,0.08);
      padding: 32px 36px;
      max-width: 900px;
      margin: 40px auto;
      font-family: 'Inter', Arial, sans-serif;
    }
    .order-success-check {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 16px;
    }
    .order-success-check svg {
      animation: scaleIn 0.4s ease-out;
    }
    @keyframes scaleIn {
      from { transform: scale(0.5); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .order-success-title {
      font-size: 2rem;
      font-weight: 800;
      color: #2ecc71;
      margin-bottom: 8px;
      text-align: center;
    }
    .order-success-desc {
      font-size: 1.08rem;
      color: #333;
      text-align: center;
      margin-bottom: 28px;
    }
    .order-success-section {
      margin-bottom: 28px;
    }
    .order-success-label {
      font-weight: 700;
      color: #999;
      margin-bottom: 8px;
      font-size: 0.9rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .order-success-value {
      font-size: 1rem;
      color: #333;
      margin-bottom: 10px;
      line-height: 1.6;
    }
    .order-success-status {
      display: inline-block;
      background: #fff4e6;
      color: #d4941e;
      border-radius: 6px;
      padding: 6px 14px;
      font-weight: 600;
      font-size: 0.95rem;
    }
    .order-success-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 0;
      background: #f9f9f9;
      border-radius: 8px;
      overflow: hidden;
    }
    .order-success-table th, .order-success-table td {
      padding: 14px 16px;
      text-align: left;
      border-bottom: 1px solid #e8e8e8;
      font-size: 0.95rem;
    }
    .order-success-table th {
      background: #f5f5f5;
      color: #666;
      font-weight: 700;
      border-bottom: 2px solid #e8e8e8;
    }
    .order-success-table td {
      color: #333;
    }
    .order-success-table tbody tr:last-child td {
      border-bottom: none;
    }
    .order-success-actions {
      display: flex;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 24px;
    }
    .order-success-actions a {
      padding: 12px 28px;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      font-size: 1rem;
      transition: all 0.3s ease;
      border: 1px solid transparent;
    }
    .order-success-actions a:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    @media (max-width: 800px) {
      .order-success-box { 
        padding: 24px 20px; 
        margin: 20px 10px;
      }
      .order-success-actions {
        flex-direction: column;
      }
      .order-success-actions a {
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/views/layouts/header.php'; ?>
  <main class="container" style="padding-top:60px; padding-bottom:80px;">
    <div class="order-success-box">
      <div class="order-success-check">
        <svg viewBox="0 0 24 24" fill="none" style="width:64px; height:64px;"><circle cx="12" cy="12" r="11" fill="#20c997" stroke="#20c997" stroke-width="0.5"/><path d="M7 13l3 3 7-7" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/></svg>
      </div>
      <div style="text-align:center; margin-bottom:32px;">
        <h1 style="font-size:1.8rem; font-weight:700; color:#2ecc71; margin:0 0 8px 0;">Đặt hàng thành công!</h1>
        <p style="font-size:1.05rem; color:#666; margin:0;">Cảm ơn bạn đã đặt hàng. Chúng tôi sẽ xử lý đơn hàng của bạn trong thời gian sớm nhất.</p>

        <?php if (isset($_SESSION['email_result'])): ?>
            <?php if ($_SESSION['email_result']['success']): ?>
                <div style="margin-top:16px; display:inline-block; background:#e8f5e9; color:#2e7d32; padding:8px 16px; border-radius:6px; font-size:0.95rem; border:1px solid #c8e6c9;">
                    ✅ Đã tạo email xác nhận cho <strong><?= htmlspecialchars($_SESSION['email_result']['email']) ?></strong><br>
                    <span style="font-size:0.85em; color:#555;">(Hệ thống đang chạy Localhost: Kiểm tra folder <code>emails</code> để xem nội dung)</span>
                </div>
            <?php else: ?>
                <div style="margin-top:16px; display:inline-block; background:#fff3e0; color:#ef6c00; padding:8px 16px; border-radius:6px; font-size:0.95rem; border:1px solid #ffe0b2;">
                    ⚠️ Không thể gửi email tới <strong><?= htmlspecialchars($_SESSION['email_result']['email']) ?></strong>. Vui lòng kiểm tra lại cấu hình.
                </div>
            <?php endif; ?>
            <?php unset($_SESSION['email_result']); ?>
        <?php endif; ?>

      </div>
      
      <!-- Thông tin đơn hàng -->
      <div class="order-success-section">
        <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:20px; margin-bottom:24px;">
          <div>
            <div class="order-success-label">Mã đơn hàng</div>
            <div class="order-success-value"><?php $order_code = 'ORD-' . str_pad($order['id'], 6, '0', STR_PAD_LEFT); echo $order_code; ?></div>
          </div>
          <div>
            <div class="order-success-label">Ngày đặt hàng</div>
            <div class="order-success-value"><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></div>
          </div>
          <div>
            <div class="order-success-label">Phương thức thanh toán</div>
            <div class="order-success-value"><?php echo htmlspecialchars($order['payment_method'] ?? 'Chuyển khoản ngân hàng'); ?></div>
          </div>
          <div>
            <div class="order-success-label">Trạng thái</div>
            <div class="order-success-value"><span class="order-success-status" style="background:#e3f2fd; color:#1976d2; padding:8px 16px;"><?php echo htmlspecialchars($order['status'] ?? 'pending'); ?></span></div>
          </div>
        </div>
      </div>

      <!-- Thông tin khách hàng -->
      <div class="order-success-section">
        <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:20px;">
          <div>
            <div class="order-success-label">Thông tin liên hệ</div>
            <div class="order-success-value" style="margin-bottom:6px;">Họ tên: <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></div>
            <div class="order-success-value">Email: <?php echo htmlspecialchars($order['email']); ?></div>
            <div class="order-success-value">SĐT: <?php echo htmlspecialchars($order['phone']); ?></div>
          </div>
          <div>
            <div class="order-success-label">Địa chỉ giao hàng</div>
            <div class="order-success-value"><?php echo htmlspecialchars($order['address']); ?></div>
          </div>
        </div>
      </div>

      <!-- Danh sách sản phẩm -->
      <div class="order-success-section">
        <div class="order-success-label" style="margin-bottom:12px;">Thông tin đơn hàng</div>
        <table class="order-success-table">
          <thead><tr><th>Sản phẩm</th><th style="text-align:center;">Số lượng</th><th style="text-align:right;">Đơn giá</th></tr></thead>
          <tbody>
            <?php foreach ($order['items'] as $it): 
              $item_total = (float)$it['price'] * (int)$it['quantity'];
            ?>
              <tr>
                <td><?= htmlspecialchars($it['name']) ?></td>
                <td style="text-align:center;"><?= (int)$it['quantity'] ?></td>
                <td style="text-align:right;"><?= number_format($item_total, 0, ',', '.') ?> đ</td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div style="text-align:right; margin-top:16px; border-top:1px solid #eee; padding-top:12px;">
          <div style="font-size:1.2rem; font-weight:700; color:#333;">
            Tổng tiền: <span style="color:#c6a47e;"><?= number_format($order['total_price'], 0, ',', '.') ?> đ</span>
          </div>
        </div>
      </div>

      <!-- Buttons -->
      <div class="order-success-actions">
        <a href="<?= BASE_URL ?>/views/account.php" style="background:#c6a47e; color:#fff;">↪ Xem lịch sử đơn hàng</a>
        <a href="<?= BASE_URL ?>/products.php" style="background:#f5f5f5; color:#333; border:1px solid #ddd;">Tiếp tục mua sắm</a>
      </div>

      <?php if ($auto_redirect): ?>
      <div style="margin-top: 24px; padding: 16px; background: #e3f2fd; border: 1px solid #90caf9; border-radius: 8px; text-align: center; color: #1976d2; font-size: 0.95rem;">
        <strong> Tự động chuyển sang lịch sử đơn hàng trong <span id="countdown">5</span> giây...</strong>
      </div>
      <script>
        let count = 5;
        setInterval(function() {
          count--;
          document.getElementById('countdown').textContent = count;
        }, 1000);
      </script>
      <?php endif; ?>
    </div>
  </main>
</body>
</html>
