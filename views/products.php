<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

$db = new Database();
$productModel = new Product($db);
$categoryModel = new Category($db);

// Accept either numeric category_id or a category slug via `category`
$category_id = null;
if (isset($_GET['category_id']) && $_GET['category_id'] !== '') {
  $category_id = (int)$_GET['category_id'];
} elseif (isset($_GET['category']) && $_GET['category'] !== '') {
  // try to resolve slug to id
  $cat = $categoryModel->getBySlug($_GET['category']);
  if ($cat) $category_id = (int)$cat['id'];
}

$search = isset($_GET['search']) ? trim($_GET['search']) : (isset($_GET['q']) ? trim($_GET['q']) : '');

$sort = isset($_GET['sort']) ? $_GET['sort'] : '';
$featured = isset($_GET['featured']) ? (int)$_GET['featured'] : 0;

if ($search) {
    $stmt = $productModel->search($search, $category_id);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} elseif ($category_id) {
    $stmt = $productModel->getByCategory($category_id);
    $products = is_object($stmt) ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt;
} else {
    // Handle filters
    if ($sort === 'sale') {
        $products = $productModel->getOnSale(20);
    } elseif ($featured) {
        $products = $productModel->getFeatured(20);
    } elseif ($sort === 'recommended') {
        $products = $productModel->getRecommended(20);
    } else {
        $stmt = $productModel->getAll(0);
        $products = is_object($stmt) ? $stmt->fetchAll(PDO::FETCH_ASSOC) : $stmt;
    }
}
$categories = $categoryModel->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title><?= $search ? 'Tìm kiếm: ' . htmlspecialchars($search) : 'Sản phẩm' ?> - Web Đồ Gia Dụng</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/layouts/header.php'; ?>
  <main class="container" style="padding-top: 120px; padding-bottom: 60px;">
    
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;gap:20px;">
        <div>
            <h2 style="font-size:2rem;margin-bottom:8px;color:#1e293b;font-weight:700;">
                <?php
                if ($search) echo 'Kết quả tìm kiếm';
                elseif ($category_id) echo 'Danh mục sản phẩm';
                elseif ($sort === 'sale') echo 'Sản phẩm giảm giá';
                elseif ($featured) echo 'Sản phẩm nổi bật';
                elseif ($sort === 'recommended') echo 'Sản phẩm đề xuất';
                else echo 'Tất cả sản phẩm';
                ?>
            </h2>
            <?php if ($search): ?>
                <p style="color:#64748b;">Tìm thấy <strong><?= count($products) ?></strong> sản phẩm cho từ khóa "<strong><?= htmlspecialchars($search) ?></strong>"</p>
            <?php endif; ?>
        </div>
        
        <form method="get" style="display:flex;gap:10px;background:#fff;padding:6px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.05);">
            <select name="category_id" style="padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;outline:none;color:#475569;font-family:inherit;">
                <option value="">Tất cả danh mục</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($category_id && $category_id==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search" placeholder="Tìm sản phẩm..." value="<?= htmlspecialchars($search) ?>" style="padding:8px 12px;border:1px solid #e2e8f0;border-radius:6px;outline:none;width:200px;font-family:inherit;">
            <button class="btn" type="submit" style="padding:8px 20px;background:#4f46e5;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:600;font-family:inherit;">Lọc</button>
            <?php if ($search || $category_id): ?>
                <a href="products.php" style="display:flex;align-items:center;padding:0 12px;color:#64748b;text-decoration:none;font-weight:500;">✕</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="products-grid five-cols">
      <?php $count = 0; ?>
      <?php foreach ($products as $p): ?>
        <?php
          // resolve image URL (supports remote URLs)
          $img = productImageUrl($p['image'], $p['slug'] ?? $p['name']);
          $hoverUrl = '';
          if (!empty($p['image'])) {
            $orig = $p['image'];
            $info = pathinfo($orig);
            $ext = isset($info['extension']) ? '.' . $info['extension'] : '';
            $candidates = [
              $info['filename'] . '-2' . $ext,
              $info['filename'] . '_2' . $ext,
              $info['filename'] . '-hover' . $ext
            ];
            foreach ($candidates as $cand) {
              if (file_exists(UPLOAD_DIR . $cand)) {
                $hoverUrl = UPLOAD_URL . $cand;
                break;
              }
            }
          }
          $count++;
        ?>
        <a class="product-card" style="text-decoration:none; color:inherit; position:relative;" href="product-detail.php?id=<?php echo $p['id']; ?>">
            <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                <input type="hidden" name="redirect" value="<?= BASE_URL ?>/views/cart.php">
                <button type="submit" class="product-cart-hover" title="Thêm vào giỏ hàng">🛒</button>
            </form>
            <div class="product-image">
                <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['name']) ?>" <?= $hoverUrl ? 'data-hover="'.$hoverUrl.'"' : '' ?> onerror="this.src='https://via.placeholder.com/600x400?text=No+Image'">
                <?php if ($hoverUrl): ?>
                  <img class="hover-img" src="<?= $hoverUrl ?>" alt="">
                <?php endif; ?>
                <?php if (!empty($p['badge'])): ?>
                  <span class="product-badge badge-<?= $p['badge'] ?>"><?= htmlspecialchars($p['badge']) ?></span>
                <?php endif; ?>
            </div>
            <div class="product-info">
                <h3 class="product-name" title="<?= htmlspecialchars($p['name']) ?>"><?= htmlspecialchars($p['name']) ?></h3>
                <div class="product-price">
                    <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
                    <span class="price-current"><?php echo formatPrice($p['sale_price']); ?></span>
                    <span class="price-old"><?php echo formatPrice($p['price']); ?></span>
                    <?php else: ?>
                    <span class="price-current"><?php echo formatPrice($p['price']); ?></span>
                    <?php endif; ?>
                </div>
                <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:2px;">
                    <span>Đã bán <?php echo isset($p['sold_count']) ? (int)$p['sold_count'] : rand(5,100); ?></span>
                    <span class="rating" style="color:#ffb400;">
                        <?php for($i=1;$i<=5;$i++): ?>★<?php endfor; ?>
                    </span>
                </div>
            </div>
        </a>
      <?php endforeach; ?>
    </div>
  </main>
  <!-- JS removed per request; site works without JavaScript -->
</body>
</html>
