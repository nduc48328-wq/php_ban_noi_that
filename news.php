<?php
require_once __DIR__ . '/core/config.php';
require_once __DIR__ . '/core/database_new.php';
require_once __DIR__ . '/models/Article.php';

$db = new Database();
$articleModel = new Article($db);

// Get latest articles for sidebar
$latestArticles = $articleModel->getAll(5, 0);

// Get featured/main article (for now just the first one or specific logic)
// In a real app, you might have a 'featured' flag. Here we just take the first one as main if exists.
$mainArticle = !empty($latestArticles) ? $latestArticles[0] : null;

// Pagination for main content list if we want to show more than just one
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 5; 
$offset = ($page - 1) * $limit;
$articles = $articleModel->getAll($limit, $offset);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tin Tức - Furniture Luxury</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .news-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            margin-top: 40px;
            margin-bottom: 60px;
        }

        /* Sidebar Styles */
        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }

        .sidebar-post {
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: flex-start;
        }
        
        .sidebar-post img {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
        }

        .sidebar-post-content {
            flex: 1;
        }

        .sidebar-post-title {
            font-size: 0.95rem;
            font-weight: 600;
            line-height: 1.4;
            margin-bottom: 5px;
        }

        .sidebar-post-title a {
            text-decoration: none;
            color: #333;
            transition: color 0.2s;
        }

        .sidebar-post-title a:hover {
            color: var(--color-accent);
        }

        .sidebar-post-meta {
            font-size: 0.8rem;
            color: #777;
        }

        /* Main Content Styles */
        .main-content {
            /* */
        }

        .banner-section {
            position: relative;
            margin-bottom: 40px;
        }

        .banner-image {
            width: 100%;
            height: auto;
            border-radius: 8px;
            display: block;
        }

        .banner-text-overlay {
            position: absolute;
            bottom: 40px;
            right: 40px;
            text-align: right;
            color: #333; /* Adjust based on image */
        }

        .banner-title {
            font-size: 3rem;
            font-weight: 300;
            line-height: 1.2;
            margin-bottom: 10px;
        }
        
        .banner-title strong {
            font-weight: 700;
            display: block;
        }

        .banner-subtitle {
             font-size: 1.2rem;
             letter-spacing: 2px;
             text-transform: uppercase;
             color: #555;
        }

        @media (max-width: 768px) {
            .news-layout {
                grid-template-columns: 1fr;
            }
            .sidebar {
                order: 2; /* Move sidebar to bottom on mobile if desired, or keep top */
            }
        }
    </style>
</head>
<body>
    <?php include 'views/layouts/header.php'; ?>
    
    <main class="container" style="padding-top: 20px;">
        <div class="news-layout">
            <!-- LEFT SIDEBAR -->
            <aside class="sidebar">
                <h3 class="sidebar-title">BÀI VIẾT MỚI NHẤT</h3>
                
                <?php if (!empty($latestArticles)): foreach ($latestArticles as $article): ?>
                <div class="sidebar-post">
                    <?php if (!empty($article['image'])): ?>
                    <a href="article-detail.php?id=<?= $article['id'] ?>">
                        <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>">
                    </a>
                    <?php endif; ?>
                    <div class="sidebar-post-content">
                        <h4 class="sidebar-post-title">
                            <a href="article-detail.php?id=<?= $article['id'] ?>"><?= htmlspecialchars($article['title']) ?></a>
                        </h4>
                        <div class="sidebar-post-meta">
                            Freelancer - Kiểu<br>
                            <?= date('d.m.Y', strtotime($article['created_at'])) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; else: ?>
                    <p>Chưa có bài viết nào.</p>
                <?php endif; ?>
            </aside>

            <!-- RIGHT CONTENT -->
            <div class="main-content">
                <!-- Banner/Featured Area mimicking the image -->
                <div class="banner-section">
                    <!-- Placeholder image or dynamic if we had a banner management -->
                    <img src="assets/images/banner_news.jpg" onerror="this.src='https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?q=80&w=1000&auto=format&fit=crop'" class="banner-image" alt="Banner">
                    
                    <!-- Text overlay mimicking the image "14 NGÀY ĐỔI HÀNG..." -->
                    <!-- Note: In a real dynamic app, this might be content from the latest 'featured' article or a static banner block -->
                    <!-- For now, I will leave it as a static banner to match the visual request, or use the main article if available -->
                </div>

                <!-- List of other articles or content could go here -->
                <div class="articles-list">
                     <h2 style="font-size: 1.5rem; margin-bottom: 20px; font-weight: 600;">Tin tức nổi bật</h2>
                     <?php foreach ($articles as $article): ?>
                        <div style="margin-bottom: 30px;">
                            <h3 style="font-size: 1.3rem; margin-bottom: 10px;">
                                <a href="article-detail.php?id=<?= $article['id'] ?>" style="text-decoration: none; color: #333;"><?= htmlspecialchars($article['title']) ?></a>
                            </h3>
                            <p style="color: #666; line-height: 1.6;">
                                <?= substr(strip_tags($article['content']), 0, 200) ?>...
                            </p>
                            <a href="article-detail.php?id=<?= $article['id'] ?>" style="color: var(--color-accent); text-decoration: none; font-weight: 500;">Xem thêm →</a>
                        </div>
                     <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>
