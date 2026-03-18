<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

if (session_status() === PHP_SESSION_NONE) session_start();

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

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q) {
    $products = $productModel->search($q, $category_id);
} elseif ($category_id) {
  $products = $productModel->getByCategory($category_id);
} else {
    $products = $productModel->getAll(0);
}
$categories = $categoryModel->getAll();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sản phẩm</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../layouts/header.php'; ?>
  
  <main class="container" style="padding: 40px 20px 60px 20px;">
    <!-- Page Header -->
    <div style="margin-bottom: 40px;">
      <h1 style="font-size: 2.2rem; font-weight: 800; color: #c6a47e; margin: 0 0 10px 0;">Danh sách sản phẩm</h1>
      <p style="color: #666; font-size: 1.05rem; margin: 0;">Khám phá bộ sưu tập nội thất đẹp, chất lượng cao từ HomDecor</p>
    </div>

    <!-- Filter Section -->
    <div style="background: #f9f7f4; padding: 24px; border-radius: 12px; margin-bottom: 36px;">
      <form method="get" style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: end;">
        <div>
          <label style="display: block; color: #666; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Danh mục</label>
          <select name="category_id" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e0d3b8; border-radius: 8px; font-size: 1rem; background: #fff;">
            <option value="">-- Tất cả danh mục --</option>
            <?php foreach ($categories as $c): ?>
              <option value="<?= $c['id'] ?>" <?= ($category_id && $category_id==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label style="display: block; color: #666; font-weight: 600; margin-bottom: 8px; font-size: 0.95rem;">Tìm kiếm</label>
          <input type="text" name="q" placeholder="Nhập tên sản phẩm..." value="<?= htmlspecialchars($q) ?>" style="width: 100%; padding: 10px 12px; border: 1.5px solid #e0d3b8; border-radius: 8px; font-size: 1rem;">
        </div>
        <button type="submit" style="background: #c6a47e; color: #fff; border: none; padding: 10px 28px; border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: background 0.2s;">
          Tìm kiếm
        </button>
      </form>
    </div>

    <!-- Products Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px;">
      <?php foreach ($products as $p): 
        $img = productImageUrl($p['image'], $p['slug'] ?? $p['name']);
        $sale_price = !empty($p['sale_price']) ? $p['sale_price'] : $p['price'];
        $discount = !empty($p['sale_price']) && $p['sale_price'] < $p['price'] ? round((1 - $p['sale_price'] / $p['price']) * 100) : 0;
      ?>
        <div style="background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.06); transition: box-shadow 0.2s, transform 0.2s;" 
             onmouseover="this.style.boxShadow='0 4px 20px rgba(198,164,126,0.15)'; this.style.transform='translateY(-4px)';"
             onmouseout="this.style.boxShadow='0 2px 12px rgba(0,0,0,0.06)'; this.style.transform='translateY(0)';">
          
          <!-- Product Image -->
          <div style="position: relative; width: 100%; aspect-ratio: 1; overflow: hidden; background: #f5f5f5;">
            <img src="<?= $img ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
            <?php if ($discount > 0): ?>
              <span style="position: absolute; top: 8px; right: 8px; background: #d8505f; color: #fff; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 0.85rem;">-<?= $discount ?>%</span>
            <?php endif; ?>
          </div>

          <!-- Product Info -->
          <div style="padding: 18px;">
            <h3 style="font-size: 1.05rem; font-weight: 600; color: #222; margin: 0 0 12px 0; line-height: 1.3; min-height: 2.6em; overflow: hidden;">
              <?= htmlspecialchars($p['name']) ?>
            </h3>

            <!-- Prices -->
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 14px;">
              <span style="font-size: 1.4rem; font-weight: 800; color: #c6a47e;">
                <?= number_format($sale_price, 0, '.', ',') ?>₫
              </span>
              <?php if ($discount > 0): ?>
                <span style="font-size: 0.95rem; color: #999; text-decoration: line-through;">
                  <?= number_format($p['price'], 0, '.', ',') ?>₫
                </span>
              <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; gap: 8px;">
              <a href="<?= BASE_URL ?>/product-detail.php?id=<?= $p['id'] ?>" style="flex: 1; padding: 10px 0; text-align: center; background: #f0f0f0; color: #333; border: none; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem; cursor: pointer; transition: background 0.2s;"
                 onmouseover="this.style.background='#e0e0e0';"
                 onmouseout="this.style.background='#f0f0f0';">
                Chi tiết
              </a>
              <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="flex: 1;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" style="width: 100%; padding: 10px 0; background: #c6a47e; color: #fff; border: none; border-radius: 8px; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: background 0.2s;"
                        onmouseover="this.style.background='#a07c4b';"
                        onmouseout="this.style.background='#c6a47e';">
                  🛒 Giỏ
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <?php if (empty($products)): ?>
      <div style="text-align: center; padding: 60px 20px; background: #f9f7f4; border-radius: 12px; margin-top: 40px;">
        <div style="font-size: 3rem; margin-bottom: 20px;">📭</div>
        <h3 style="font-size: 1.3rem; color: #333; margin-bottom: 10px;">Không tìm thấy sản phẩm</h3>
        <p style="color: #666; margin-bottom: 20px;">Vui lòng thử tìm kiếm với từ khóa khác hoặc chọn danh mục khác</p>
        <a href="<?= BASE_URL ?>/views/products.php" style="display: inline-block; background: #c6a47e; color: #fff; padding: 10px 24px; border-radius: 8px; text-decoration: none; font-weight: 600;">Xem tất cả sản phẩm</a>
      </div>
    <?php endif; ?>
  </main>

  <?php include __DIR__ . '/../layouts/footer.php'; ?>
</body>
</html>
