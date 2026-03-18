<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Vui lòng điền đầy đủ thông tin bắt buộc.';
    } else {
        try {
            $db = new Database();
            $sql = "INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)";
            $db->execute($sql, [$name, $email, $phone, $message]);
            
            $success = 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.';
            
            // Clear form
            $name = $email = $phone = $message = '';
        } catch (Exception $e) {
            $error = 'Có lỗi xảy ra: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên Hệ - Web Đồ Gia Dụng</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <style>
        .contact-header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?= BASE_URL ?>/assets/images/blog1.jpg');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
            margin-bottom: 60px;
        }
        .contact-header h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-bottom: 80px;
        }
        .contact-info-box {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }
        .info-item {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-icon {
            width: 50px;
            height: 50px;
            background: #eff6ff;
            color: #4f46e5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .info-content h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .info-content p {
            color: #64748b;
            line-height: 1.6;
        }
        .contact-form-box {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #334155;
        }
        .form-input, .form-textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        .form-input:focus, .form-textarea:focus {
            border-color: #6366f1;
            outline: none;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
        .map-section {
            margin-bottom: -10px; /* Remove gap with footer */
        }
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
        }
        .alert-success { background: #f0fdf4; color: #15803d; }
        .alert-error { background: #fef2f2; color: #ef4444; }
        
        @media (max-width: 768px) {
            .contact-container { grid-template-columns: 1fr; gap: 40px; }
            .contact-header { height: 200px; }
            .contact-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/layouts/header.php'; ?>

    <div class="contact-header">
        <div>
            <h1>Liên Hệ Với Chúng Tôi</h1>
            <p style="font-size:1.1rem;opacity:0.9;">Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn</p>
        </div>
    </div>

    <div class="contact-container">
        <!-- Contact Info -->
        <div class="contact-info-box">
            <h2 style="font-size:1.8rem;margin-bottom:30px;color:#1e293b;">Thông tin liên hệ</h2>
            
            <div class="info-item">
                <div class="info-icon">📍</div>
                <div class="info-content">
                    <h3>Địa chỉ showroom</h3>
                    <p>123 Đường Nguyễn Huệ, Phường Bến Nghé,<br>Quận 1, TP. Hồ Chí Minh</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">📞</div>
                <div class="info-content">
                    <h3>Hotline hỗ trợ</h3>
                    <p>0901 234 567 (Tư vấn bán hàng)<br>0909 888 999 (Bảo hành & Khiếu nại)</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">✉️</div>
                <div class="info-content">
                    <h3>Email</h3>
                    <p>info@furnitureluxury.vn<br>support@furnitureluxury.vn</p>
                </div>
            </div>
            
            <div class="info-item">
                <div class="info-icon">⏰</div>
                <div class="info-content">
                    <h3>Giờ làm việc</h3>
                    <p>Thứ 2 - Chủ Nhật: 8:00 - 21:00<br>Mở cửa cả ngày lễ và Tết</p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-box">
            <h2 style="font-size:1.8rem;margin-bottom:30px;color:#1e293b;">Gửi tin nhắn</h2>
            
            <?php if ($success): ?>
                <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <form method="post">
                <div class="form-group">
                    <label class="form-label">Họ và tên <span style="color:red">*</span></label>
                    <input type="text" name="name" class="form-input" placeholder="Nhập họ tên của bạn" required>
                </div>
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                    <div class="form-group">
                        <label class="form-label">Email <span style="color:red">*</span></label>
                        <input type="email" name="email" class="form-input" placeholder="name@example.com" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <input type="tel" name="phone" class="form-input" placeholder="0901234567">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Nội dung <span style="color:red">*</span></label>
                    <textarea name="message" class="form-textarea" rows="5" placeholder="Bạn cần tư vấn về sản phẩm nào?" required></textarea>
                </div>
                
                <button type="submit" class="btn-submit">Gửi tin nhắn ngay</button>
            </form>
        </div>
    </div>

    <!-- Google Map -->
    <div class="map-section">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.424167419717!2d106.70175551480076!3d10.774692592322627!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f44a93c9d75%3A0x9b54198d8d51a8c3!2zUGjhu5EgxJBpIGLhu5kgTmd1eeG7hW4gSHXhu4c!5e0!3m2!1svi!2s!4v1645432123456!5m2!1svi!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>

    <!-- Footer included in index, but here we need to include it manually or just end body if index includes footer. 
         Wait, index.php includes footer. But this is a standalone view. 
         We should probably include a footer layout if we had one. 
         For now, let's just close body since header is included. -->
         
</body>
</html>
