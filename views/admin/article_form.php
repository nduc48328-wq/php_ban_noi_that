<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Article.php';

session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}

$db = new Database();
$articleModel = new Article($db);

$article = null;
$error = '';

// Load article if editing
if (isset($_GET['id'])) {
    $article = $articleModel->getById($_GET['id']);
    if (!$article) {
        header('Location: ' . BASE_URL . '/views/admin/articles.php'); exit;
    }
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    
    // Generate Slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));

    $image = $article['image'] ?? '';

    // Handle Image Upload (Simple URL or File Upload logic - for now using URL input or File)
    // Here we will support both URL input or File upload if needed. 
    // For simplicity based on previous code, let's allow URL input or File upload.
    // Let's check if file was uploaded
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../assets/images/articles/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['image_file']['name']);
        $targetFile = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $targetFile)) {
            $image = BASE_URL . '/assets/images/articles/' . $fileName;
        }
    } elseif (!empty($_POST['image_url'])) {
        $image = $_POST['image_url'];
    }

    if (empty($title)) $error = "Vui lòng nhập tiêu đề.";
    
    if (!$error) {
        $data = [
            'title' => $title,
            'slug' => $slug,
            'image' => $image,
            'content' => $content
        ];

        if ($article) {
            if ($articleModel->update($article['id'], $data)) {
                header('Location: ' . BASE_URL . '/views/admin/articles.php'); exit;
            } else {
                $error = "Lỗi khi cập nhật bài viết.";
            }
        } else {
            if ($articleModel->create($data)) {
                header('Location: ' . BASE_URL . '/views/admin/articles.php'); exit;
            } else {
                $error = "Lỗi khi tạo bài viết.";
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= $article ? 'Sửa bài viết' : 'Thêm bài viết' ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
  <style>
      .form-group { margin-bottom: 15px; }
      .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
      .form-group input[type="text"], .form-group input[type="url"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
      .form-container { max-width: 900px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
  </style>
  <!-- CKEditor 4 CDN -->
  <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body class="admin">
  <?php include __DIR__ . '/header.php'; ?>

  <main class="admin-main container" style="padding: 20px 0;">
    <div class="form-container">
        <h2><?= $article ? 'Sửa bài viết' : 'Thêm bài viết' ?></h2>
        
        <?php if ($error): ?>
            <div style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Tiêu đề</label>
                <input type="text" name="title" value="<?= htmlspecialchars($article['title'] ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label>Hình ảnh (URL hoặc Upload)</label>
                <?php if (!empty($article['image'])): ?>
                    <div style="margin-bottom: 10px;">
                        <img src="<?= htmlspecialchars($article['image']) ?>" style="height: 100px; border-radius: 4px;">
                    </div>
                <?php endif; ?>
                <input type="text" name="image_url" placeholder="Nhập URL ảnh..." value="<?= htmlspecialchars($article['image'] ?? '') ?>" style="margin-bottom: 5px;">
                <input type="file" name="image_file" accept="image/*">
            </div>

            <div class="form-group">
                <label>Nội dung</label>
                <textarea name="content" id="editor1" rows="10" cols="80">
                    <?= htmlspecialchars($article['content'] ?? '') ?>
                </textarea>
            </div>

            <div style="margin-top: 20px; text-align: right;">
                <a href="<?= BASE_URL ?>/views/admin/articles.php" class="btn btn-outline" style="margin-right: 10px;">Hủy</a>
                <button type="submit" class="btn">Lưu bài viết</button>
            </div>
        </form>
    </div>
  </main>

  <script>
      CKEDITOR.replace('editor1');
  </script>
</body>
</html>
