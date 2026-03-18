<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/User.php';

session_start();
$db = new Database();
$userModel = new User($db);

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $user = $userModel->findAdminByUsername($u);
    if ($user && password_verify($p, $user['password_hash'])) {
      $_SESSION['admin_user'] = $user;
      header('Location: ' . BASE_URL . '/views/admin/products.php');
      exit;
    } else {
      $error = 'Sai tên đăng nhập hoặc mật khẩu.';
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập Admin - Premium Dashboard</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
  <style>
    .login-container {
      position: relative;
      z-index: 10;
      animation: fadeInUp 0.8s ease;
    }
    
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .login-header {
      text-align: center;
      margin-bottom: 32px;
    }
    
    .login-logo {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      margin: 0 auto 20px;
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
      animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
      0%, 100% {
        transform: scale(1);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
      }
      50% {
        transform: scale(1.05);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.6);
      }
    }
    
    .login-title {
      font-size: 2rem;
      font-weight: 800;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 8px;
    }
    
    .login-subtitle {
      color: #64748b;
      font-size: 1rem;
      font-weight: 500;
    }
    
    .input-group {
      position: relative;
      margin-bottom: 24px;
    }
    
    .input-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #1e293b;
      font-size: 0.95rem;
    }
    
    .input-group input {
      width: 100%;
      padding: 14px 16px;
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: white;
      box-sizing: border-box;
    }
    
    .input-group input:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
      transform: translateY(-2px);
      outline: none;
    }
    
    .login-btn {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 12px;
      font-size: 1.1rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
      margin-top: 8px;
      position: relative;
      overflow: hidden;
    }
    
    .login-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.2);
      transition: left 0.5s ease;
    }
    
    .login-btn:hover::before {
      left: 100%;
    }
    
    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 15px 35px rgba(102, 126, 234, 0.4);
    }
    
    .login-btn:active {
      transform: translateY(0);
    }
    
    .error-message {
      background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
      color: #991b1b;
      padding: 14px 18px;
      border-radius: 12px;
      margin-bottom: 24px;
      font-weight: 600;
      font-size: 0.95rem;
      border: 2px solid #fca5a5;
      display: flex;
      align-items: center;
      gap: 10px;
      animation: shake 0.5s ease;
    }
    
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-10px); }
      75% { transform: translateX(10px); }
    }
    
    .login-footer {
      text-align: center;
      margin-top: 32px;
      padding-top: 24px;
      border-top: 2px solid #e2e8f0;
      color: #64748b;
      font-size: 0.9rem;
    }
    
    .feature-list {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      margin-top: 24px;
      padding-top: 24px;
      border-top: 2px solid #e2e8f0;
    }
    
    .feature-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: #64748b;
      font-size: 0.85rem;
      font-weight: 500;
    }
    
    .feature-icon {
      font-size: 1.1rem;
    }
    
    @media (max-width: 500px) {
      .admin-login-box {
        padding: 40px 24px;
      }
      
      .login-title {
        font-size: 1.6rem;
      }
      
      .feature-list {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body class="admin-login">
  <div class="login-container">
    <form method="post" class="admin-login-box">
      <div class="login-header">
        <div class="login-logo">⚡</div>
        <h1 class="login-title">Admin Dashboard</h1>
        <p class="login-subtitle">Đăng nhập để quản lý hệ thống</p>
      </div>
      
      <?php if ($error): ?>
        <div class="error-message">
          <span style="font-size:1.2rem;">⚠️</span>
          <span><?= htmlspecialchars($error) ?></span>
        </div>
      <?php endif; ?>
      
      <div class="input-group">
        <label for="username">Tên đăng nhập</label>
        <input 
          type="text" 
          id="username" 
          name="username" 
          required 
          autocomplete="username"
          placeholder="Nhập tên đăng nhập"
        >
      </div>
      
      <div class="input-group">
        <label for="password">Mật khẩu</label>
        <input 
          type="password" 
          id="password" 
          name="password" 
          required 
          autocomplete="current-password"
          placeholder="Nhập mật khẩu"
        >
      </div>
      
      <button class="login-btn" type="submit">
        <span>Đăng nhập</span>
      </button>
      
      <div class="feature-list">
        <div class="feature-item">
          <span class="feature-icon">✨</span>
          <span>Giao diện hiện đại</span>
        </div>
        <div class="feature-item">
          <span class="feature-icon">🔐</span>
          <span>Bảo mật cao</span>
        </div>
        <div class="feature-item">
          <span class="feature-icon">📊</span>
          <span>Quản lý dễ dàng</span>
        </div>
        <div class="feature-item">
          <span class="feature-icon">⚡</span>
          <span>Hiệu suất tốt</span>
        </div>
      </div>
      
      <div class="login-footer">
        <p>© 2024 Admin Dashboard. Được bảo vệ.</p>
      </div>
    </form>
  </div>
</body>
</html>
