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
$user = $_SESSION['user'];
$userId = $user['id'];

// Fetch user's orders (handle if user_id column doesn't exist)
$orders = array();
$totalOrders = 0;
$totalSpent = 0;

try {
    $orderModel = new Order($db);
    // Ensure statuses are up-to-date (auto transition) before showing to user
    if (method_exists($orderModel, 'autoUpdateStatuses')) {
      $orderModel->autoUpdateStatuses();
    }
    
    // Get orders by user_id
    $orders_by_id = $orderModel->getByUserId($userId);
    $orders = $orders_by_id ? $orders_by_id : [];
    
    // Also get orders placed by email without login
    $user_email = $user['email'] ?? null;
    if ($user_email) {
        $orders_by_email = $orderModel->getByEmail($user_email);
        if ($orders_by_email) {
            $orders = array_merge($orders, $orders_by_email);
            // Sort merged orders by created_at DESC
            usort($orders, function($a, $b) {
                return strtotime($b['created_at']) - strtotime($a['created_at']);
            });
        }
    }
    
    if ($orders && is_array($orders)) {
        $totalOrders = count($orders);
        foreach ($orders as $order) {
            $totalSpent += (float)($order['total_price'] ?? 0);
        }
    }
} catch (Exception $e) {
    // If user_id column doesn't exist, orders will be empty (not an error)
    $orders = array();
    $totalOrders = 0;
    $totalSpent = 0;
}

include __DIR__ . '/layouts/header.php';
?>

