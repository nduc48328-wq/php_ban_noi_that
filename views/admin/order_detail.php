<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Order.php';
require_once __DIR__ . '/../../core/functions.php';

session_start();
if (empty($_SESSION['admin_user'])){
    exit('Unauthorized');
}

$db = new Database();
$orderModel = new Order($db);

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$order = $orderModel->find($orderId);

if (!$order) {
    echo '<p>Không tìm thấy đơn hàng.</p>';
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $status = $_POST['status'];
    $note = trim($_POST['note'] ?? '');
    if ($orderModel->updateStatus($orderId, $status, $note)) {
        echo '<script>alert("Đã cập nhật trạng thái!"); window.location.reload();</script>';
    }
}
?>

<h2>Đơn hàng #<?= $order['id'] ?></h2>

<div style="margin-bottom: 20px;">
    <strong>Khách hàng:</strong> <?= htmlspecialchars($order['customer_name']) ?><br>
    <strong>Điện thoại:</strong> <?= htmlspecialchars($order['phone']) ?><br>
    <?php if ($order['email']): ?>
        <strong>Email:</strong> <?= htmlspecialchars($order['email']) ?><br>
    <?php endif; ?>
    <strong>Địa chỉ:</strong> <?= nl2br(htmlspecialchars($order['address'])) ?><br>
    <?php if (!empty($order['payment_status'])): ?>
        <strong>Trạng thái thanh toán:</strong> <?= htmlspecialchars($order['payment_status']) ?><br>
    <?php endif; ?>
    <?php if (!empty($order['payment_method'])): ?>
        <strong>Phương thức thanh toán:</strong> <?= htmlspecialchars($order['payment_method']) ?><br>
    <?php endif; ?>
    <strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?><br>
    <?php if (!empty($order['paid_at'])): ?>
        <strong>Ngày thanh toán:</strong> <?= date('d/m/Y H:i', strtotime($order['paid_at'])) ?><br>
    <?php endif; ?>
    <strong>Trạng thái:</strong> 
    <?php
        $statusText = [
                'pending' => 'Mới / Chờ xử lý',
                'processing' => 'Đang xử lý',
                'packing' => 'Chuẩn bị',
                'shipping' => 'Đang giao',
                'completed' => 'Giao thành công',
                'cancelled' => 'Đã hủy'
            ][$order['status']] ?? $order['status'];
        echo $statusText;
    ?>
</div>

<?php if (!empty($order['history'])): ?>
    <h3>Lịch sử trạng thái</h3>
    <ul style="padding-left:18px;margin-bottom:18px;">
        <?php foreach ($order['history'] as $h): ?>
            <li style="margin-bottom:6px;"><strong><?= htmlspecialchars($h['status']) ?></strong> — <?= date('d/m/Y H:i', strtotime($h['created_at'])) ?> <?php if (!empty($h['note'])): ?> <small style="color:#666;">(<?= htmlspecialchars($h['note']) ?>)</small><?php endif; ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h3>Sản phẩm</h3>
<table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
    <thead>
        <tr style="background: #f5f5f5;">
            <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">Ảnh</th>
            <th style="padding: 8px; text-align: left; border: 1px solid #ddd;">Tên sản phẩm</th>
            <th style="padding: 8px; text-align: center; border: 1px solid #ddd;">Số lượng</th>
            <th style="padding: 8px; text-align: right; border: 1px solid #ddd;">Đơn giá</th>
            <th style="padding: 8px; text-align: right; border: 1px solid #ddd;">Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($order['items'] as $item): ?>
            <?php $thumb = productImageUrl($item['image'] ?? '', $item['name'] ?? null); ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd; width:80px;"><img src="<?= htmlspecialchars($thumb) ?>" alt="" style="width:64px;height:64px;object-fit:cover;border-radius:6px;"></td>
                <td style="padding: 8px; border: 1px solid #ddd;"><?= htmlspecialchars($item['name']) ?></td>
                <td style="padding: 8px; text-align: center; border: 1px solid #ddd;"><?= $item['quantity'] ?></td>
                <td style="padding: 8px; text-align: right; border: 1px solid #ddd;"><?= number_format($item['price'], 0, ',', '.') ?> ₫</td>
                <td style="padding: 8px; text-align: right; border: 1px solid #ddd;"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> ₫</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr style="background: #f9f9f9; font-weight: bold;">
            <td colspan="3" style="padding: 8px; text-align: right; border: 1px solid #ddd;">Tổng cộng:</td>
            <td style="padding: 8px; text-align: right; border: 1px solid #ddd; color: #ff6b35;"><?= number_format($order['total_price'], 0, ',', '.') ?> ₫</td>
        </tr>
    </tfoot>
</table>

<h3>Cập nhật trạng thái</h3>
<form method="POST" style="display: flex; gap: 12px; align-items: flex-start;flex-direction:column;max-width:560px;">
    <div style="display:flex;gap:10px;align-items:center;width:100%;">
        <select name="status" style="padding: 8px; border-radius: 4px; border: 1px solid #ddd;flex:1;">
            <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
            <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
            <option value="packing" <?= $order['status'] === 'packing' ? 'selected' : '' ?>>Chuẩn bị</option>
            <option value="shipping" <?= $order['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao</option>
            <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Giao thành công</option>
            <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
        </select>
        <button type="submit" name="update_status" class="btn" style="padding: 8px 16px;">Cập nhật</button>
    </div>
    <label style="width:100%;display:flex;flex-direction:column;gap:6px;margin:0;">
        <span style="font-weight:600;color:#444;">Ghi chú (tùy chọn)</span>
        <textarea name="note" rows="3" style="padding:8px;border:1px solid #ddd;border-radius:6px;"></textarea>
    </label>
</form>
