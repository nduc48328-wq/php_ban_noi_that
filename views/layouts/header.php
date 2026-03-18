<?php
// Shared header with categories dropdown
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../core/functions.php';
require_once __DIR__ . '/../../models/Category.php';

$db = new Database();
$catModel = new Category($db);
$categories = $catModel->getAll();
?>
<!doctype html>
<!-- Shared header -->
   <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
<header class="header">
  <div class="container header-content">
    
    <?php
    // Kiểm tra file 1.png có tồn tại
      $logoPath = __DIR__ . '/../../assets/images/1.png';
      $logoUrl  = file_exists($logoPath) 
          ? BASE_URL . '/assets/images/1.png'
          : BASE_URL . '/assets/images/logo.png';
      
    ?>
   <a class="logo" href="<?= BASE_URL ?>">
  <img src="<?= $logoUrl ?>" alt="HomeDecor" class="site-logo">
      <span class="visually-hidden">Furniture Shop</span>
</a>
<style>.logo {
    display: flex;
    align-items: center;
    justify-content: flex-start;   /* căn trái */
    height: 50px;                  /* chiều cao header (có thể chỉnh) */
}

.logo .site-logo {
    height: 150px;                  /* kích thước logo (nhỏ lại) */
    width: auto;
    object-fit: contain;
    object-position: center;
}
</style>
    <nav>
      <ul class="nav-menu">
        <li><a href="<?= BASE_URL ?>">Trang chủ</a></li>
        <li class="nav-item has-dropdown">
          <a href="<?= BASE_URL ?>/products.php">Sản phẩm ▾</a>
          <div class="dropdown">
              <?php
              // Use the slug stored in DB to build links. Map known room slugs to dedicated pages,
              // otherwise link to the product listing filtered by category slug.
              $roomPages = [
                  'phong-an' => 'phong-an.php',
                  'phong-ngu' => 'phong-ngu.php',
                  'phong-bep' => 'phong-bep.php',
                  'phong-khach' => 'phong-khach.php',
                  'phong-lam-viec' => 'phong-lam-viec.php',
              ];
              foreach ($categories as $c):
                  $slug = isset($c['slug']) && $c['slug'] !== '' ? $c['slug'] : 'category-' . (int)$c['id'];
                    if (isset($roomPages[$slug])) {
                      // Point to the file under /views/ so header links open the exact view file
                      $url = BASE_URL . '/views/' . $roomPages[$slug];
                    } else {
                      $url = BASE_URL . '/products.php?category=' . urlencode($slug);
                    }
              ?>
                <a class="dropdown-item" href="<?php echo $url; ?>" aria-label="Xem sản phẩm danh mục <?php echo e($c['name']); ?>"><?php echo e($c['name']); ?></a>
              <?php endforeach; ?>
          </div>
        </li>
        <li><a href="<?= BASE_URL ?>/views/baiviet/index.php">Bài viết</a></li>
        <li><a href="<?= BASE_URL ?>/views/contact.php">Liên hệ</a></li>
      </ul>
    </nav>

    <div class="header-actions">
      <form class="search-box" action="<?= BASE_URL ?>/views/products.php" method="get">
        <input name="search" placeholder="Tìm kiếm..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit">Tìm</button>
      </form>
      <a class="icon-btn cart-btn" href="<?= BASE_URL ?>/views/cart.php" title="Giỏ hàng">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h7.72a2 2 0 0 0 2-1.61l1.38-7.39H6"/></svg>
        <span class="cart-count" aria-hidden="false"><?= getCartCount() ?></span>
      </a>
      <a class="icon-btn fav-btn" href="<?= BASE_URL ?>/favorites.php" title="Yêu thích">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41 0.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
      </a>
      <?php if (!empty($_SESSION['user'])): ?>
        <div class="user-menu-container" style="position:relative;">
          <a class="user-name" href="<?= BASE_URL ?>/views/user/profile.php" title="Tài khoản" style="display:flex;align-items:center;gap:6px;text-decoration:none;color:#333;font-weight:600;">
            <div style="width:32px;height:32px;background:#4f46e5;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;">
              <?= strtoupper(substr($_SESSION['user']['name'] ?? 'U', 0, 1)) ?>
            </div>
            <span class="user-label">Hi, <?= htmlspecialchars(explode(' ', $_SESSION['user']['name'])[0] ?? 'Bạn') ?></span>
          </a>
          <div class="user-dropdown">
            <a href="<?= BASE_URL ?>/views/user/profile.php#info">👤 Thông tin cá nhân</a>
            <a href="<?= BASE_URL ?>/views/user/profile.php#orders">📦 Đơn hàng của tôi</a>
            <a href="<?= BASE_URL ?>/views/user/profile.php#password">🔒 Đổi mật khẩu</a>
            <div style="border-top:1px solid #eee;margin:4px 0;"></div>
            <a href="<?= BASE_URL ?>/views/user/logout.php" style="color:#ef4444;">🚪 Đăng xuất</a>
          </div>
        </div>
        <style>
          .user-menu-container:hover .user-dropdown { display: block; }
          .user-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            width: 200px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 8px 0;
            z-index: 1000;
          }
          .user-dropdown a {
            display: block;
            padding: 8px 16px;
            color: #475569;
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s;
          }
          .user-dropdown a:hover { background: #f8fafc; color: #4f46e5; }
          @media (max-width: 768px) { .user-label { display: none; } }
        </style>
      <?php else: ?>
        <div style="display:flex;gap:12px;align-items:center;">
            <a href="<?= BASE_URL ?>/views/user/login.php" style="font-weight:600;color:#475569;text-decoration:none;font-size:0.95rem;">Đăng nhập</a>
            <a href="<?= BASE_URL ?>/views/user/register.php" class="btn-primary" style="padding:8px 16px;border-radius:20px;background:#4f46e5;color:#fff;text-decoration:none;font-size:0.9rem;font-weight:600;">Đăng ký</a>
        </div>
      <?php endif; ?>
      <a class="admin-link" href="<?= BASE_URL ?>/views/admin/login.php" style="font-weight:700;color:#C6A47E;padding:6px 16px;border-radius:8px;background:#fff2e0;border:1.5px solid #C6A47E;margin-left:12px;">Admin</a>
    </div>
  </div>
</header>
<?php
// Show flash message (one-time) if set in session
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['flash_message'])):
  $msg = $_SESSION['flash_message'];
  unset($_SESSION['flash_message']);
?>
  <div class="flash-message" role="status" aria-live="polite"><?= e($msg) ?></div>
<?php
endif;

