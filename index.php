<?php
require_once 'core/config.php';
require_once 'core/database_new.php';
require_once 'core/functions.php';
require_once 'models/Product.php';
require_once 'models/Category.php';
require_once 'models/Article.php';

$db = new Database();
$productModel = new Product($db);
$categoryModel = new Category($db);
$articleModel = new Article($db);

$featuredProducts = $productModel->getFeatured(8);
$categories = $categoryModel->getAll();

$cartCount = getCartCount();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nội Thất Cao Cấp - Furniture Luxury</title>
    <meta name="description" content="Chuyên cung cấp nội thất cao cấp, hiện đại cho mọi không gian sống">
    <meta property="og:title" content="Nội Thất Cao Cấp - Furniture Luxury">
    <meta property="og:description" content="Chuyên cung cấp nội thất cao cấp, hiện đại">
    <meta property="og:type" content="website">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  
    <a class="skip-link" href="#main">Bỏ qua tới nội dung chính</a>

    <?php include __DIR__ . '/views/layouts/header.php'; ?>

    <main id="main">

    <section class="hero" style="background: url('assets/images/SF.jpg') center/cover no-repeat; position: relative;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0,0,0,0.6), rgba(0,0,0,0.3)); z-index: 1;"></div>
        <div class="container hero-content">
            <h1>Nội Thất Cao Cấp Cho Không Gian Thượng Lưu</h1>
            <p>Chọn lọc sản phẩm thiết kế, chất lượng và bền bỉ — biến ngôi nhà của bạn thành tổ ấm đáng mơ ước.</p>
            <div style="margin-top:18px; display:flex; gap:12px; flex-wrap:wrap;">
                <a href="products.php" class="btn" style="background:#ff6b35;">Xem Bộ Sưu Tập</a>
                <a href="views/cart.php" class="btn btn-ghost" style="color:#fff; border-color: rgba(255,255,255,0.85);">Mua Ngay</a>
            </div>
        </div>
    </section>

    <!-- FEATURED CATEGORIES SHOWCASE -->
    <section class="section" style="padding: 60px 0;">
        <div class="container">
            <div class="featured-categories-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; margin-bottom: 40px;">
                <!-- Phòng Khách -->
                <div class="featured-category-item" style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; height: 100%; min-height: 350px;">
                        <div style="padding: 40px; display: flex; flex-direction: column; justify-content: center; background: #fff;">
                            <h2 style="font-size: 28px; font-weight: 600; margin-bottom: 16px; color: #2c3e50;">Mẫu thiết kế<br>phòng khách</h2>
                            <p style="color: #666; line-height: 1.6; margin-bottom: 20px; font-size: 14px;">Phòng khách là không gian chính của ngôi nhà, là nơi sum họp gia đình</p>
                            <a href="<?= BASE_URL ?>/phong-khach.php" style="color: #d4a574; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                                MẪU PHÒNG KHÁCH →
                            </a>
                        </div>
                        <div style="background: url('assets/images/phongkhach/Sofamilano.jpg') center/cover no-repeat;"></div>
                    </div>
                </div>

                <!-- Đồ Trang Trí -->
                <div class="featured-category-item" style="position: relative; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.3s ease;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; height: 100%; min-height: 350px;">
                        <div style="background: url('assets/images/phongkhach/tu_ruoi_mini.webp') center/cover no-repeat;"></div>
                        <div style="padding: 40px; display: flex; flex-direction: column; justify-content: center; background: #fff;">
                            <h2 style="font-size: 28px; font-weight: 600; margin-bottom: 16px; color: #2c3e50;">Đồ trang trí</h2>
                            <p style="color: #666; line-height: 1.6; margin-bottom: 20px; font-size: 14px;">Mang lại những nguồn cảm hứng và nét sinh động cho không gian</p>
                            <a href="<?= BASE_URL ?>/products.php?category=phong-khach" style="color: #d4a574; text-decoration: none; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; font-size: 14px;">
                                KHÁM PHÁ →
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Responsive styles -->
            <style>
                @media (max-width: 768px) {
                    .featured-categories-grid {
                        grid-template-columns: 1fr !important;
                        gap: 20px !important;
                    }
                    .featured-category-item > div {
                        grid-template-columns: 1fr !important;
                        min-height: auto !important;
                    }
                    .featured-category-item > div > div {
                        min-height: 250px;
                    }
                }
                .featured-category-item:hover {
                    transform: translateY(-5px);
                }
            </style>
        </div>
    </section>

    <!-- CATEGORIES STRIP -->
    <section class="section" style="padding: 28px 0 40px;">
        <div class="container">
            <div class="section-title reveal-on-scroll">
                <h2>Danh Mục Sản Phẩm</h2>
                <p>Chọn theo không gian hoặc phong cách</p>
            </div>
            <div class="categories-grid reveal-on-scroll" style="margin-top:18px;">
                <?php if (!empty($categories)): foreach ($categories as $cat): ?>
                <?php
                    $catImg = productImageUrl($cat['image'] ?? '', $cat['slug'] ?? null);
                    $slug = isset($cat['slug']) && $cat['slug'] !== '' ? $cat['slug'] : 'category-' . (int)$cat['id'];
                    $roomPages = [
                        'phong-an' => 'views/phong-an.php',
                        'phong-ngu' => 'views/phong-ngu.php',
                        'phong-bep' => 'views/phong-bep.php',
                        'phong-khach' => 'views/phong-khach.php',
                        'phong-lam-viec' => 'views/phong-lam-viec.php',
                    ];
                    if (isset($roomPages[$slug])) {
                        $url = BASE_URL . '/' . $roomPages[$slug];
                    } else {
                        $url = BASE_URL . '/products.php?category=' . urlencode($slug);
                    }
                ?>
                <a href="<?php echo $url; ?>" class="category-card" aria-label="Xem sản phẩm danh mục <?php echo e($cat['name']); ?>">
                    <img src="<?php echo $catImg; ?>" alt="<?php echo e($cat['name']); ?>">
                    <div class="category-overlay">
                        <div class="category-content">
                            <h3 class="category-title"><?php echo e($cat['name']); ?></h3>
                            <p class="category-sub">Xem sản phẩm</p>
                        </div>
                    </div>
                    <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:4px;">
                        <span>Đã bán <?php echo isset($product['sold_count']) ? (int)$product['sold_count'] : rand(5,100); ?></span>
                        <span class="rating" style="color:#ffb400;">
                            <?php for($i=1;$i<=5;$i++): ?>★<?php endfor; ?>
                        </span>
                    </div>
                </a>
                <?php endforeach; else: ?>
                <div>Chưa có danh mục. Hãy thêm danh mục trong admin hoặc import dữ liệu.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- GIẢM GIÁ SECTION -->
    <section class="section" style="background: #F5F5F5;">
        <div class="container">
            <div class="section-header-center reveal-on-scroll">
                <h2>Sản Phẩm Giảm Giá</h2>
                <p>Ưu đãi đặc biệt cho các sản phẩm hot nhất</p>
                <a href="products.php?sort=sale" class="view-all-link">Xem tất cả →</a>
            </div>
            <div class="products-grid five-cols">
                <?php
                $saleProducts = $productModel->getOnSale(5);
                foreach ($saleProducts as $index => $product):
                    $discount = round((($product['price'] - $product['sale_price']) / $product['price']) * 100);
                ?>
                <a class="product-card" style="transition-delay: <?php echo $index * 0.1; ?>s; text-decoration:none; color:inherit; position:relative;" href="product-detail.php?id=<?php echo $product['id']; ?>">
                    <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="redirect" value="<?= BASE_URL ?>/views/cart.php">
                        <button type="submit" class="product-cart-hover" title="Thêm vào giỏ hàng">🛒</button>
                    </form>
                    <div class="product-image">
                        <?php $mainImg = productImageUrl($product['image'], $product['slug'] ?? null); ?>
                        <img src="<?php echo $mainImg; ?>" alt="<?php echo e($product['name']); ?>" onerror="this.src='https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'">
                        <span class="product-badge">-<?php echo $discount; ?>%</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Giảm giá</div>
                        <h3 class="product-name"><?php echo e($product['name']); ?></h3>
                        <div class="product-price">
                            <span class="price-current"><?php echo formatPrice($product['sale_price']); ?></span>
                            <span class="price-old"><?php echo formatPrice($product['price']); ?></span>
                        </div>
                        <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:2px;">
                            <span>Đã bán <?php echo isset($product['sold_count']) ? (int)$product['sold_count'] : rand(5,100); ?></span>
                            <span class="rating" style="color:#ffb400;">
                                <?php for($i=1;$i<=5;$i++): ?>★<?php endfor; ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- NỔI BẬT/ƯU ĐÃI SECTION -->
    <section class="section">
        <div class="container">
            <div class="section-header-center reveal-on-scroll">
                <h2>Sản Phẩm Ưu Đãi</h2>
                <p>Những sản phẩm được khách hàng yêu thích nhất</p>
                <a href="products.php?featured=1" class="view-all-link">Xem tất cả →</a>
            </div>
            
            <div class="products-grid five-cols">
                <?php
                $hotProducts = $productModel->getPromoted(5);
                foreach ($hotProducts as $index => $product):
                ?>
                <a class="product-card" style="transition-delay: <?php echo $index * 0.1; ?>s; text-decoration:none; color:inherit; position:relative;" href="product-detail.php?id=<?php echo $product['id']; ?>">
                    <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="redirect" value="<?= BASE_URL ?>/views/cart.php">
                        <button type="submit" class="product-cart-hover" title="Thêm vào giỏ hàng">🛒</button>
                    </form>
                    <div class="product-image">
                        <?php $mainImg = productImageUrl($product['image'], $product['slug'] ?? null); ?>
                        <img src="<?php echo $mainImg; ?>" alt="<?php echo e($product['name']); ?>" onerror="this.src='https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'">
                        <span class="product-badge">Nổi bật</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Nổi bật</div>
                        <h3 class="product-name"><?php echo e($product['name']); ?></h3>
                        <div class="product-price">
                            <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']) { ?>
                            <span class="price-current"><?php echo formatPrice($product['sale_price']); ?></span>
                            <span class="price-old"><?php echo formatPrice($product['price']); ?></span>
                            <?php } else { ?>
                            <span class="price-current"><?php echo formatPrice($product['price']); ?></span>
                            <?php } ?>
                        </div>
                        <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:2px;">
                            <span>Đã bán <?php echo isset($product['sold_count']) ? (int)$product['sold_count'] : rand(5,100); ?></span>
                            <span class="rating" style="color:#ffb400;">
                                <?php for($i=1;$i<=5;$i++): ?>★<?php endfor; ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ĐỀ XUẤT SECTION -->
    <section class="section" style="background: #F5F5F5;">
        <div class="container">
            <div class="section-header-center reveal-on-scroll">
                <h2>Sản Phẩm Đề Xuất</h2>
                <p>Gợi ý dành riêng cho bạn</p>
                <a href="products.php?sort=recommended" class="view-all-link">Xem tất cả →</a>
            </div>
            <div class="products-grid five-cols">
                <?php
                $suggestProducts = $productModel->getRecommended(5);
                foreach ($suggestProducts as $index => $product):
                ?>
                <a class="product-card" style="transition-delay: <?php echo $index * 0.1; ?>s; text-decoration:none; color:inherit; position:relative;" href="product-detail.php?id=<?php echo $product['id']; ?>">
                    <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="redirect" value="<?= BASE_URL ?>/views/cart.php">
                        <button type="submit" class="product-cart-hover" title="Thêm vào giỏ hàng">🛒</button>
                    </form>
                    <div class="product-image">
                        <?php $mainImg = productImageUrl($product['image'], $product['slug'] ?? null); ?>
                        <img src="<?php echo $mainImg; ?>" alt="<?php echo e($product['name']); ?>" onerror="this.src='https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'">
                        <span class="product-badge">Đề xuất</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category">Đề xuất</div>
                        <h3 class="product-name"><?php echo e($product['name']); ?></h3>
                        <div class="product-price">
                            <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']) { ?>
                            <span class="price-current"><?php echo formatPrice($product['sale_price']); ?></span>
                            <span class="price-old"><?php echo formatPrice($product['price']); ?></span>
                            <?php } else { ?>
                            <span class="price-current"><?php echo formatPrice($product['price']); ?></span>
                            <?php } ?>
                        </div>
                        <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:2px;">
                            <span>Đã bán <?php echo isset($product['sold_count']) ? (int)$product['sold_count'] : rand(5,100); ?></span>
                            <span class="rating" style="color:#ffb400;">
                                <?php for($i=1;$i<=5;$i++): ?>★<?php endfor; ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
  
    <section class="section" style="background: #fff;">
        <div class="container">
            <div class="section-title reveal-on-scroll">
                <h2>Bán Chạy</h2>
                <p>Chỉ có tại HomeDecor, số lượng có hạn!</p>
            </div>
            <div class="products-grid five-cols">
                <?php
                // Lấy 10 sản phẩm bán chạy nhất từ model
                $bestSellingProducts = $productModel->getBestSellers(10);
                if (empty($bestSellingProducts) && !empty($featuredProducts)) {
                    // Fallback: lấy 10 sản phẩm đầu tiên từ featuredProducts nếu chưa có dữ liệu bán chạy
                    $bestSellingProducts = array_slice($featuredProducts, 0, 10);
                }
                foreach ($bestSellingProducts as $index => $product):
                ?>
                <a class="product-card" style="transition-delay: <?php echo $index * 0.1; ?>s; text-decoration:none; color:inherit; position:relative;" href="product-detail.php?id=<?php echo $product['id']; ?>">
                    <form method="post" action="<?= BASE_URL ?>/cart-action.php" style="display:inline;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="redirect" value="<?= BASE_URL ?>/views/cart.php">
                        <button type="submit" class="product-cart-hover" title="Thêm vào giỏ hàng">🛒</button>
                    </form>
                    <div class="product-image">
                        <img src="<?php echo productImageUrl($product['image'], $product['slug'] ?? null); ?>" alt="<?php echo e($product['name']); ?>" onerror="this.src='https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=400&fit=crop'">
                        <span class="product-badge">Bán chạy</span>
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?php echo e($product['category_name']); ?></div>
                        <h3 class="product-name"><?php echo e($product['name']); ?></h3>
                        <div class="product-price">
                            <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                            <span class="price-current"><?php echo formatPrice($product['sale_price']); ?></span>
                            <span class="price-old"><?php echo formatPrice($product['price']); ?></span>
                            <?php else: ?>
                            <span class="price-current"><?php echo formatPrice($product['price']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="product-meta" style="display:flex;align-items:center;gap:10px;font-size:13px;color:#888;margin-top:2px;">
                            <span>Đã bán <?php echo isset($product['sold_count']) ? (int)$product['sold_count'] : rand(50,500); ?></span>
                            <span class="rating" style="color:#ffb400;">
                                <?php for($i=1;$i<=5;$i++): ?>★<?php endfor; ?>
                            </span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
                .blog-card:hover h3 { color: var(--color-accent); }
            </style>
        </div>
    </section>
    </main>

    <!-- FOOTER -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Furniture Luxury</h3>
                    <p>Nội thất cao cấp cho mọi không gian sống</p>
                    <p style="margin-top: 20px;">
                        📍 123 Nguyễn Huệ, Q.1, TP.HCM<br>
                        📞 0901 234 567<br>
                        ✉️ info@furnitureluxury.vn
                    </p>
                </div>
                
                <div class="footer-section">
                    <h3>Về Chúng Tôi</h3>
                    <ul>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="#">Tin tức</a></li>
                        <li><a href="#">Liên hệ</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Chính Sách</h3>
                    <ul>
                        <li><a href="#">Chính sách bảo hành</a></li>
                        <li><a href="#">Chính sách đổi trả</a></li>
                        <li><a href="#">Chính sách vận chuyển</a></li>
                        <li><a href="#">Chính sách bảo mật</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Hỗ Trợ Khách Hàng</h3>
                    <ul>
                        <li><a href="#">Hướng dẫn đặt hàng</a></li>
                        <li><a href="#">Hướng dẫn thanh toán</a></li>
                        <li><a href="#">Câu hỏi thường gặp</a></li>
                        <li><a href="#">Tư vấn miễn phí</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Furniture Luxury. All rights reserved. Designed with ❤️</p>
            </div>
        </div>
    </footer>

   
</body>
</html>