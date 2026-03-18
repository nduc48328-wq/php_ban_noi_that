<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/User.php';

$message = '';
$success = false;

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    
    $db = new Database();
    $userModel = new User($db);
    
    if ($userModel->verifyEmail($token)) {
        $success = true;
        // Optional: Send welcome email here if desired
    } else {
        $message = 'Liên kết xác thực không hợp lệ hoặc đã hết hạn.';
    }
} else {
    $message = 'Thiếu mã xác thực.';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực tài khoản - Web Đồ Gia Dụng</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .verify-container {
            max-width: 500px;
            margin: 60px auto;
            padding: 40px;
            text-align: center;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .icon-box {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 2.5rem;
        }
        .success-icon { background: #dcfce7; color: #16a34a; }
        .error-icon { background: #fee2e2; color: #ef4444; }
        .title { font-size: 1.5rem; font-weight: 700; color: #1e293b; margin-bottom: 12px; }
        .desc { color: #64748b; margin-bottom: 24px; line-height: 1.6; }
        .btn-home {
            display: inline-block;
            padding: 12px 30px;
            background: #4f46e5;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body style="background:#f1f5f9; min-height:100vh; display:flex; align-items:center;">
    <div class="verify-container">
        <?php if ($success): ?>
            <div class="icon-box success-icon">✅</div>
            <h1 class="title">Xác thực thành công!</h1>
            <p class="desc">Tài khoản của bạn đã được kích hoạt.<br>Bạn có thể đăng nhập và mua sắm ngay bây giờ.</p>
            <a href="login.php" class="btn-home">Đăng nhập ngay</a>
        <?php else: ?>
            <div class="icon-box error-icon">⚠️</div>
            <h1 class="title">Xác thực thất bại</h1>
            <p class="desc"><?= htmlspecialchars($message) ?></p>
            <a href="<?= BASE_URL ?>" class="btn-home" style="background:#64748b;">Trở về trang chủ</a>
        <?php endif; ?>
    </div>
</body>
</html>
