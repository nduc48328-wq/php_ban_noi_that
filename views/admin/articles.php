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

// Handle Delete
if (isset($_POST['delete_id'])) {
    $articleModel->delete($_POST['delete_id']);
    header('Location: ' . BASE_URL . '/views/admin/articles.php'); exit;
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$articles = $articleModel->getAll($limit, $offset);
$total = $articleModel->countAll();
$totalPages = ceil($total / $limit);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Quản lý bài viết</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin">
  <?php include __DIR__ . '/header.php'; ?>

  <main class="admin-main container" style="padding: 20px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Danh sách bài viết</h2>
        <a href="<?= BASE_URL ?>/views/admin/article_form.php" class="btn">Thêm bài viết</a>
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th style="width: 100px;">Hình ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Ngày tạo</th>
                    <th style="width: 150px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($articles)): ?>
                    <tr><td colspan="5" style="text-align:center;">Chưa có bài viết nào.</td></tr>
                <?php else: foreach ($articles as $article): ?>
                    <tr>
                        <td><?= $article['id'] ?></td>
                        <td>
                            <?php if (!empty($article['image'])): ?>
                                <img src="<?= htmlspecialchars($article['image']) ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <span style="color: #999; font-size: 0.8em;">No image</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?= BASE_URL ?>/article-detail.php?id=<?= $article['id'] ?>" target="_blank" style="color: #333; font-weight: 500; text-decoration: none;">
                                <?= htmlspecialchars($article['title']) ?>
                            </a>
                        </td>
                        <td><?= date('d/m/Y', strtotime($article['created_at'])) ?></td>
                        <td>
                            <div style="display: flex; gap: 8px;">
                                <a href="<?= BASE_URL ?>/views/admin/article_form.php?id=<?= $article['id'] ?>" class="btn-sm btn-edit">Sửa</a>
                                <form method="post" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?');" style="display: inline;">
                                    <input type="hidden" name="delete_id" value="<?= $article['id'] ?>">
                                    <button type="submit" class="btn-sm btn-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div class="pagination" style="margin-top: 20px; display: flex; justify-content: center; gap: 5px;">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>" class="page-link <?= $i == $page ? 'active' : '' ?>" 
               style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: <?= $i == $page ? '#fff' : '#333' ?>; background: <?= $i == $page ? '#007bff' : '#fff' ?>;">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>

  </main>
</body>
</html>
