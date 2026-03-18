<?php
session_start();
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/database_new.php';
require_once __DIR__ . '/core/auth.php';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ' . BASE_URL);
    exit();
}

$message = '';
$message_type = 'error';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    // Validation
    if (!$email) {
        $message = 'Email không được để trống.';
    } elseif (!$password) {
        $message = 'Mật khẩu không được để trống.';
    } else {
        // Attempt login
        $auth = auth();
        $user = $auth->findUserByEmailOrPhone($email);
        
        if (!$user) {
            $message = 'Tài khoản không tồn tại. Vui lòng kiểm tra email hoặc đăng ký tài khoản mới.';
        } elseif ($auth->verifyPassword($user, $password)) {
            // Login successful
            $_SESSION['user'] = $user;
            $_SESSION['flash_message'] = 'Đăng nhập thành công!';
            header('Location: ' . BASE_URL);
            exit();
        } else {
            $message = 'Mật khẩu không chính xác.';
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đăng nhập - HomeDeco</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
</head>
<body>
<?php include __DIR__ . '/views/layouts/header.php'; ?>

<div class="auth-container" style="min-height: calc(100vh - 300px);">
  <div class="auth-left">
    <div class="auth-left-content">
      <h1>Chào mừng trở lại</h1>
      <p>Đăng nhập để tiếp tục mua sắm những sản phẩm nội thất yêu thích của bạn.</p>
    </div>
  </div>
  
  <div class="auth-right">
    <div class="auth-form-wrapper">
      <h2>Đăng nhập</h2>
      <p class="subtitle">Nhập email hoặc số điện thoại để tiếp tục</p>
      
      <?php if ($message): ?>
        <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      
      <form method="post" class="auth-form">
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
          <label for="password">Mật khẩu</label>
          <input id="password" name="password" type="password" placeholder="Nhập mật khẩu của bạn">
        </div>
        
        <div class="form-actions">
          <button class="btn-primary" type="submit">Đăng nhập</button>
        </div>
      </form>

      <div class="divider">Hoặc</div>

      <div class="social-logins">
        <a href="<?= BASE_URL ?>/auth_social.php?provider=google" class="social-login-btn google">
          <span>✓</span> Đăng nhập bằng Google
        </a>
        <a href="<?= BASE_URL ?>/auth_social.php?provider=facebook" class="social-login-btn facebook">
          <span>f</span> Đăng nhập bằng Facebook
        </a>
        <a href="<?= BASE_URL ?>/auth_social.php?provider=apple" class="social-login-btn apple">
          <span>🍎</span> Đăng nhập bằng Apple
        </a>
      </div>

      <div class="auth-footer">
        Chưa có tài khoản? <a href="<?= BASE_URL ?>/register.php">Đăng ký ngay</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>
</body>
</html>