<main class="container" style="padding: 40px 20px 60px 20px;">
  <div style="max-width: 1200px; margin: 0 auto;">
    <!-- Account Header -->
    <div style="background: linear-gradient(135deg, #c6a47e 0%, #e7cba0 100%); color: white; padding: 40px 30px; border-radius: 12px; margin-bottom: 40px;">
      <h1 style="font-size: 2.2rem; margin: 0 0 10px 0;">Xin chào, <?= htmlspecialchars($user['first_name'] ?? $user['email'] ?? 'Bạn') ?></h1>
      <p style="font-size: 1rem; opacity: 0.9; margin: 0;">Email: <strong><?= htmlspecialchars($user['email'] ?? 'N/A') ?></strong></p>
      <?php if (!empty($user['phone'])): ?>
        <p style="font-size: 1rem; opacity: 0.9; margin: 5px 0 0 0;">Điện thoại: <strong><?= htmlspecialchars($user['phone']) ?></strong></p>
      <?php endif; ?>
      <?php if (!empty($user['created_at'])): ?>
        <p style="font-size: 0.9rem; opacity: 0.8; margin: 10px 0 0 0;">Thành viên từ: <strong><?= (new DateTime($user['created_at']))->format('d/m/Y') ?></strong></p>
      <?php endif; ?>
    </div>

    <!-- User Stats -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 40px;">
      <div style="background: #f9f7f4; padding: 25px; border-radius: 12px; border-left: 4px solid #c6a47e;">
        <div style="font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 600; margin-bottom: 10px;">Tổng đơn hàng</div>
        <div style="font-size: 2.5rem; font-weight: 800; color: #333;"><?= $totalOrders ?></div>
        <p style="margin: 10px 0 0 0; font-size: 0.9rem; color: #888;">đơn hàng đã mua</p>
      </div>

      <div style="background: #f9f7f4; padding: 25px; border-radius: 12px; border-left: 4px solid #c6a47e;">
        <div style="font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 600; margin-bottom: 10px;">Tổng chi tiêu</div>
        <div style="font-size: 2.5rem; font-weight: 800; color: #333;"><?= number_format($totalSpent, 0, '.', ',') ?> ₫</div>
        <p style="margin: 10px 0 0 0; font-size: 0.9rem; color: #888;">tổng giá trị mua hàng</p>
      </div>

      <div style="background: #f9f7f4; padding: 25px; border-radius: 12px; border-left: 4px solid #c6a47e;">
        <div style="font-size: 0.85rem; color: #666; text-transform: uppercase; font-weight: 600; margin-bottom: 10px;">Trạng thái</div>
        <div style="font-size: 2rem; font-weight: 800; color: #4caf50;">✅ Hoạt động</div>
        <p style="margin: 10px 0 0 0; font-size: 0.9rem; color: #888;">tài khoản đang hoạt động</p>
      </div>
    </div>

    <!-- Orders Section -->
    <div>
      <h2 style="font-size: 1.8rem; margin: 0 0 25px 0; color: #333; border-bottom: 3px solid #c6a47e; padding-bottom: 15px;">Lịch sử đơn hàng</h2>

      <?php if (empty($orders)): ?>
        <div style="background: #fafafa; padding: 40px; text-align: center; border-radius: 12px; border: 1px dashed #ddd;">
          <svg width="60" height="60" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="display: inline-block; color: #ccc; margin-bottom: 15px;">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h7.72a2 2 0 0 0 2-1.61l1.38-7.39H6"/>
          </svg>
          <p style="color: #999; font-size: 1.1rem; margin: 0;">Bạn chưa có đơn hàng nào. <a href="<?= BASE_URL ?>/products.php" style="color: #c6a47e; text-decoration: none; font-weight: 600;">Bắt đầu mua sắm ngay!</a></p>
        </div>
      <?php else: ?>
        <div style="overflow-x: auto;">
          <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
              <tr style="background: #f5f5f5; border-bottom: 2px solid #ddd;">
                <th style="padding: 15px; text-align: left; font-weight: 600; color: #333;">Mã đơn hàng</th>
                <th style="padding: 15px; text-align: left; font-weight: 600; color: #333;">Ngày đặt</th>
                <th style="padding: 15px; text-align: left; font-weight: 600; color: #333;">Trạng thái</th>
                <th style="padding: 15px; text-align: right; font-weight: 600; color: #333;">Tổng tiền</th>
                <th style="padding: 15px; text-align: center; font-weight: 600; color: #333;">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($orders as $order): 
                $orderDate = new DateTime($order['order_date'] ?? $order['created_at'] ?? 'now');
                $status = $order['status'] ?? 'pending';
                // Map canonical statuses + legacy synonyms to friendly labels/colors
                $mapLabel = [
                  'pending' => 'Mới / Chờ xử lý',
                  'processing' => 'Đang xử lý',
                  'packing' => 'Chuẩn bị',
                  'shipping' => 'Đang giao',
                  'completed' => 'Giao thành công',
                  'cancelled' => 'Đã hủy'
                ];
                $mapColor = [
                  'pending' => '#ff9800',
                  'processing' => '#2196f3',
                  'packing' => '#7b1fa2',
                  'shipping' => '#9c27b0',
                  'completed' => '#e91e63',
                  'cancelled' => '#f44336'
                ];

                // Normalize legacy status values to canonical ones for display
                $status_key = strtolower($status);
                if (in_array($status_key, ['shipped'])) $status_key = 'shipping';
                if (in_array($status_key, ['delivered'])) $status_key = 'completed';
                if (in_array($status_key, ['done'])) $status_key = 'completed';
                if (in_array($status_key, ['prepare','prepared'])) $status_key = 'packing';

                $statusLabel = $mapLabel[$status_key] ?? ucfirst($status_key);
                $statusColor = $mapColor[$status_key] ?? '#999';
              ?>
                <tr style="border-bottom: 1px solid #eee; transition: background 0.2s;">
                  <td style="padding: 15px; color: #c6a47e; font-weight: 600;">
                    #<?= htmlspecialchars($order['id']) ?>
                  </td>
                  <td style="padding: 15px; color: #666;">
                    <?= $orderDate->format('d/m/Y H:i') ?>
                  </td>
                  <td style="padding: 15px;">
                    <span style="display: inline-block; background: <?= $statusColor ?>; color: white; padding: 6px 12px; border-radius: 6px; font-size: 0.85rem; font-weight: 600;">
                      <?= htmlspecialchars($statusLabel) ?>
                    </span>
                  </td>
                  <td style="padding: 15px; text-align: right; color: #333; font-weight: 600;">
                    <?= number_format((float)($order['total_price'] ?? 0), 0, '.', ',') ?> ₫
                  </td>
                  <td style="padding: 15px; text-align: center;">
                    <a href="<?= BASE_URL ?>/views/order-detail.php?id=<?= $order['id'] ?>" style="display: inline-block; background: #c6a47e; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-weight: 600; transition: background 0.2s; font-size: 0.9rem;">
                      Chi tiết
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Account Actions -->
    <div style="display: flex; gap: 15px; margin-top: 40px; padding-top: 30px; border-top: 2px solid #eee;">
      <a href="<?= BASE_URL ?>/products.php" style="display: inline-block; background: #c6a47e; color: white; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s;">
        ↪ Tiếp tục mua sắm
      </a>
      <a href="<?= BASE_URL ?>/login.php?logout=1" style="display: inline-block; background: #f5f5f5; color: #333; padding: 12px 28px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s; border: 1px solid #ddd;">
        Đăng xuất
      </a>
    </div>
  </div>
</main>

<?php include __DIR__ . '/layouts/footer.php'; ?>
