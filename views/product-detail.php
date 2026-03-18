<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../core/functions.php';
require_once __DIR__ . '/../models/Product.php';

$db = new Database();
$productModel = new Product($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $productModel->getById($id);
if (!$product) {
    echo "<p>Sản phẩm không tồn tại</p>"; exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($product['name']) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat:700,600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Inter:400,500&display=swap" rel="stylesheet">
</head>
<body class="page-product-detail">
  <?php include __DIR__ . '/layouts/header.php'; ?>
  <main class="container">
    <div class="product-detail-container">
      <div class="product-detail-left">
        <div class="product-detail-image">
          <img id="main-image" src="<?= productImageUrl($product['image'], $product['slug'] ?? $product['name']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        </div>
        <div class="product-detail-thumbs">
            <?php
            // Main image
            $img = productImageUrl($product['image'], $product['slug'] ?? $product['name']);
            $thumbs = [$img];

            // If product has a gallery field (JSON array or comma-separated), include those first
            $galleryCandidates = [];
            if (!empty($product['gallery'])) {
              $g = $product['gallery'];
              $decoded = json_decode($g, true);
              if (is_array($decoded)) $galleryCandidates = $decoded;
              else $galleryCandidates = array_filter(array_map('trim', explode(',', $g)));
            } elseif (!empty($product['images'])) {
              // legacy 'images' field (comma-separated)
              $galleryCandidates = array_filter(array_map('trim', explode(',', $product['images'])));
            }
            foreach ($galleryCandidates as $gimg) {
              if (!$gimg) continue;
              if (preg_match('#^https?://#i', $gimg)) {
                $thumbs[] = $gimg;
              } else {
                $thumbs[] = UPLOAD_URL . ltrim($gimg, '/');
              }
            }

            // Keep existing filename variant detection as fallback
            if (!empty($product['image'])){
              $info = pathinfo($product['image']);
              // Only proceed if extension exists
              if (isset($info['extension']) && isset($info['filename'])) {
                $candidates = [
                  $info['filename'] . '-2.' . $info['extension'],
                  $info['filename'] . '-3.' . $info['extension'],
                  $info['filename'] . '_2.' . $info['extension'],
                  $info['filename'] . '_3.' . $info['extension'],
                  $info['filename'] . '-detail.' . $info['extension'],
                  $info['filename'] . '-hover.' . $info['extension']
                ];
                foreach ($candidates as $c){
                  if (file_exists(UPLOAD_DIR . $c)) $thumbs[] = UPLOAD_URL . $c;
                }
              }
            }
            // Ensure we show at least 4 thumbnails for better UX.
            // Prefer unique gallery/main images; if still fewer than 4, use distinct Unsplash placeholders
            $thumbs = array_values(array_unique($thumbs));
            $unsplash_base = 'https://source.unsplash.com/1200x800/?interior';
            $seed = (int)($product['id'] ?? time());
            $attempt = 1;
            while (count($thumbs) < 4) {
              $candidate = $unsplash_base . '&sig=' . ($seed * 10 + $attempt);
              if (!in_array($candidate, $thumbs)) {
                $thumbs[] = $candidate;
              }
              $attempt++;
            }
            ?>
          <?php foreach ($thumbs as $i => $t): ?>
            <div class="product-detail-thumb<?= $i===0? ' selected':'' ?>">
              <img src="<?= $t ?>" alt="thumb">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="product-detail-right">
        <h1 class="product-detail-title"><?= htmlspecialchars($product['name']) ?></h1>
        <?php if (!empty($product['category_name'])): ?>
          <div class="product-detail-meta">Danh mục: <a href="<?= BASE_URL ?>/products.php?category_id=<?= $product['category_id'] ?>" style="color:var(--color-accent);font-weight:600;"> <?= e($product['category_name']) ?> </a></div>
        <?php endif; ?>
        <div class="product-detail-price">
          <?php if (isset($product['sale_price']) && $product['sale_price'] > 0): ?>
            <?= number_format($product['sale_price'],0,',','.') ?>₫
            <span class="product-detail-oldprice"> <?= number_format($product['price'],0,',','.') ?>₫ </span>
            <span style="red" class="product-detail-badge">Giảm</span>
          <?php else: ?>
            <?= number_format($product['price'],0,',','.') ?>₫
          <?php endif; ?>
        </div>
        <div class="product-detail-meta">Số lượng: <strong><?= (int)$product['stock'] ?></strong></div>
        <div class="product-detail-desc"> <?= nl2br(htmlspecialchars($product['description'])) ?> </div>
        <form id="cartForm" method="post" action="<?= BASE_URL ?>/cart-action.php">
          <div class="product-detail-qty">
            <label for="quantity">Số lượng:</label>
            <button type="button" class="pd-qty-btn" onclick="var i=this.parentNode.querySelector('input');i.value=Math.max(1,parseInt(i.value)-1)">−</button>
            <input type="number" id="quantity" name="quantity" value="1" min="1">
            <button type="button" class="pd-qty-btn" onclick="var i=this.parentNode.querySelector('input');i.value=parseInt(i.value)+1">+</button>
          </div>
          <div class="product-detail-actions">
            <button type="submit" name="add_to_cart" class="btn-add-cart" onclick="addToCartHandler(event)">
              <svg width="22" height="22" fill="none" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM7.16 14.26l.03.01c.13.02.26.03.39.03h7.92c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 0020 6H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44c-.16.28-.25.61-.25.97 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25 0-.05.02-.09.04-.13l1.1-1.99z" fill="#C6A47E"/></svg> Thêm vào giỏ
            </button>
            <button type="button" class="btn-buy-now" onclick="buyNowHandler()">Mua ngay</button>
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
          </div>
        </form>
        <div id="cart-message" style="display:none;position:fixed;top:24px;right:24px;z-index:9999;background:rgba(255,255,255,0.98);border:1.5px solid #C6A47E;padding:8px 18px;border-radius:10px;box-shadow:0 2px 12px rgba(198,164,126,0.13);color:#1A1A1A;font-size:0.98rem;font-weight:600;letter-spacing:0.2px;min-width:180px;text-align:center;">Đã thêm vào giỏ!</div>
        <div class="product-detail-info-row" style="display:flex;gap:24px;margin-top:32px;flex-wrap:wrap;">
          <div class="product-detail-info-box" style="background:#f9f9f9;border:1.5px solid #e7e7e7;border-radius:16px;padding:22px 24px;min-width:220px;flex:1 1 220px;box-shadow:0 2px 8px rgba(198,164,126,0.06);margin-bottom:12px;">
            <h4 style="font-size:1.15rem;font-weight:700;color:var(--color-accent);margin-bottom:10px;">Ưu điểm</h4>
            <ul style="padding-left:18px;margin:0;">
              <li>Thiết kế sang trọng, phù hợp phong cách Luxury</li>
              <li>Chất liệu cao cấp, bền đẹp</li>
              <li>Bảo hành 2 năm, hỗ trợ lắp đặt</li>
            </ul>
          </div>
          <div class="product-detail-info-box" style="background:#f9f9f9;border:1.5px solid #e7e7e7;border-radius:16px;padding:22px 24px;min-width:220px;flex:1 1 220px;box-shadow:0 2px 8px rgba(198,164,126,0.06);margin-bottom:12px;">
            <h4 style="font-size:1.15rem;font-weight:700;color:var(--color-accent);margin-bottom:10px;">Nhược điểm</h4>
            <ul style="padding-left:18px;margin:0;">
              <li>Giá thành cao hơn so với sản phẩm phổ thông</li>
              <li>Kích thước lớn, cần không gian rộng</li>
              <li>Thời gian giao hàng có thể lâu hơn</li>
            </ul>
          </div>
          <div class="product-detail-info-box" style="background:#f9f9f9;border:1.5px solid #e7e7e7;border-radius:16px;padding:22px 24px;min-width:220px;flex:1 1 220px;box-shadow:0 2px 8px rgba(198,164,126,0.06);margin-bottom:12px;">
            <h4 style="font-size:1.15rem;font-weight:700;color:var(--color-accent);margin-bottom:10px;">Thông số kỹ thuật</h4>
            <ul style="padding-left:18px;margin:0;">
              <li>Kích thước: 220x180x90cm</li>
              <li>Chất liệu: Gỗ óc chó, da thật</li>
              <li>Màu sắc: Tùy chọn</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <script>
    // Thumbnail click: đổi ảnh lớn
    document.querySelectorAll('.product-detail-thumb').forEach(function(t){
      t.addEventListener('click',function(){
        document.querySelectorAll('.product-detail-thumb').forEach(x=>x.classList.remove('selected'));
        t.classList.add('selected');
        document.getElementById('main-image').src = t.querySelector('img').src;
      })
    });

    // Thêm vào giỏ: AJAX + thông báo
    function addToCartHandler(e) {
      e.preventDefault();
      var form = document.getElementById('cartForm');
      var formData = new FormData(form);
      fetch(form.action, {
        method: 'POST',
        body: formData
      })
      .then(res => res.ok ? res.text() : Promise.reject(res))
      .then(() => {
        var msg = document.getElementById('cart-message');
        msg.style.display = 'block';
        setTimeout(function(){ msg.style.display = 'none'; }, 1800);
      });
    }

    // Mua ngay: chuyển hướng đến trang thanh toán
    function buyNowHandler() {
      var form = document.getElementById('cartForm');
      form.action = '<?= BASE_URL ?>/cart-action.php?buynow=1';
      form.submit();
    }
    </script>
    <?php
    // ...existing code sản phẩm gợi ý...
    ?>
    <?php if (!empty($suggested)): ?>
    <!-- ...existing code sản phẩm gợi ý... -->
    <?php endif; ?>
  </main>
  <?php include __DIR__ . '/layouts/footer.php'; ?>
</body>
</html>
