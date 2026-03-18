<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/User.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/views/user/login.php');
    exit;
}

$db = new Database();
$userModel = new User($db);
$user = $userModel->getById($_SESSION['user']['id']);

if (!$user) {
    // User not found in DB (maybe deleted), force logout
    unset($_SESSION['user']);
    session_destroy();
    header('Location: ' . BASE_URL . '/views/user/login.php');
    exit;
}

$orders = $userModel->getOrders($_SESSION['user']['id']);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $data = [
            'name' => trim($_POST['name']),
            'phone' => trim($_POST['phone']),
            'address' => trim($_POST['address'])
        ];
        
        if ($userModel->update($user['id'], $data)) {
            $message = 'Cập nhật thông tin thành công!';
            $user = $userModel->getById($user['id']); // Refresh data
            $_SESSION['user'] = $user; // Update session
        } else {
            $message = 'Có lỗi xảy ra khi cập nhật.';
        }
    } elseif (isset($_POST['change_password'])) {
        $old_pass = $_POST['old_password'];
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];
        
        if ($new_pass !== $confirm_pass) {
            $message = 'Mật khẩu mới không khớp.';
        } else {
            $result = $userModel->changePassword($user['id'], $old_pass, $new_pass);
            if ($result['success']) {
                $message = 'Đổi mật khẩu thành công!';
            } else {
                $message = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tài khoản của tôi - Web Đồ Gia Dụng</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .profile-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 30px;
        }
        .profile-sidebar {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            height: fit-content;
        }
        .user-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
            margin: 0 auto 16px;
        }
        .user-name {
            text-align: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .user-email {
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }
        .profile-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .profile-menu li {
            margin-bottom: 8px;
        }
        .profile-menu a {
            display: block;
            padding: 12px 16px;
            border-radius: 8px;
            color: #475569;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        .profile-menu a:hover, .profile-menu a.active {
            background: #f1f5f9;
            color: #4f46e5;
        }
        .profile-content {
            background: #fff;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
        }
        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }
        .form-input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
        }
        .btn-save {
            padding: 12px 24px;
            background: #4f46e5;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        .order-item {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 16px;
        }
        .order-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending { background: #fff7ed; color: #c2410c; }
        .status-shipping { background: #eff6ff; color: #1d4ed8; }
        .status-done { background: #f0fdf4; color: #15803d; }
        
        @media (max-width: 768px) {
            .profile-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body style="background:#f8fafc;">

    <?php include __DIR__ . '/../../views/layouts/header.php'; ?>

    <div class="profile-container">
        <aside class="profile-sidebar">
            <div class="user-avatar">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
            <div class="user-email"><?= htmlspecialchars($user['email']) ?></div>
            
            <ul class="profile-menu">
                <li><a href="#info" class="active" onclick="switchTab('info')">👤 Thông tin cá nhân</a></li>
                <li><a href="#orders" onclick="switchTab('orders')">📦 Đơn hàng của tôi</a></li>
                <li><a href="#password" onclick="switchTab('password')">🔒 Đổi mật khẩu</a></li>
                <li><a href="logout.php" style="color:#ef4444;">🚪 Đăng xuất</a></li>
            </ul>
        </aside>
        
        <main class="profile-content">
            <?php if ($message): ?>
                <div style="padding:12px;background:#f0fdf4;color:#15803d;border-radius:8px;margin-bottom:20px;">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>
            
            <!-- Info Tab -->
            <div id="tab-info">
                <h2 class="section-title">Thông tin cá nhân</h2>
                <form method="post">
                    <input type="hidden" name="update_profile" value="1">
                    <div class="form-group">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-input" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background:#f1f5f9;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" name="phone" class="form-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Địa chỉ</label>
                        <input type="text" name="address" class="form-input" value="<?= htmlspecialchars($user['address'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn-save">Lưu thay đổi</button>
                </form>
            </div>
            
            <!-- Orders Tab -->
            <div id="tab-orders" style="display:none;">
                <h2 class="section-title">Đơn hàng của tôi</h2>
                <?php if (empty($orders)): ?>
                    <p style="text-align:center;color:#64748b;padding:40px;">Bạn chưa có đơn hàng nào.</p>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <div class="order-item">
                            <div class="order-header">
                                <div>
                                    <strong style="color:#1e293b;">#<?= $order['id'] ?></strong>
                                    <span style="color:#64748b;font-size:0.9rem;margin-left:8px;"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                                </div>
                                <?php
                                    $statusClass = 'status-pending';
                                    $statusText = 'Chờ xử lý';
                                    if ($order['status'] == 'shipping') { $statusClass = 'status-shipping'; $statusText = 'Đang giao hàng'; }
                                    if ($order['status'] == 'done') { $statusClass = 'status-done'; $statusText = 'Hoàn thành'; }
                                ?>
                                <span class="status-badge <?= $statusClass ?>"><?= $statusText ?></span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <div style="color:#64748b;font-size:0.9rem;">Tổng tiền</div>
                                    <div style="color:#1e293b;font-weight:700;font-size:1.1rem;"><?= number_format($order['total_price'], 0, ',', '.') ?> ₫</div>
                                </div>
                                <button class="btn-save" style="padding:8px 16px;font-size:0.9rem;">Chi tiết</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <!-- Password Tab -->
            <div id="tab-password" style="display:none;">
                <h2 class="section-title">Đổi mật khẩu</h2>
                <form method="post">
                    <input type="hidden" name="change_password" value="1">
                    <div class="form-group">
                        <label class="form-label">Mật khẩu hiện tại</label>
                        <input type="password" name="old_password" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mật khẩu mới</label>
                        <input type="password" name="new_password" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Xác nhận mật khẩu mới</label>
                        <input type="password" name="confirm_password" class="form-input" required>
                    </div>
                    <button type="submit" class="btn-save">Cập nhật mật khẩu</button>
                </form>
            </div>
            
        </main>
    </div>

    <script>
        function switchTab(tabName) {
            // Hide all tabs
            document.getElementById('tab-info').style.display = 'none';
            document.getElementById('tab-orders').style.display = 'none';
            document.getElementById('tab-password').style.display = 'none';
            
            // Show selected tab
            document.getElementById('tab-' + tabName).style.display = 'block';
            
            // Update menu active state
            document.querySelectorAll('.profile-menu a').forEach(a => a.classList.remove('active'));
            document.querySelector('.profile-menu a[href="#' + tabName + '"]').classList.add('active');
        }
        
        // Check hash on load
        if (window.location.hash) {
            const hash = window.location.hash.substring(1);
            if (['info', 'orders', 'password'].includes(hash)) {
                switchTab(hash);
            }
        }
    </script>

</body>
</html>
