<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../core/functions.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

$db = new Database();
$productModel = new Product($db);
$categoryModel = new Category($db);

// Resolve the category by slug 'phong-lam-viec'
$category = $categoryModel->getBySlug('phong-lam-viec');
if (!$category) {
  http_response_code(404);
  echo "<h1>Danh mục 'Phòng Làm Việc' không tìm thấy</h1>";
  exit;
}
$category_id = (int)$category['id'];

$perPage = 10;
$page = isset($_GET['p']) ? max(1,(int)$_GET['p']) : 1;
$offset = ($page - 1) * $perPage;
$total = $productModel->countByCategory($category_id);
$maxTotal = 20;
$displayTotal = min((int)$total, $maxTotal);
$pages = (int)ceil($displayTotal / $perPage);
if ($pages < 1) $pages = 1;
if ($offset >= $displayTotal) {
  $page = $pages;
  $offset = ($page - 1) * $perPage;
}
$limitFetch = ($displayTotal - $offset) > 0 ? min($perPage, $displayTotal - $offset) : 0;
$productsStmt = $limitFetch > 0 ? $productModel->getByCategory($category_id, $limitFetch, $offset) : [];
$products = [];
if ($productsStmt) {
  if (is_object($productsStmt) && method_exists($productsStmt, 'fetchAll')) {
    $products = $productsStmt->fetchAll();
  } elseif (is_array($productsStmt)) {
    $products = $productsStmt;
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Phòng Ăn - Sản phẩm</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Phòng Ăn - Sản phẩm</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
  <!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Phòng Ăn - Nội Thất Cao Cấp</title>

  <!-- FONT + CSS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css">

 =
</head>

<body>
<?php include __DIR__ . '/layouts/header.php'; ?>

<main class="container" style="padding:28px 16px;">
  <div class="section-title">
    <h2>Phòng Làm Việc</h2>
  </div>

  <div class="products-grid">

    <?php if (empty($products)): ?>
        <p>Chưa có sản phẩm trong danh mục này.</p>

    <?php else: foreach ($products as $product): ?>
        
        <a class="product-card" 
           href="product-detail.php?id=<?php echo $product['id']; ?>" 
           style="text-decoration:none; color:inherit; position:relative;">

          <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline;">
              <input type="hidden" name="action" value="add">
              <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
              <input type="hidden" name="redirect" value="<?= BASE_URL ?>/views/cart.php">
              <button type="submit" class="product-cart-hover" title="Thêm vào giỏ hàng">🛒</button>
          </form>

          <div class="product-image">
            <?php $mainImg = productImageUrl($product['image'], $product['slug'] ?? null); ?>
            <img src="<?php echo $mainImg; ?>" 
                 alt="<?php echo e($product['name']); ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'">

            <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): 
                $discount = round((($product['price'] - $product['sale_price'])/$product['price'])*100);
            ?>
              <span class="product-badge">-<?php echo $discount; ?>%</span>
            <?php endif; ?>
          </div>

          <div class="product-info">
            <?php if (!empty($product['category_name'])): ?>
                <div class="product-category" style="font-size:13px;color:#777;margin-bottom:4px;">
                  <?php echo e($product['category_name']); ?>
                </div>
            <?php endif; ?>

            <h3 class="product-name"><?php echo e($product['name']); ?></h3>

            <div class="product-price">
              <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                  <span class="price-current"><?php echo formatPrice($product['sale_price']); ?></span>
                  <span class="price-old"><?php echo formatPrice($product['price']); ?></span>
              <?php else: ?>
                  <span class="price-current"><?php echo formatPrice($product['price']); ?></span>
              <?php endif; ?>
            </div>

            <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:4px;">
              <span>Đã bán <?php echo isset($product['sold_count']) ? (int)$product['sold_count'] : rand(5,150); ?></span>
              <span class="rating" style="color:#ffb400;">★★★★★</span>
            </div>
          </div>

        </a>

    <?php endforeach; endif; ?>

  </div>

    <?php if ($total > $perPage): ?>
      <nav class="pagination-wrap">
        <ul class="pagination">
          <?php $pages = (int)ceil($total / $perPage); ?>
          <?php if ($page > 1): ?>
            <li><a href="?p=<?php echo $page-1 ?>" class="page-link">« Trước</a></li>
          <?php endif; ?>
          <?php for ($i=1;$i<=$pages;$i++): ?>
            <li><a href="?p=<?php echo $i ?>" class="page-link<?php if ($i==$page) echo ' active'; ?>"><?php echo $i ?></a></li>
          <?php endfor; ?>
          <?php if ($page < $pages): ?>
            <li><a href="?p=<?php echo $page+1 ?>" class="page-link">Tiếp »</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/layouts/footer.php'; ?>
</body>
</html>