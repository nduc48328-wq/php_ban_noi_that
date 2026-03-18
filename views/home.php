<?php
// Trang home cơ bản (nếu index.php không dùng template riêng)
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/functions.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../models/Product.php';

$db = new Database();
$productModel = new Product($db);

$onSale = $productModel->getOnSale(8);
$promoted = $productModel->getPromoted(8);
$recommended = $productModel->getRecommended(8);
$featured = $productModel->getFeatured(8);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Quanan - Nội thất cao cấp</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
  <?php include __DIR__ . '/layouts/header.php'; ?>
  <main class="container">
    <!-- Hero: full-screen slides using featured products -->
    <section class="hero reveal-on-scroll">
      <div class="hero__slides">
        <?php $slides = array_slice($featured, 0, 3); ?>
        <?php if (empty($slides)): ?>
          <div class="hero__slide active" style="background:#eae6e2;display:flex;align-items:center;justify-content:center">
            <div class="hero__content">
              <div class="hero__eyebrow">HomeDecor</div>
              <h1 class="hero__title">Nội thất cao cấp cho không gian sống đẳng cấp</h1>
              <p class="hero__desc">Thiết kế tối giản, chất liệu sang trọng — mang hơi thở nghệ thuật vào căn nhà bạn.</p>
              <a class="hero__cta" href="<?= BASE_URL ?>/products.php">Xem bộ sưu tập</a>
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($slides as $i => $s): ?>
            <?php $bg = productImageUrl($s['image'], $s['slug']); ?>
            <div class="hero__slide <?= $i === 0 ? 'active' : '' ?>" style="background-image:url('<?= e($bg) ?>');background-size:cover;background-position:center">
              <div class="hero__content">
                <div class="hero__eyebrow"><?= e($s['category_name'] ?? 'Sản phẩm') ?></div>
                <h1 class="hero__title"><?= e($s['name']) ?></h1>
                <p class="hero__desc">Khám phá thiết kế độc đáo và ưu đãi đặc biệt hôm nay.</p>
                <a class="hero__cta" href="<?= BASE_URL ?>/product-detail.php?slug=<?= urlencode($s['slug']) ?>">Xem chi tiết</a>
              </div>
              <div class="hero__media" aria-hidden="true">
                <img src="<?= e($bg) ?>" alt="<?= e($s['name']) ?>">
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="section" style="padding-top:120px;">
      <div class="section-title">
        <h2>Sản Phẩm Giảm Giá</h2>
        <p>Các mặt hàng đang có ưu đãi tốt</p>
      </div>
      <div class="products-grid">
        <?php foreach ($onSale as $p): ?>
          <div class="product-card">
            <div class="product-image">
              <?php $img = productImageUrl($p['image'], $p['slug']); ?>
              <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>">
              <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
                <?php $pct = round((1 - ($p['sale_price'] / $p['price'])) * 100); ?>
                <div class="product-badge">Giảm <?= $pct ?>%</div>
              <?php endif; ?>
            </div>
            <div class="product-info">
              <div class="product-category"><?= e($p['category_name'] ?? '') ?></div>
              <div class="product-name"><?= e($p['name']) ?></div>
              <div class="product-price">
                <div class="price-current"><?= formatPrice($p['sale_price'] ?: $p['price']) ?></div>
                <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
                  <div class="price-old"><?= formatPrice($p['price']) ?></div>
                <?php endif; ?>
              </div>
              <div class="product-actions">
                <a class="btn-view" href="<?= BASE_URL ?>/product-detail.php?slug=<?= urlencode($p['slug']) ?>">Xem</a>
                <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline-block;">
                  <input type="hidden" name="action" value="add">
                  <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                  <button class="btn-add-cart" type="submit">Thêm vào giỏ</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>


      <div class="section-title" style="margin-top:40px">
        <h2>Bán Chạy</h2>
        <p>Các sản phẩm được nhiều khách hàng lựa chọn</p>
      </div>

      <div class="products-grid">
        <?php
        // Lấy sản phẩm bán chạy nhất (dựa trên số lượng đã bán ra)
        $bestSellers = $productModel->getBestSellers(8);
        foreach ($bestSellers as $p): ?>
          <div class="product-card">
            <div class="product-image">
              <?php $img = productImageUrl($p['image'], $p['slug']); ?>
              <img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>">
            </div>
            <div class="product-info">
              <div class="product-category"><?= e($p['category_name'] ?? '') ?></div>
              <div class="product-name"><?= e($p['name']) ?></div>
              <div class="product-price">
                <div class="price-current"><?= formatPrice($p['sale_price'] ?: $p['price']) ?></div>
                <?php if (!empty($p['sale_price']) && $p['sale_price'] < $p['price']): ?>
                  <div class="price-old"><?= formatPrice($p['price']) ?></div>
                <?php endif; ?>
              </div>
              <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;">
                <span>Đã bán <?= isset($p['sold_count']) ? (int)$p['sold_count'] : rand(5,100) ?></span>
                <span class="rating" style="color:#ffb400;">
                  <?php $stars = rand(4,5); for($i=1;$i<=5;$i++): ?>
                    <?= $i <= $stars ? '★' : '☆' ?>
                  <?php endfor; ?>
                </span>
              </div>
              <div class="product-actions">
                <a class="btn-view" href="<?= BASE_URL ?>/product-detail.php?slug=<?= urlencode($p['slug']) ?>">Xem</a>
                <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline-block;">
                  <input type="hidden" name="action" value="add">
                  <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                  <button class="btn-add-cart" type="submit">Thêm vào giỏ</button>
                </form>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </section>
  </main>

  <footer style="padding:40px;text-align:center;background:#111;color:#fff">© <?= date('Y') ?> Quanan</footer>
  <!-- <script src="<?= BASE_URL ?>/assets/js/site.js"></script> -->
</body>
</html>
