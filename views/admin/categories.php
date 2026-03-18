<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Category.php';

session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}

$db = new Database();
$categoryModel = new Category($db);

// Handle AJAX request to get category data
if (isset($_GET['action']) && $_GET['action'] === 'get_category' && !empty($_GET['id'])){
    header('Content-Type: application/json');
    $category = $categoryModel->find((int)$_GET['id']);
    echo json_encode($category);
    exit;
}

// Handle delete - DISABLED
// if (isset($_GET['action']) && $_GET['action'] === 'delete' && !empty($_GET['id'])){
//     $categoryModel->delete((int)$_GET['id']);
//     header('Location: ' . BASE_URL . '/views/admin/categories.php'); exit;
// }

// Handle add/edit category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action']) && $_POST['admin_action'] === 'add_or_update_category'){
    $id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $name));
    
    if ($id){
        // Update existing category
        $db->execute("UPDATE categories SET name = ?, slug = ? WHERE id = ?", [$name, $slug, $id]);
    } else {
        // Create new category
        $categoryModel->create($name);
    }
    
    header('Location: ' . BASE_URL . '/views/admin/categories.php'); exit;
}

$categories = $categoryModel->getAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Quản lý danh mục</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin">
  <?php include __DIR__ . '/header.php'; ?>

  <main class="admin-main container" style="padding:32px 0 60px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px;flex-wrap:wrap;gap:16px;">
      <div>
        <h1 style="font-size:2.2rem;font-weight:800;color:#1e293b;margin-bottom:4px;">Quản lý danh mục</h1>
        <p style="color:#475569;font-size:1rem;font-weight:500;">Quản lý các danh mục sản phẩm</p>
      </div>
      <button class="btn" onclick="showCategoryForm()" style="box-shadow:0 4px 15px rgba(102, 126, 234, 0.3);">
        <span style="font-size:1.2rem;margin-right:6px;">+</span> Thêm danh mục
      </button>
    </div>

    <table class="admin-table" style="width:100%;background:#fff;border-radius:14px;box-shadow:0 2px 12px rgba(198,164,126,0.07);overflow:hidden;">
      <thead>
        <tr>
          <th>ID</th>
          <th>Tên danh mục</th>
          <th>Slug</th>
          <th>Số sản phẩm</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): 
          // Count products in this category
          $productCount = $db->queryOne("SELECT COUNT(*) as total FROM products WHERE category_id = ?", [$cat['id']]);
          $count = $productCount['total'] ?? 0;
        ?>
        <tr>
          <td><?= $cat['id'] ?></td>
          <td><strong><?= htmlspecialchars($cat['name']) ?></strong></td>
          <td><code><?= htmlspecialchars($cat['slug'] ?? '') ?></code></td>
          <td><span class="badge badge-info"><?= $count ?> sản phẩm</span></td>
          <td>
            <div style="display:flex;gap:8px;">
              <button onclick="editCategory(<?= $cat['id'] ?>)" class="btn-action-square btn-action-edit"><i class="fas fa-pencil-alt"></i> Sửa</button>
              <!-- <a class="btn btn-danger btn-sm" href="<?= BASE_URL ?>/views/admin/categories.php?action=delete&id=<?= $cat['id'] ?>" onclick="return confirm('Xóa danh mục này? Các sản phẩm trong danh mục sẽ không bị xóa.')" style="padding:6px 10px;font-size:0.85rem;" title="Xóa">🗑️</a> -->
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <?php if (empty($categories)): ?>
      <div style="background:#fff;padding:22px;border-radius:12px;border:1px solid #f1ece6;margin-top:18px;text-align:center;">Không tìm thấy danh mục.</div>
    <?php endif; ?>

    <!-- Popup form thêm/sửa danh mục -->
    <div id="categoryFormPopup" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
      <form method="post" style="background:#fff;padding:32px;border-radius:16px;box-shadow:0 8px 32px rgba(30,41,59,0.2);min-width:400px;max-width:90vw;">
        <h3 id="formTitle" style="margin:0 0 20px 0;font-size:1.5rem;color:#333;">Thêm danh mục</h3>
        <input type="hidden" name="admin_action" value="add_or_update_category">
        <input type="hidden" name="id" id="formCategoryId" value="">
        
        <label style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
          <span style="font-weight:600;color:#555;">Tên danh mục <span style="color:red;">*</span></span>
          <input name="name" id="formName" required style="padding:12px;border-radius:8px;border:2px solid #e2e8f0;font-size:14px;">
        </label>
        
        <div style="display:flex;gap:12px;justify-content:flex-end;">
          <button type="button" class="btn btn-outline" onclick="closeCategoryForm()">Hủy</button>
          <button type="submit" class="btn">Lưu danh mục</button>
        </div>
      </form>
    </div>

    <script>
      function showCategoryForm(){
        document.getElementById('categoryFormPopup').style.display='flex';
        document.getElementById('formTitle').innerText='Thêm danh mục mới';
        document.getElementById('formCategoryId').value='';
        document.getElementById('formName').value='';
      }
      
      function closeCategoryForm(){
        document.getElementById('categoryFormPopup').style.display='none';
      }
      
      function editCategory(id){
        document.getElementById('categoryFormPopup').style.display='flex';
        document.getElementById('formTitle').innerText='Sửa danh mục';
        document.getElementById('formCategoryId').value=id;
        
        // Load category data via AJAX
        fetch('<?= BASE_URL ?>/views/admin/categories.php?action=get_category&id=' + id)
          .then(response => response.json())
          .then(category => {
            if (category) {
              document.getElementById('formName').value = category.name || '';
            }
          })
          .catch(error => {
            console.error('Error loading category:', error);
            alert('Không thể tải thông tin danh mục. Vui lòng thử lại.');
          });
      }
      
      // Close popup when clicking outside
      document.getElementById('categoryFormPopup').addEventListener('click', function(e){
        if (e.target === this) {
          closeCategoryForm();
        }
      });
    </script>
  </main>
</body>
</html>
