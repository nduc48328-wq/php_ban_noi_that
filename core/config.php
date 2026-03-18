<?php
/*
 * Quanan - core configuration
 * Chỉnh sửa các hằng số bên dưới theo môi trường XAMPP của bạn.
 */

// Database (mặc định tương thích file `database.sql` tạo database `webdogiadung`)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'webdogiadung_new');
define('DB_USER', 'root');
define('DB_PASS', '');

// Đường dẫn base - chỉnh theo tên thư mục trong htdocs của bạn (ví dụ: '/webdogiadung')
define('BASE_URL', '/webdogiadung');

// Thư mục upload ảnh (đường dẫn tuyệt đối) và URL tương ứng
define('UPLOAD_DIR', __DIR__ . '/../assets/images/');
define('UPLOAD_URL', BASE_URL . '/assets/images/');

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Development: hiển thị lỗi (tắt khi đưa vào production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Email SMTP Configuration (Dành cho gửi mail qua Gmail)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // 587 for TLS, 465 for SSL
define('SMTP_USER', 'nduc48328@gmail.com'); // <--- THAY ĐỔI EMAIL CỦA BẠN
define('SMTP_PASS', 'aczphszpiqmywhoo');    // <--- THAY ĐỔI MẬT KHẨU ỨNG DỤNG (APP PASSWORD)

// Không gọi session_start() ở đây; gọi trong core/functions.php khi cần.
?>