<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Article.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$db = new Database();
$articleModel = new Article($db);
$posts = $articleModel->getLatest(20); // Get more posts for the main blog page

include __DIR__ . '/../layouts/header.php';
?>
<main class="container" style="padding:40px 0 60px 0; min-height:70vh;">
  <h1 class="blog-title-main">Bài viết nổi bật</h1>
  
  <?php if (empty($posts)): ?>
      <p>Chưa có bài viết nào.</p>
  <?php else: ?>
  <div class="blog-list">
    <?php foreach ($posts as $post): ?>
      <div class="blog-card">
        <a href="<?= BASE_URL ?>/article-detail.php?id=<?= $post['id'] ?>" class="blog-thumb" style="display:block;">
          <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>" onerror="this.src='https://images.unsplash.com/photo-1556912167-f556f1f39faa?w=800&h=450&fit=crop&q=80'">
        </a>
        <div class="blog-body">
          <h2 class="blog-title">
              <a href="<?= BASE_URL ?>/article-detail.php?id=<?= $post['id'] ?>" style="text-decoration:none; color:inherit;">
                  <?= htmlspecialchars($post['title']) ?>
              </a>
          </h2>
          <div class="blog-excerpt"><?= htmlspecialchars($post['summary']) ?></div>
          <div class="blog-meta">
            <span class="blog-date">🗓 <?= date('d/m/Y', strtotime($post['created_at'])) ?></span>
            <a href="<?= BASE_URL ?>/article-detail.php?id=<?= $post['id'] ?>" class="blog-btn">Xem ngay</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
