<?php
require_once 'core/config.php';
require_once 'core/database_new.php';
require_once 'core/functions.php';
require_once 'models/Article.php';

$db = new Database();
$articleModel = new Article($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$article = $articleModel->getById($id);

if (!$article) {
    header("HTTP/1.0 404 Not Found");
    echo "Bài viết không tồn tại";
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($article['title']) ?> - Furniture Luxury</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Layout Styles */
        .news-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
            margin-top: 40px;
            margin-bottom: 60px;
        }

        @media (max-width: 768px) {
            .news-layout {
                grid-template-columns: 1fr;
            }
            .sidebar {
                order: 2;
            }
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

        .article-container {
            max-width: 100%;
            margin: 0;
            padding: 0;
            background: #fff;
            /* border-radius: 16px; removed for clean layout integration */
            /* box-shadow: 0 4px 20px rgba(0,0,0,0.05); removed */
        }
        .article-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .article-title {
            font-size: 2.5rem;
            color: #1e293b;
            margin-bottom: 15px;
            line-height: 1.3;
        }
        .article-meta {
            color: #64748b;
            font-size: 0.95rem;
        }
        .article-image {
            width: 100%;
            height: auto;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .article-content {
            font-size: 1.15rem;
            line-height: 1.8;
            color: #334155;
        }
        .article-content h2 {
            font-size: 1.8rem;
            color: #1e293b;
            margin-top: 40px;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .article-content h3 {
            font-size: 1.5rem;
            color: #1e293b;
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .article-content p {
            margin-bottom: 24px;
            text-align: justify;
        }
        .article-content ul, .article-content ol {
            margin-bottom: 24px;
            padding-left: 20px;
        }
        .article-content li {
            margin-bottom: 10px;
        }
        .article-content blockquote {
            border-left: 4px solid var(--color-accent);
            padding-left: 20px;
            margin: 30px 0;
            font-style: italic;
            color: #555;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 0 8px 8px 0;
        }
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 30px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .article-content strong {
            color: #1e293b;
            font-weight: 700;
        }
        .back-link {
            display: inline-block;
            margin-top: 40px;
            color: var(--color-accent);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover {
            text-decoration: underline;
            color: var(--color-primary);
        }
    </style>
</head>
<body>
    <?php include 'views/layouts/header.php'; ?>
    
    <main class="container" style="padding-top: 40px;">
        <div class="news-layout" style="display: grid; grid-template-columns: 300px 1fr; gap: 40px; margin-bottom: 60px;">
            <!-- LEFT SIDEBAR -->
            <aside class="sidebar">
                <h3 class="sidebar-title" style="font-size: 1.1rem; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; letter-spacing: 1px;">BÀI VIẾT MỚI NHẤT</h3>
                
                <?php 
                // Fetch latest articles for sidebar
                $latestArticles = $articleModel->getAll(5, 0);
                if (!empty($latestArticles)): foreach ($latestArticles as $item): 
                ?>
                <div class="sidebar-post" style="margin-bottom: 20px; display: flex; gap: 15px; align-items: flex-start;">
                    <?php if (!empty($item['image'])): ?>
                    <a href="article-detail.php?id=<?= $item['id'] ?>">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;">
                    </a>
                    <?php endif; ?>
                    <div class="sidebar-post-content" style="flex: 1;">
                        <h4 class="sidebar-post-title" style="font-size: 0.95rem; font-weight: 600; line-height: 1.4; margin-bottom: 5px;">
                            <a href="article-detail.php?id=<?= $item['id'] ?>" style="text-decoration: none; color: #333;"><?= htmlspecialchars($item['title']) ?></a>
                        </h4>
                        <div class="sidebar-post-meta" style="font-size: 0.8rem; color: #777;">
                            Freelancer - Kiểu<br>
                            <?= date('d.m.Y', strtotime($item['created_at'])) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </aside>

            <!-- RIGHT CONTENT -->
            <div class="article-container" style="max-width: 100%; margin: 0; padding: 0; box-shadow: none;">
                <div class="article-header">
                    <h1 class="article-title"><?= htmlspecialchars($article['title']) ?></h1>
                    <div class="article-meta">
                        <span>📅 <?= date('d/m/Y', strtotime($article['created_at'])) ?></span>
                    </div>
                </div>
                
                <?php if (!empty($article['image'])): ?>
                <img src="<?= htmlspecialchars($article['image']) ?>" alt="<?= htmlspecialchars($article['title']) ?>" class="article-image">
                <?php endif; ?>
                
                <div class="article-content">
                    <?= $article['content'] ?>
                </div>
                
                <a href="news.php" class="back-link">← Quay lại tin tức</a>
            </div>
        </div>
    </main>

    <?php include 'views/layouts/footer.php'; ?>
</body>
</html>
