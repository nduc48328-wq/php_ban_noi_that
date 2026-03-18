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

// Handle AJAX request to get product data
if (isset($_GET['action']) && $_GET['action'] === 'get_product' && !empty($_GET['id'])){
    header('Content-Type: application/json');
    $product = $productModel->getById((int)$_GET['id']);
    echo json_encode($product);
    exit;
}

// Handle delete via GET
if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])){
    $productModel->delete((int)$_GET['id']);
    header('Location: ' . BASE_URL . '/views/admin/products.php'); exit;
}

// Ensure 'approved' column exists (safe migration)
$col = $db->queryOne("SHOW COLUMNS FROM products LIKE 'approved'");
if (!$col) {
  // default to 1 (approved) for existing items
  $db->execute("ALTER TABLE products ADD COLUMN approved TINYINT(1) DEFAULT 1 AFTER featured");
}

// Handle add/edit product form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action']) && $_POST['admin_action'] === 'add_or_update_product'){
  $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
  $name = trim($_POST['name'] ?? '');
  $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', trim($_POST['name'] ?? '')));
  $price = (float)($_POST['price'] ?? 0);
  $sale_price = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
  $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
  $description = trim($_POST['description'] ?? '');
  $stock = (int)($_POST['stock'] ?? 0);
  $featured = isset($_POST['featured']) ? 1 : 0;
  
  // Handle image upload (store in UPLOAD_DIR so productImageUrl() can find it)
  $image = null;
  if (!empty($_FILES['image']['name'])){
    // Validate upload: type and size (max 2MB)
    $allowed = ['image/jpeg','image/png','image/webp'];
    $maxSize = 2 * 1024 * 1024; // 2MB
    $f = $_FILES['image'];
    if ($f['error'] === UPLOAD_ERR_OK && in_array($f['type'], $allowed) && $f['size'] <= $maxSize) {
      $uploadDir = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
      if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
      $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
      $filename = uniqid('product_') . '.' . $ext;
      if (move_uploaded_file($f['tmp_name'], $uploadDir . $filename)){
        $image = $filename;
      }
    } else {
      // ignore invalid uploads (you can set an admin error flash here)
    }
  }
  
  $data = [
    'name' => $name,
    'slug' => $slug,
    'price' => $price,
    'sale_price' => $sale_price,
    'category_id' => $category_id,
    'description' => $description,
    'stock' => $stock,
    'featured' => $featured
  ];
  
  if ($id){
    // Update existing product
    if ($image) $data['image'] = $image;
    $productModel->update($id, $data);
  } else {
    // Create new product
    $data['image'] = $image;
    $productModel->create($data);
  }
  
  header('Location: ' . BASE_URL . '/views/admin/products.php'); exit;
}

// Handle admin updates (stock / approved) via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action']) && $_POST['admin_action'] === 'update_product'){
  $id = (int)($_POST['id'] ?? 0);
  $stock = (int)($_POST['stock'] ?? 0);
  $approved = isset($_POST['approved']) && $_POST['approved'] == '1' ? 1 : 0;
  if ($id){
    $db->execute("UPDATE products SET stock = ?, approved = ? WHERE id = ?", [$stock, $approved, $id]);
  }
  header('Location: ' . BASE_URL . '/views/admin/products.php'); exit;
}

// Handle search
$searchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Get products with search filters
if ($searchKeyword || $searchCategory) {
    $products = $productModel->search($searchKeyword, $searchCategory ?: null);
    if (is_object($products) && method_exists($products, 'fetchAll')) {
        $products = $products->fetchAll();
    }
} else {
    $products = $productModel->getAll(200);
}

