<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models/Category.php';

session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}

$db = new Database();
$productModel = new Product($db);
$categoryModel = new Category($db);

$product = null;
$error = '';
$success = '';

// Load product if editing
if (isset($_GET['id'])) {
    $product = $productModel->getById($_GET['id']);
    if (!$product) {
        header('Location: ' . BASE_URL . '/views/admin/products.php'); exit;
    }
}

// Load categories
$categories = $categoryModel->getAll();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $sale_price = !empty($_POST['sale_price']) ? $_POST['sale_price'] : null;
    $category_id = $_POST['category_id'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $description = $_POST['description'] ?? '';
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    // Simple slug generation
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

    $image = $product['image'] ?? ''; // Keep old image by default

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../assets/images/';
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetFile = $uploadDir . $fileName;
        
        // Validate image type
        $check = getimagesize($_FILES['image']['tmp_name']);
        if($check !== false) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $image = $fileName;
            } else {
                $error = "Lỗi khi upload ảnh.";
            }
        } else {
            $error = "File không phải là ảnh.";
        }
    }

    if (!$error) {
        $data = [
            'name' => $name,
            'slug' => $slug,
            'price' => $price,
            'sale_price' => $sale_price,
            'category_id' => $category_id,
            'description' => $description,
            'stock' => $stock,
            'featured' => $featured,
            'image' => $image
        ];

        if ($product) {
            // Update
            if ($productModel->update($product['id'], $data)) {
                header('Location: ' . BASE_URL . '/views/admin/products.php'); exit;
            } else {
                $error = "Lỗi khi cập nhật sản phẩm.";
            }
        } else {
            // Create
            if ($productModel->create($data)) {
                header('Location: ' . BASE_URL . '/views/admin/products.php'); exit;
            } else {
                $error = "Lỗi khi tạo sản phẩm.";
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
  <style>
      .form-group { margin-bottom: 15px; }
      .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
      .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
      .form-container { max-width: 800px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
  <!-- CKEditor 4 CDN -->
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body class="admin">
  <header class="admin-header">
    <div class="container">
      <h1><?= $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>
    </div>
  </header>

  <main class="admin-main container" style="padding: 20px 0;">
    <div class="form-container">
        <?php if ($error): ?>
            <div style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tên sản phẩm</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Danh mục</label>
                <select name="category_id" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($product && $product['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>Giá gốc</label>
                    <input type="number" name="price" value="<?= $product['price'] ?? '' ?>" required>
                </div>
                <div style="flex: 1;">
                    <label>Giá khuyến mãi (nếu có)</label>
                    <input type="number" name="sale_price" value="<?= $product['sale_price'] ?? '' ?>">
                </div>
            </div>

            <div class="form-group" style="display: flex; gap: 20px;">
                <div style="flex: 1;">
                    <label>Số lượng trong kho</label>
                    <input type="number" name="stock" value="<?= $product['stock'] ?? 0 ?>" required>
                </div>
                <div style="flex: 1; display: flex; align-items: center; margin-top: 25px;">
                    <label style="margin-bottom: 0; cursor: pointer;">
                        <input type="checkbox" name="featured" value="1" <?= (!empty($product['featured'])) ? 'checked' : '' ?> style="width: auto;"> Sản phẩm nổi bật
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label>Mô tả</label>
                <textarea name="description" id="editor1" rows="5"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Hình ảnh</label>
                <?php if (!empty($product['image'])): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="<?= BASE_URL ?>/assets/images/<?= htmlspecialchars($product['image']) ?>" style="height: 100px; border-radius: 4px;">
                        <p style="font-size: 0.9em; color: #666;">Ảnh hiện tại</p>
                    </div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <a href="<?= BASE_URL ?>/views/admin/products.php" class="btn btn-outline" style="margin-right: 10px;">Hủy</a>
                <button type="submit" class="btn">Lưu sản phẩm</button>
            </div>
        </form>
    </div>
  </main>

  <script>
      CKEDITOR.replace('editor1');
  </script>
</body>
</html>
