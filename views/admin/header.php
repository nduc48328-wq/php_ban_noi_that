<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../core/config.php';

// Get current page to highlight active nav item
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    /* ===== MODERN ADMIN LAYOUT ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body.admin {
        display: flex;
        min-height: 100vh;
        background: #f8fafc;
        font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    /* ===== SIDEBAR ===== */
    .admin-sidebar {
        width: 260px;
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        display: flex;
        flex-direction: column;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .admin-sidebar-header {
        padding: 24px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .admin-logo {
        color: white;
        text-decoration: none;
        font-weight: 800;
        font-size: 1.4rem;
        letter-spacing: -0.5px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
    }

    .admin-logo:hover {
        transform: translateX(4px);
    }

    .admin-logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    /* ===== NAVIGATION ===== */
    .admin-nav {
        flex: 1;
        padding: 20px 0;
        overflow-y: auto;
    }

    .admin-nav-section {
        margin-bottom: 24px;
    }

    .admin-nav-title {
        padding: 0 20px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.5);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-nav a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 20px;
        color: rgba(255, 255, 255, 0.75);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        position: relative;
    }

    .admin-nav a::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 0;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        border-radius: 0 4px 4px 0;
        transition: height 0.3s ease;
    }

    .admin-nav a:hover {
        background: rgba(255, 255, 255, 0.05);
        color: white;
    }

    .admin-nav a:hover::before {
        height: 70%;
    }

    .admin-nav a.active {
        background: rgba(102, 126, 234, 0.15);
        color: white;
        box-shadow: inset 0 0 20px rgba(102, 126, 234, 0.1);
    }

    .admin-nav a.active::before {
        height: 70%;
    }

    .nav-icon {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }

    /* ===== USER INFO IN SIDEBAR ===== */
    .admin-sidebar-footer {
        padding: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .admin-user-card {
        background: rgba(255, 255, 255, 0.05);
        padding: 12px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        backdrop-filter: blur(10px);
    }

    .admin-user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        flex-shrink: 0;
    }

    .admin-user-details {
        flex: 1;
        min-width: 0;
    }

    .admin-user-name {
        font-size: 0.9rem;
        color: white;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .admin-user-role {
        font-size: 0.75rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .admin-logout-btn {
        width: 100%;
        background: rgba(239, 68, 68, 0.1);
        color: #fca5a5;
        padding: 10px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-align: center;
        display: block;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .admin-logout-btn:hover {
        background: rgba(239, 68, 68, 0.2);
        color: #fecaca;
        transform: translateY(-2px);
    }

    /* ===== MAIN CONTENT AREA ===== */
    .admin-main-wrapper {
        flex: 1;
        margin-left: 260px;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .admin-topbar {
        background: white;
        padding: 16px 32px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .admin-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: #64748b;
    }

    .admin-breadcrumb a {
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
    }

    .admin-breadcrumb a:hover {
        text-decoration: underline;
    }

    .admin-breadcrumb-separator {
        color: #cbd5e1;
    }

    .admin-topbar-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .admin-search {
        position: relative;
    }

    .admin-search input {
        padding: 8px 16px 8px 40px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        width: 280px;
        transition: all 0.3s ease;
    }

    .admin-search input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .admin-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    /* ===== CONTENT ===== */
    .admin-content {
        flex: 1;
        padding: 32px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
        .admin-sidebar {
            transform: translateX(-100%);
        }
        
        .admin-sidebar.open {
            transform: translateX(0);
        }
        
        .admin-main-wrapper {
            margin-left: 0;
        }
        
        .admin-search input {
            width: 200px;
        }
    }

    @media (max-width: 768px) {
        .admin-topbar {
            padding: 12px 16px;
        }
        
        .admin-content {
            padding: 20px 16px;
        }
        
        .admin-search {
            display: none;
        }
    }

    /* ===== MOBILE MENU TOGGLE ===== */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
        color: #1e293b;
    }

    @media (max-width: 1024px) {
        .mobile-menu-toggle {
            display: block;
        }
    }
    </style>
</head>
<body class="admin">

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
        <a href="<?= BASE_URL ?>/views/admin/dashboard.php" class="admin-logo">
            <span class="admin-logo-icon">⚡</span>
            <span>Admin Panel</span>
        </a>
    </div>
    
    <nav class="admin-nav">
        <div class="admin-nav-section">
            <div class="admin-nav-title">Tổng quan</div>
            <a href="<?= BASE_URL ?>/views/admin/dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
        </div>
        
        <div class="admin-nav-section">
            <div class="admin-nav-title">Quản lý</div>
            <a href="<?= BASE_URL ?>/views/admin/products.php" class="<?= $current_page === 'products.php' ? 'active' : '' ?>">
                <span class="nav-icon">📦</span>
                <span>Sản phẩm</span>
            </a>
            <a href="<?= BASE_URL ?>/views/admin/orders.php" class="<?= $current_page === 'orders.php' ? 'active' : '' ?>">
                <span class="nav-icon">🛒</span>
                <span>Đơn hàng</span>
            </a>
            <a href="<?= BASE_URL ?>/views/admin/users.php" class="<?= $current_page === 'users.php' ? 'active' : '' ?>">
                <span class="nav-icon">👥</span>
                <span>Khách hàng</span>
            </a>
            <a href="<?= BASE_URL ?>/views/admin/categories.php" class="<?= $current_page === 'categories.php' ? 'active' : '' ?>">
                <span class="nav-icon">📂</span>
                <span>Danh mục</span>
            </a>
            <a href="<?= BASE_URL ?>/views/admin/contacts.php" class="<?= $current_page === 'contacts.php' ? 'active' : '' ?>">
                <span class="nav-icon">✉️</span>
                <span>Tin nhắn</span>
            </a>
            <a href="<?= BASE_URL ?>/views/admin/articles.php" class="<?= $current_page === 'articles.php' || $current_page === 'article_form.php' ? 'active' : '' ?>">
                <span class="nav-icon">📝</span>
                <span>Bài viết</span>
            </a>
        </div>
        
        <div class="admin-nav-section">
            <div class="admin-nav-title">Hệ thống</div>
            <a href="<?= BASE_URL ?>/" target="_blank">
                <span class="nav-icon">🌐</span>
                <span>Xem website</span>
            </a>
        </div>
    </nav>
    
    <div class="admin-sidebar-footer">
        <?php if (!empty($_SESSION['admin_user'])): ?>
            <div class="admin-user-card">
                <div class="admin-user-avatar">
                    <?= strtoupper(substr($_SESSION['admin_user']['username'] ?? $_SESSION['admin_user']['name'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="admin-user-details">
                    <div class="admin-user-name">
                        <?= htmlspecialchars($_SESSION['admin_user']['username'] ?? $_SESSION['admin_user']['name'] ?? 'Admin') ?>
                    </div>
                    <div class="admin-user-role">Administrator</div>
                </div>
            </div>
            <a href="<?= BASE_URL ?>/views/admin/logout.php" class="admin-logout-btn">
                🚪 Đăng xuất
            </a>
        <?php endif; ?>
    </div>
</aside>

<!-- Main Content Wrapper -->
<div class="admin-main-wrapper">
    <!-- Top Bar -->
    <div class="admin-topbar">
        <div style="display: flex; align-items: center; gap: 16px;">
            <button class="mobile-menu-toggle" onclick="toggleSidebar()">☰</button>
            <div class="admin-breadcrumb">
                <a href="<?= BASE_URL ?>/views/admin/dashboard.php">Admin</a>
                <span class="admin-breadcrumb-separator">›</span>
                <span><?= ucfirst(str_replace('.php', '', $current_page)) ?></span>
            </div>
        </div>
    </div>
    
    <!-- Content Area -->
    <div class="admin-content">
        <!-- Page content will be inserted here -->

<script>
function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('open');
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.querySelector('.mobile-menu-toggle');
    
    if (window.innerWidth <= 1024 && 
        !sidebar.contains(e.target) && 
        !toggle.contains(e.target) && 
        sidebar.classList.contains('open')) {
        sidebar.classList.remove('open');
    }
});
</script>