$categories = $categoryModel->getAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Quản lý sản phẩm</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin">
  <?php include __DIR__ . '/header.php'; ?>

  <main class="admin-main container" style="padding:32px 0 60px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;flex-wrap:wrap;gap:16px;">
      <div>
        <h1 style="font-size:2.2rem;font-weight:800;color:#1e293b;margin-bottom:4px;">Quản lý sản phẩm</h1>
        <p style="color:#475569;font-size:1rem;font-weight:500;">Quản lý toàn bộ sản phẩm của cửa hàng</p>
      </div>
      <button class="btn" onclick="showProductForm()" style="box-shadow:0 4px 15px rgba(102, 126, 234, 0.3);">
        <span style="font-size:1.2rem;margin-right:6px;">+</span> Thêm sản phẩm
      </button>
    </div>
    
    <!-- Search Form -->
    <div style="background:#fff;padding:20px 24px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.05);margin-bottom:24px;">
      <form method="get" action="<?= BASE_URL ?>/views/admin/products.php" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
        <div style="flex:1;min-width:250px;">
          <label style="display:block;margin-bottom:8px;font-weight:600;color:#475569;font-size:0.9rem;">🔍 Tìm kiếm sản phẩm</label>
          <input type="text" name="search" value="<?= htmlspecialchars($searchKeyword) ?>" placeholder="Nhập tên sản phẩm..." style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:8px;font-size:0.95rem;transition:all 0.3s ease;">
        </div>
        
        <div style="min-width:200px;">
          <label style="display:block;margin-bottom:8px;font-weight:600;color:#475569;font-size:0.9rem;">📂 Danh mục</label>
          <select name="category" style="width:100%;padding:10px 14px;border:2px solid #e2e8f0;border-radius:8px;font-size:0.95rem;background:#fff;">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= $searchCategory == $cat['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        
        <div style="display:flex;gap:8px;">
          <button type="submit" class="btn" style="padding:10px 24px;font-weight:600;">
            🔍 Tìm kiếm
          </button>
          <?php if ($searchKeyword || $searchCategory): ?>
            <a href="<?= BASE_URL ?>/views/admin/products.php" class="btn btn-outline" style="padding:10px 24px;font-weight:600;">
              ✖️ Xóa lọc
            </a>
          <?php endif; ?>
        </div>
      </form>
      
      <?php if ($searchKeyword || $searchCategory): ?>
        <div style="margin-top:16px;padding:12px 16px;background:#f0f9ff;border-left:4px solid #3b82f6;border-radius:8px;">
          <strong style="color:#1e40af;">Kết quả tìm kiếm:</strong>
          <span style="color:#475569;">
            Tìm thấy <strong><?= count($products) ?></strong> sản phẩm
            <?php if ($searchKeyword): ?>
              với từ khóa "<strong><?= htmlspecialchars($searchKeyword) ?></strong>"
            <?php endif; ?>
            <?php if ($searchCategory): 
              $selectedCat = array_filter($categories, fn($c) => $c['id'] == $searchCategory);
              $selectedCat = reset($selectedCat);
            ?>
              trong danh mục "<strong><?= htmlspecialchars($selectedCat['name'] ?? '') ?></strong>"
            <?php endif; ?>
          </span>
        </div>
      <?php endif; ?>
    </div>
    
    <!-- Products Table -->
    <table class="admin-table" style="width:100%;background:#fff;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.08);overflow:hidden;border-collapse:collapse;">
      <thead>
        <tr style="background:linear-gradient(135deg, #1e293b 0%, #334155 100%);">
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:left;">Ảnh</th>
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:left;">Tên sản phẩm</th>
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:left;">Giá gốc</th>
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:left;">Ưu đãi</th>
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:center;">Số lượng</th>
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:center;">Trạng thái</th>
          <th style="color:#fff;font-weight:700;font-size:0.9rem;padding:16px;text-align:center;">Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p):
          $img = $p['image'] ? UPLOAD_URL . $p['image'] : BASE_URL . '/assets/images/img/default.png';
        ?>
        <tr style="border-bottom:1px solid #e2e8f0;transition:background 0.2s ease;">
          <td style="padding:12px 16px;">
            <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,0.1);">
          </td>
          <td style="padding:12px 16px;font-weight:600;color:#1e293b;font-size:0.95rem;">
            <?= htmlspecialchars($p['name']) ?>
          </td>
          <td style="padding:12px 16px;font-weight:600;color:#475569;font-size:0.95rem;">
            <?= number_format($p['price'],0,',','.') ?> ₫
          </td>
          <td style="padding:12px 16px;font-weight:700;color:#10b981;font-size:0.95rem;">
            <?= isset($p['sale_price']) && $p['sale_price'] > 0 ? number_format($p['sale_price'],0,',','.') . ' ₫' : '<span style="color:#94a3b8;">—</span>' ?>
          </td>
          <td style="padding:12px 16px;text-align:center;">
            <form method="post" style="display:inline-flex;align-items:center;gap:8px;justify-content:center;">
              <input type="hidden" name="admin_action" value="update_product">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <input type="number" name="stock" value="<?= (int)($p['stock'] ?? 0) ?>" min="0" style="width:70px;padding:8px 10px;border-radius:8px;border:2px solid #e2e8f0;font-size:0.9rem;font-weight:600;text-align:center;">
              <button class="btn btn-sm" type="submit" style="padding:6px 14px;">💾</button>
            </form>
          </td>
          <td style="padding:12px 16px;text-align:center;">
            <form method="post" style="display:inline-flex;align-items:center;gap:8px;justify-content:center;">
              <input type="hidden" name="admin_action" value="update_product">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <select name="status" style="padding:8px 12px;border-radius:8px;border:2px solid #e2e8f0;font-size:0.85rem;font-weight:600;">
                <option value="pending" <?= ($p['status'] ?? '')=='pending' ? 'selected' : '' ?>>⏳ Chuẩn bị</option>
                <option value="shipping" <?= ($p['status'] ?? '')=='shipping' ? 'selected' : '' ?>>🚚 Đang giao</option>
                <option value="done" <?= ($p['status'] ?? '')=='done' ? 'selected' : '' ?>>✅ Hoàn thành</option>
              </select>
              <button class="btn btn-sm" type="submit" style="padding:6px 14px;">💾</button>
            </form>
          </td>
          <td style="padding:12px 16px;text-align:center;">
            <div style="display:flex;gap:8px;justify-content:center;">
              <button onclick="editProduct(<?= $p['id'] ?>)" class="btn-action-square btn-action-edit"><i class="fas fa-pencil-alt"></i> Sửa</button>
              <a href="<?= BASE_URL ?>/views/admin/products.php?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Xóa sản phẩm này?')" class="btn-action-square btn-action-delete"><i class="fas fa-trash"></i> Xóa</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if (empty($products)): ?>
      <div style="background:#fff;padding:22px;border-radius:12px;border:1px solid #f1ece6;margin-top:18px;text-align:center;">Không tìm thấy sản phẩm.</div>
    <?php endif; ?>

    <!-- Popup form thêm/sửa sản phẩm -->
    <div id="productFormPopup" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
      <form method="post" enctype="multipart/form-data" style="background:#fff;padding:24px;border-radius:12px;box-shadow:0 8px 32px rgba(30,41,59,0.2);width:600px;max-width:95vw;max-height:90vh;overflow-y:auto;display:flex;flex-direction:column;gap:12px;">
        <h3 id="formTitle" style="margin:0 0 12px 0;font-size:1.5rem;color:#333;">Thêm sản phẩm</h3>
        <input type="hidden" name="admin_action" value="add_or_update_product">
        <input type="hidden" name="id" id="formProductId" value="">
        
        <label style="display:flex;flex-direction:column;gap:6px;">
          <span style="font-weight:600;color:#555;">Tên sản phẩm <span style="color:red;">*</span></span>
          <input name="name" id="formName" required style="padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;">
        </label>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <label style="display:flex;flex-direction:column;gap:6px;">
            <span style="font-weight:600;color:#555;">Giá gốc <span style="color:red;">*</span></span>
            <input type="number" name="price" id="formPrice" min="0" step="1000" required style="padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;">
          </label>
          
          <label style="display:flex;flex-direction:column;gap:6px;">
            <span style="font-weight:600;color:#555;">Giá ưu đãi</span>
            <input type="number" name="sale_price" id="formSalePrice" min="0" step="1000" style="padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;">
          </label>
        </div>
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
          <label style="display:flex;flex-direction:column;gap:6px;">
            <span style="font-weight:600;color:#555;">Số lượng <span style="color:red;">*</span></span>
            <input type="number" name="stock" id="formStock" min="0" required style="padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;">
          </label>
          
          <label style="display:flex;flex-direction:column;gap:6px;">
            <span style="font-weight:600;color:#555;">Danh mục</span>
            <select name="category_id" id="formCategory" style="padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;">
              <option value="">-- Chọn danh mục --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </label>
        </div>
        
        <label style="display:flex;flex-direction:column;gap:6px;">
          <span style="font-weight:600;color:#555;">Mô tả</span>
          <textarea name="description" id="formDescription" rows="4" style="padding:10px 12px;border-radius:8px;border:1px solid #ddd;font-size:14px;resize:vertical;"></textarea>
        </label>
        
        <label style="display:flex;flex-direction:column;gap:6px;">
          <span style="font-weight:600;color:#555;">Ảnh sản phẩm</span>
          <input type="file" name="image" id="formImage" accept="image/*" style="padding:8px;border-radius:8px;border:1px solid #ddd;font-size:14px;">
          <img id="imagePreview" src="" alt="" style="display:none;max-width:200px;max-height:200px;margin-top:8px;border-radius:8px;object-fit:cover;">
        </label>
        
        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
          <input type="checkbox" name="featured" id="formFeatured" value="1" style="width:18px;height:18px;cursor:pointer;">
          <span style="font-weight:600;color:#555;">Sản phẩm nổi bật</span>
        </label>
        
        <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:8px;">
          <button type="button" class="btn btn-outline" onclick="closeProductForm()" style="padding:10px 24px;">Hủy</button>
          <button type="submit" class="btn" style="padding:10px 24px;">Lưu sản phẩm</button>
        </div>
      </form>
    </div>
    <script>
      function showProductForm(){
        resetForm();
        document.getElementById('productFormPopup').style.display='flex';
        document.getElementById('formTitle').innerText='Thêm sản phẩm mới';
        document.getElementById('formProductId').value='';
      }
      
      function closeProductForm(){
        document.getElementById('productFormPopup').style.display='none';
        resetForm();
      }
      
      function resetForm(){
        document.getElementById('formName').value = '';
        document.getElementById('formPrice').value = '';
        document.getElementById('formSalePrice').value = '';
        document.getElementById('formStock').value = '';
        document.getElementById('formCategory').value = '';
        document.getElementById('formDescription').value = '';
        document.getElementById('formFeatured').checked = false;
        document.getElementById('formImage').value = '';
        document.getElementById('imagePreview').style.display = 'none';
      }
      
      function editProduct(id){
        document.getElementById('productFormPopup').style.display='flex';
        document.getElementById('formTitle').innerText='Sửa sản phẩm';
        document.getElementById('formProductId').value=id;
        
        // Load product data via AJAX
        fetch('<?= BASE_URL ?>/views/admin/products.php?action=get_product&id=' + id)
          .then(response => response.json())
          .then(product => {
            if (product) {
              document.getElementById('formName').value = product.name || '';
              document.getElementById('formPrice').value = product.price || '';
              document.getElementById('formSalePrice').value = product.sale_price || '';
              document.getElementById('formStock').value = product.stock || 0;
              document.getElementById('formCategory').value = product.category_id || '';
              document.getElementById('formDescription').value = product.description || '';
              document.getElementById('formFeatured').checked = product.featured == 1;
              
              // Show image preview if exists
              if (product.image) {
                const imgUrl = '<?= UPLOAD_URL ?>' + product.image;
                document.getElementById('imagePreview').src = imgUrl;
                document.getElementById('imagePreview').style.display = 'block';
              }
            }
          })
          .catch(error => {
            console.error('Error loading product:', error);
            alert('Không thể tải thông tin sản phẩm. Vui lòng thử lại.');
          });
      }
      
      // Image preview on file select
      document.getElementById('formImage').addEventListener('change', function(e){
        const file = e.target.files[0];
        if (file) {
          const reader = new FileReader();
          reader.onload = function(e){
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
          };
          reader.readAsDataURL(file);
        }
      });
      
      // Close popup when clicking outside
      document.getElementById('productFormPopup').addEventListener('click', function(e){
        if (e.target === this) {
          closeProductForm();
        }
      });
    </script>
  </main>
</body>
</html>
