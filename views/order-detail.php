<?php
require_once __DIR__ . '/../core/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// Redirect to login if not logged in
if (empty($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}

require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../models/Order.php';

$db = new Database();
$orderModel = new Order($db);
$user = $_SESSION['user'];
$userId = $user['id'];
$orderId = (int)($_GET['id'] ?? 0);

// Fetch the order
$order = $db->queryOne("SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1", [$orderId, $userId]);

if (!$order) {
    header('Location: ' . BASE_URL . '/views/account.php');
    exit;
}

// Fetch order items
$orderItems = $db->query("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC", [$orderId]);

include __DIR__ . '/layouts/header.php';
?>

<main class="container" style="padding: 40px 20px 60px 20px;">
  <div style="max-width: 900px; margin: 0 auto;">
    
    <!-- Back Link -->
    <a href="<?= BASE_URL ?>/views/account.php" style="display: inline-block; color: #c6a47e; text-decoration: none; font-weight: 600; margin-bottom: 30px;">
      ← Quay lại lịch sử đơn hàng
    </a>

    <!-- Order Header -->
    <div style="background: linear-gradient(135deg, #c6a47e 0%, #e7cba0 100%); color: white; padding: 30px; border-radius: 12px; margin-bottom: 30px;">
      <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 20px;">
        <div>
          <h1 style="font-size: 1.8rem; margin: 0 0 10px 0;">Đơn hàng #<?= htmlspecialchars($order['id']) ?></h1>
          <p style="opacity: 0.9; margin: 0;">
            Ngày đặt: <strong><?= (new DateTime($order['order_date'] ?? 'now'))->format('d/m/Y H:i') ?></strong>
          </p>
        </div>
        <div style="text-align: right;">
          <?php
            $status = $order['status'] ?? 'pending';
            $statusLabel = [
                'pending' => 'Đang xử lý',
                'processing' => 'Đang chuẩn bị',
                'shipped' => 'Đã gửi',
                'delivered' => 'Đã giao',
                'cancelled' => 'Đã hủy',
                'completed' => 'Hoàn thành'
            ][$status] ?? ucfirst($status);
            
            $statusColor = [
                'pending' => '#ff9800',
                'processing' => '#2196f3',
                'shipped' => '#9c27b0',
                'delivered' => '#4caf50',
                'cancelled' => '#f44336',
                'completed' => '#4caf50'
            ][$status] ?? '#999';
          ?>
          <span style="display: inline-block; background: rgba(255,255,255,0.3); color: white; padding: 8px 16px; border-radius: 6px; font-weight: 600;">
            <?= htmlspecialchars($statusLabel) ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Order Info Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
      <div style="background: #f9f7f4; padding: 20px; border-radius: 12px;">
        <p style="font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 600; margin: 0 0 10px 0;">Người nhận</p>
        <p style="font-size: 1rem; font-weight: 600; margin: 0;"><?= htmlspecialchars($order['customer_name'] ?? $user['first_name'] . ' ' . $user['last_name']) ?></p>
        <p style="font-size: 0.9rem; color: #888; margin: 5px 0 0 0;"><?= htmlspecialchars($order['customer_phone'] ?? $user['phone'] ?? 'N/A') ?></p>
      </div>

      <div style="background: #f9f7f4; padding: 20px; border-radius: 12px;">
        <p style="font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 600; margin: 0 0 10px 0;">Địa chỉ giao hàng</p>
        <p style="font-size: 0.9rem; color: #333; margin: 0; line-height: 1.5;">
          <?= htmlspecialchars($order['delivery_address'] ?? 'Chưa có thông tin') ?>
        </p>
      </div>

      <div style="background: #f9f7f4; padding: 20px; border-radius: 12px;">
        <p style="font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 600; margin: 0 0 10px 0;">Ghi chú</p>
        <p style="font-size: 0.9rem; color: #333; margin: 0; line-height: 1.5;">
          <?= htmlspecialchars($order['notes'] ?? 'Không có ghi chú') ?>
        </p>
      </div>
    </div>

    <!-- Order Items -->
    <div style="background: white; padding: 25px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #eee;">
      <h2 style="font-size: 1.4rem; margin: 0 0 20px 0; color: #333;">Danh sách sản phẩm</h2>
      
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
          <thead>
            <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
              <th style="padding: 12px; text-align: left; font-weight: 600;">Sản phẩm</th>
              <th style="padding: 12px; text-align: center; font-weight: 600;">Số lượng</th>
              <th style="padding: 12px; text-align: right; font-weight: 600;">Đơn giá</th>
              <th style="padding: 12px; text-align: right; font-weight: 600;">Thành tiền</th>
            </tr>
          </thead>
          <tbody>
            <?php 
              $subtotal = 0;
              foreach ($orderItems as $item): 
                $itemTotal = (float)$item['price'] * (int)$item['quantity'];
                $subtotal += $itemTotal;
            ?>
              <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px; color: #333;">
                  <strong><?= htmlspecialchars($item['product_name'] ?? 'Sản phẩm') ?></strong>
                </td>
                <td style="padding: 12px; text-align: center; color: #666;">
                  <?= (int)$item['quantity'] ?>
                </td>
                <td style="padding: 12px; text-align: right; color: #666;">
                  <?= number_format((float)$item['price'], 0, '.', ',') ?> ₫
                </td>
                <td style="padding: 12px; text-align: right; color: #333; font-weight: 600;">
                  <?= number_format($itemTotal, 0, '.', ',') ?> ₫
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Order Summary -->
    <div style="background: #f9f7f4; padding: 25px; border-radius: 12px; margin-bottom: 30px;">
      <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #ddd;">
        <span style="color: #666;">Tổng cộng:</span>
        <span style="font-weight: 600; color: #333;"><?= number_format($subtotal, 0, '.', ',') ?> ₫</span>
      </div>
      
      <?php if (!empty($order['discount_amount'])): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #ddd;">
          <span style="color: #666;">Giảm giá:</span>
          <span style="font-weight: 600; color: #4caf50;">-<?= number_format((float)$order['discount_amount'], 0, '.', ',') ?> ₫</span>
        </div>
      <?php endif; ?>
      
      <?php if (!empty($order['shipping_cost'])): ?>
        <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #ddd;">
          <span style="color: #666;">Phí vận chuyển:</span>
          <span style="font-weight: 600; color: #333;"><?= number_format((float)$order['shipping_cost'], 0, '.', ',') ?> ₫</span>
        </div>
      <?php endif; ?>
      
      <?php
        // compute fallback total if `total_amount` is not present in the order record
        $discount_amt = (float)($order['discount_amount'] ?? 0);
        $shipping_cost = (float)($order['shipping_cost'] ?? 0);
        $computed_total = $subtotal - $discount_amt + $shipping_cost;
        $display_total = isset($order['total_amount']) && $order['total_amount'] !== null ? (float)$order['total_amount'] : $computed_total;
      ?>
      <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 0; font-size: 1.2rem;">
        <span style="font-weight: 700; color: #333;">Tổng thanh toán:</span>
        <span style="font-weight: 800; color: #c6a47e; font-size: 1.4rem;">
          <?= number_format($display_total, 0, '.', ',') ?> ₫
        </span>
      </div>
    </div>

    <!-- Actions -->
    <div style="display: flex; gap: 15px;">
      <a href="<?= BASE_URL ?>/views/account.php" style="display: inline-block; background: #c6a47e; color: white; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600;">
        ← Quay lại tài khoản
      </a>
      <a href="<?= BASE_URL ?>/products.php" style="display: inline-block; background: #f5f5f5; color: #333; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; border: 1px solid #ddd;">
        ↪ Tiếp tục mua sắm
      </a>
    </div>
  </div>
</main>

<?php include __DIR__ . '/layouts/footer.php'; ?>
