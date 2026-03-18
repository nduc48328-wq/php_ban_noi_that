<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/User.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_SESSION['user'])) {
    header('Location: ' . BASE_URL . '/');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Vui lòng điền đầy đủ thông tin bắt buộc';
    } elseif ($password !== $confirm_password) {
        $error = 'Mật khẩu xác nhận không khớp';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải có ít nhất 6 ký tự';
    } else {
        $db = new Database();
        $userModel = new User($db);
        $result = $userModel->register($email, $password, $name, $phone, $address);
        
        if ($result['success']) {
            // In a real app, send email here. For now, auto-verify or show link.
            // Let's auto-verify for simplicity in this demo environment, or show the token.
            // Actually, let's just log them in or redirect to login with success.
            // Since we implemented email verification check in login, we need to verify.
            // Send verification email
            if (file_exists(__DIR__ . '/../../core/email_service.php')) {
                require_once __DIR__ . '/../../core/email_service.php';
                sendVerificationEmail($email, $name, $result['verification_token']);
            }
            
            $success = 'Đăng ký thành công! Vui lòng kiểm tra email để kích hoạt tài khoản.';
            // Remove auto-login header redirect because we need them to verify first


        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký - Web Đồ Gia Dụng</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .auth-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 40px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        }
        .auth-title {
            font-size: 2rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 8px;
            text-align: center;
        }
        .auth-subtitle {
            color: #64748b;
            text-align: center;
            margin-bottom: 32px;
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
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            border-color: #6366f1;
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        .btn-auth {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 12px;
        }
        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        .auth-links {
            margin-top: 24px;
            text-align: center;
            font-size: 0.95rem;
            color: #64748b;
        }
        .auth-links a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }
        .auth-links a:hover {
            text-decoration: underline;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.95rem;
        }
        .alert-error {
            background: #fef2f2;
            color: #ef4444;
            border: 1px solid #fee2e2;
        }
        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #dcfce7;
        }
    </style>
</head>
<body style="background:#f1f5f9;min-height:100vh;display:flex;align-items:center;padding:20px 0;">

    <div class="auth-container">
        <h1 class="auth-title">Đăng ký</h1>
        <p class="auth-subtitle">Tạo tài khoản mới để mua sắm dễ dàng hơn</p>
        
        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
            <div style="text-align:center;margin-bottom:20px;">
                <a href="login.php" class="btn-auth" style="display:inline-block;text-decoration:none;width:auto;padding:10px 30px;">Đăng nhập ngay</a>
            </div>
        <?php else: ?>
        
        <form method="post">
            <div class="form-group">
                <label class="form-label">Họ và tên <span style="color:red">*</span></label>
                <input type="text" name="name" class="form-input" placeholder="Nguyễn Văn A" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Email <span style="color:red">*</span></label>
                <input type="email" name="email" class="form-input" placeholder="name@example.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Số điện thoại</label>
                <input type="tel" name="phone" class="form-input" placeholder="0901234567" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Địa chỉ</label>
                <input type="text" name="address" class="form-input" placeholder="Số nhà, đường, phường, quận..." value="<?= htmlspecialchars($_POST['address'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label">Mật khẩu <span style="color:red">*</span></label>
                <input type="password" name="password" class="form-input" placeholder="Ít nhất 6 ký tự" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Xác nhận mật khẩu <span style="color:red">*</span></label>
                <input type="password" name="confirm_password" class="form-input" placeholder="Nhập lại mật khẩu" required>
            </div>
            
            <button type="submit" class="btn-auth">Đăng ký tài khoản</button>
        </form>
        
        <?php endif; ?>
        
        <div class="auth-links">
            Đã có tài khoản? <a href="login.php">Đăng nhập</a>
        </div>
    </div>

</body>
</html>
