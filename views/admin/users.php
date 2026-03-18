<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/User.php';

session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}

$db = new Database();
$userModel = new User($db);

$users = $userModel->getAllUsers();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Quản lý khách hàng</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
  <style>
      .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 0.8rem; font-weight: 600; }
      .badge-verified { background: #dcfce7; color: #16a34a; }
      .badge-unverified { background: #fee2e2; color: #dc2626; }
  </style>
</head>
<body class="admin">
  <?php include __DIR__ . '/header.php'; ?>

  <main class="admin-main container" style="padding: 20px 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Danh sách khách hàng</h2>
        <!-- Future: Add user button -->
    </div>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Họ và tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Trạng thái</th>
                    <th>Ngày đăng ký</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="7" style="text-align:center;">Chưa có khách hàng nào.</td></tr>
                <?php else: foreach ($users as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td style="font-weight: 500;"><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($u['address'] ?? '-') ?></td>
                        <td>
                            <?php if ($u['email_verified']): ?>
                                <span class="badge badge-verified">Đã xác thực</span>
                            <?php else: ?>
                                <span class="badge badge-unverified">Chưa xác thực</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y H:i', strtotime($u['created_at'])) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

  </main>
</body>
</html>
