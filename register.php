<?php
session_start();
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/database_new.php';
require_once __DIR__ . '/core/auth.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $password_confirm = isset($_POST['password_confirm']) ? trim($_POST['password_confirm']) : '';
    
    // Validation
    if (!$email) {
        $message = 'Email không được để trống.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Email không hợp lệ.';
    } elseif (!$password) {
        $message = 'Mật khẩu không được để trống.';
    } elseif (strlen($password) < 6) {
        $message = 'Mật khẩu phải có ít nhất 6 ký tự.';
    } elseif ($password !== $password_confirm) {
        $message = 'Mật khẩu xác nhận không khớp.';
    } else {
        // Attempt registration
        $auth = auth();
        $user_data = array(
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'password' => $password
        );
        
        $new_user = $auth->createUser($user_data);
        
        if ($new_user) {
            $_SESSION['user'] = $new_user;
            $_SESSION['flash_message'] = 'Đăng ký thành công! Chào mừng bạn.';
            $success = true;
            header('Location: ' . BASE_URL);
            exit();
        } else {
            $message = 'Tài khoản này đã tồn tại. Vui lòng sử dụng email khác.';
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Đăng ký - HomeDeco</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
</head>
<body>
<?php include __DIR__ . '/views/layouts/header.php'; ?>

<div class="auth-container" style="min-height: calc(100vh - 300px);">
  <div class="auth-left">
    <div class="auth-left-content">
      <h1>Tạo tài khoản</h1>
      <p>Đăng ký ngay để trở thành khách hàng và mua sắm các sản phẩm nội thất đẹp mắt từ HomeDeco.</p>
    </div>
  </div>
  
  <div class="auth-right">
    <div class="auth-form-wrapper">
      <h2>Đăng ký tài khoản</h2>
      <p class="subtitle">Điền thông tin để tạo tài khoản mới</p>
      
      <?php if ($message): ?>
        <div class="error-message"><?php echo htmlspecialchars($message); ?></div>
      <?php endif; ?>
      
      <form method="post" action="" class="auth-form">
        <div class="form-row">
          <div class="form-group">
            <label for="first_name">Họ</label>
            <input id="first_name" name="first_name" type="text" placeholder="Nguyễn" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
          </div>
          <div class="form-group">
            <label for="last_name">Tên</label>
            <input id="last_name" name="last_name" type="text" placeholder="Văn A" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
          </div>
        </div>
        
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
        </div>
        
        <div class="form-group">
          <label for="phone">Số điện thoại (tùy chọn)</label>
          <input id="phone" name="phone" type="tel" placeholder="0901234567" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
        </div>
        
        <div class="form-group">
          <label for="password">Mật khẩu</label>
          <input id="password" name="password" type="password" placeholder="Nhập mật khẩu của bạn" required>
        </div>
        
        <div class="form-group">
          <label for="password_confirm">Xác nhận mật khẩu</label>
          <input id="password_confirm" name="password_confirm" type="password" placeholder="Nhập lại mật khẩu" required>
        </div>
        
        <div class="form-actions">
          <button class="btn-primary" type="submit">Đăng ký</button>
        </div>
      </form>

      <div class="auth-footer">
        Đã có tài khoản? <a href="<?= BASE_URL ?>/login.php">Đăng nhập tại đây</a>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/views/layouts/footer.php'; ?>
</body>
</html>
