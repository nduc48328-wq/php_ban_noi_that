<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';

// Check admin login
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['admin_user'])) {
    header('Location: ' . BASE_URL . '/views/admin/login.php');
    exit;
}

$db = new Database();

// Handle Delete
if (isset($_POST['delete_id'])) {
    $db->execute("DELETE FROM contacts WHERE id = ?", [$_POST['delete_id']]);
    header('Location: contacts.php');
    exit;
}

// Handle Mark as Read (optional, simple toggle)
if (isset($_POST['mark_read_id'])) {
    $db->execute("UPDATE contacts SET status = 'read' WHERE id = ?", [$_POST['mark_read_id']]);
    header('Location: contacts.php');
    exit;
}

// Fetch all contacts
$contacts = $db->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Liên hệ - Admin</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            padding: 24px;
            overflow: hidden;
        }
        .table-responsive {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }
        th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 16px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }
        td {
            padding: 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
            color: #334155;
        }
        tr:last-child td {
            border-bottom: none;
        }
        tr:hover td {
            background: #f8fafc;
        }
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }
        .status-new { background: #fee2e2; color: #ef4444; }
        .status-read { background: #f1f5f9; color: #64748b; }
        
        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            margin-right: 4px;
        }
        .btn-read { background: #e0e7ff; color: #4f46e5; }
        .btn-read:hover { background: #c7d2fe; }
        
        .btn-delete { background: #fee2e2; color: #ef4444; }
        .btn-delete:hover { background: #fecaca; }
        
        .message-content {
            max-width: 300px;
            white-space: pre-wrap;
            line-height: 1.5;
            color: #475569;
        }
        .contact-info div { margin-bottom: 4px; }
        .contact-email { font-weight: 500; color: #334155; }
        .contact-phone { font-size: 0.85rem; color: #64748b; }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="main-content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Tin nhắn liên hệ</h1>
                <p class="page-subtitle">Danh sách tin nhắn từ khách hàng</p>
            </div>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ngày gửi</th>
                            <th>Người gửi</th>
                            <th>Email / SĐT</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($contacts)): ?>
                            <tr>
                                <td colspan="7" style="text-align:center;padding:30px;color:#64748b;">Chưa có tin nhắn nào.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($contacts as $c): ?>
                                <tr>
                                    <td style="color:#64748b;">#<?= $c['id'] ?></td>
                                    <td style="white-space:nowrap;"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></td>
                                    <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                                    <td class="contact-info">
                                        <div class="contact-email"><?= htmlspecialchars($c['email']) ?></div>
                                        <div class="contact-phone"><?= htmlspecialchars($c['phone']) ?></div>
                                    </td>
                                    <td>
                                        <div class="message-content"><?= htmlspecialchars($c['message']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($c['status'] == 'new'): ?>
                                            <span class="status-badge status-new">Mới</span>
                                        <?php else: ?>
                                            <span class="status-badge status-read">Đã xem</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="white-space:nowrap;">
                                        <form method="post" style="display:inline;">
                                            <?php if ($c['status'] == 'new'): ?>
                                                <input type="hidden" name="mark_read_id" value="<?= $c['id'] ?>">
                                                <button type="submit" class="btn-action btn-read" title="Đánh dấu đã đọc">✓</button>
                                            <?php endif; ?>
                                        </form>
                                        <form method="post" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa tin nhắn này?');">
                                            <input type="hidden" name="delete_id" value="<?= $c['id'] ?>">
                                            <button type="submit" class="btn-action btn-delete" title="Xóa">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>
