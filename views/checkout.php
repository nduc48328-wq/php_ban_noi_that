<?php
require_once __DIR__ . '/../core/config.php';
require_once __DIR__ . '/../core/database_new.php';
require_once __DIR__ . '/../models/Order.php';

if (session_status() === PHP_SESSION_NONE) session_start();
$db = new Database();
$orderModel = new Order($db);

// Priority: use checkout_items first, fall back to cart
$cart = $_SESSION['checkout_items'] ?? $_SESSION['cart'] ?? [];

// Safety check: if cart is empty, redirect back
if (empty($cart)){
  $_SESSION['flash_message'] = 'Giỏ hàng trống. Vui lòng thêm sản phẩm trước khi thanh toán.';
  header('Location: ' . BASE_URL . '/views/cart.php');
  exit;
}

$total = 0; 
$items = [];

// Validate cart items have required structure
foreach ($cart as $c){
  if (!isset($c['product']) || !isset($c['product']['id']) || !isset($c['quantity'])) {
    $_SESSION['flash_message'] = 'Lỗi giỏ hàng. Vui lòng thêm lại sản phẩm.';
    header('Location: ' . BASE_URL . '/views/cart.php');
    exit;
  }
  
  $price = $c['product']['sale_price'] ?: $c['product']['price'];
  $items[] = [
      'product_id'=>$c['product']['id'],
      'quantity'=>$c['quantity'],
      'price'=>$price, 
      'name'=>$c['product']['name'], 
      'image'=>$c['product']['image'] ?? ''
  ];
  $total += $price * $c['quantity'];
}

// Final safety: if no valid items, redirect
if (empty($items) || $total <= 0) {
  $_SESSION['flash_message'] = 'Đơn hàng không hợp lệ. Vui lòng kiểm tra lại giỏ hàng.';
  header('Location: ' . BASE_URL . '/views/cart.php');
  exit;
}

$message = '';
$error_flash = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
  $name = trim($_POST['name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $province = trim($_POST['province'] ?? '');
  $district = trim($_POST['district'] ?? '');
  $ward = trim($_POST['ward'] ?? '');
  $address_specific = trim($_POST['address_specific'] ?? '');
  $payment_method = $_POST['payment_method'] ?? 'cod';

  // Compose a single address string from parts
  $address_parts = [];
  if ($address_specific) $address_parts[] = $address_specific;
  if ($ward) $address_parts[] = $ward;
  if ($district) $address_parts[] = $district;
  if ($province) $address_parts[] = $province;
  $address = implode(', ', $address_parts);

  if ($name && $address){
    if ($payment_method === 'cod'){
      // Get user_id from session if logged in
      $user_id = null;
      if (!empty($_SESSION['user']['id'])) {
          $user_id = $_SESSION['user']['id'];
      }
      
      // Double check items exist before creating order
      if (empty($items)) {
          $message = "Lỗi: Không có sản phẩm trong đơn hàng. Vui lòng quay lại giỏ hàng.";
          $error_flash = true;
      } else {
          // Save order
          $orderId = $orderModel->create($name,$phone,$address,$total,$items, $email, $user_id);
          if ($email){
            $_SESSION['user'] = array_merge($_SESSION['user'] ?? [], ['name'=>$name,'email'=>$email,'phone'=>$phone]);
          }
          if ($orderId){
            // Send Email
            if ($email) {
                require_once __DIR__ . '/../core/email_service.php';
                $sent = sendOrderConfirmationEmail($orderId, $name, $email, $items, $total, 'Thanh toán khi nhận hàng (COD)');
                $_SESSION['email_result'] = ['success' => $sent, 'email' => $email];
            }

            // Clear checkout items and cart
            unset($_SESSION['checkout_items']);
            $_SESSION['cart'] = [];
            header('Location: ' . BASE_URL . '/order-success.php?id=' . $orderId); 
            exit;
          } else {
              // Display detailed error message if available
              $error_detail = isset($_SESSION['order_error']) ? ' - ' . $_SESSION['order_error'] : '';
              $message = "Lỗi lưu đơn hàng" . $error_detail;
              $error_flash = true;
              unset($_SESSION['order_error']);
          }
      }
    } else {
      // Online payment: save pending order in session and redirect to payment gateway mock
      $user_id = null;
      if (!empty($_SESSION['user']['id'])) {
          $user_id = $_SESSION['user']['id'];
      }
      
      if (empty($items)) {
          $message = "Lỗi: Không có sản phẩm trong đơn hàng. Vui lòng quay lại giỏ hàng.";
          $error_flash = true;
      } else {
          $_SESSION['pending_order'] = ['user_id'=>$user_id,'customer_name'=>$name,'phone'=>$phone,'email'=>$email,'address'=>$address,'total_price'=>$total,'items'=>$items,'payment_method'=>$payment_method];
          if ($email){
            $_SESSION['user'] = array_merge($_SESSION['user'] ?? [], ['name'=>$name,'email'=>$email,'phone'=>$phone]);
          }
          header('Location: ' . BASE_URL . '/payment-mock.php'); 
          exit;
      }
    }
  } else {
    $message = "Vui lòng điền họ tên và địa chỉ";
    $error_flash = true;
  }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Thanh toán</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <style>
    :root {
      --color-accent: #d8505f;
      --color-text: #333;
    }
    
    main {
      padding-top: 80px;
      min-height: 100vh;
      background: #f9f9f9;
    }
    
    .checkout-wrapper {
      display: grid;
      grid-template-columns: 1fr 380px;
      gap: 24px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 24px;
    }
    
    @media (max-width: 768px) {
      .checkout-wrapper {
        grid-template-columns: 1fr;
        padding: 16px;
      }
    }
    
    .page-title {
      font-size: 1.75rem;
      font-weight: 800;
      margin-bottom: 24px;
      color: #333;
    }
    
    .section-title {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 16px;
      color: #333;
    }
    
    .form-card, .summary-card {
      background: #fff;
      border-radius: 12px;
      padding: 24px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
      margin-bottom: 20px;
    }
    
    .form-group {
      margin-bottom: 16px;
    }
    
    .form-group label {
      display: block;
      font-weight: 600;
      font-size: 0.95rem;
      margin-bottom: 8px;
      color: #333;
    }
    
    .required {
      color: var(--color-accent);
    }
    
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 6px;
      font-size: 0.95rem;
      font-family: inherit;
    }
    
    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: var(--color-accent);
      box-shadow: 0 0 0 3px rgba(216, 80, 95, 0.1);
    }
    
    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    
    .radio-group {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    
    .radio-group label {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 0;
      font-weight: 500;
      cursor: pointer;
    }
    
    .radio-group input[type="radio"] {
      width: auto;
      margin: 0;
    }
    
    .checkbox-group label {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-weight: 500;
    }
    
    .checkbox-group input[type="checkbox"] {
      width: auto;
      margin-top: 4px;
    }
    
    .summary-card {
      height: fit-content;
      position: sticky;
      top: 100px;
    }
    
    .summary-title {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 16px;
      color: #333;
    }
    
    .product-count {
      display: inline-block;
      background: var(--color-accent);
      color: #fff;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      line-height: 24px;
      text-align: center;
      font-size: 0.85rem;
      font-weight: 700;
      margin-left: 8px;
    }
    
    .items-list {
      list-style: none;
      padding: 0;
      margin: 0 0 16px 0;
      max-height: 400px;
      overflow-y: auto;
    }
    
    .items-list li {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .item-img {
      width: 60px;
      height: 60px;
      flex-shrink: 0;
      border-radius: 6px;
      overflow: hidden;
      background: #f5f5f5;
    }
    
    .item-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    .item-info {
      flex: 1;
      min-width: 0;
    }
    
    .item-name {
      font-weight: 600;
      font-size: 0.9rem;
      color: #333;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      margin-bottom: 4px;
    }
    
    .item-qty {
      font-size: 0.85rem;
      color: #666;
    }
    
    .item-price {
      font-weight: 700;
      color: var(--color-accent);
      font-size: 0.95rem;
      white-space: nowrap;
    }
    
    .divider {
      border: none;
      height: 1px;
      background: #f0f0f0;
      margin: 16px 0;
    }
    
    .summary-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 8px;
      font-size: 0.95rem;
    }
    
    .summary-row span:last-child {
      font-weight: 600;
      color: #333;
    }
    
    .summary-total {
      display: flex;
      justify-content: space-between;
      margin-top: 12px;
      padding-top: 12px;
      border-top: 2px solid #f0f0f0;
      font-size: 1.05rem;
      font-weight: 800;
    }
    
    .summary-total span:last-child {
      color: var(--color-accent);
    }
    
    .btn-checkout {
      width: 100%;
      padding: 12px 16px;
      background: #000;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-weight: 700;
      font-size: 0.95rem;
      cursor: pointer;
      margin-top: 16px;
      transition: background 0.2s;
    }
    
    .btn-checkout:hover {
      background: #333;
    }
    
    .btn-continue {
      display: block;
      width: 100%;
      padding: 12px 16px;
      background: #f5f5f5;
      color: #333;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      margin-top: 8px;
      text-align: center;
      text-decoration: none;
      transition: background 0.2s;
    }
    
    .btn-continue:hover {
      background: #eee;
    }
    
    .error-msg {
      background: #fee;
      color: #c33;
      border: 1px solid #fcc;
      border-radius: 6px;
      padding: 12px 16px;
      margin-bottom: 20px;
      font-size: 0.95rem;
    }
    
    .success-msg {
      background: #efe;
      color: #363;
      border: 1px solid #cfc;
      border-radius: 6px;
      padding: 12px 16px;
      margin-bottom: 20px;
      font-size: 0.95rem;
    }
  </style>
</head>
<body>
  <?php include __DIR__ . '/layouts/header.php'; ?>
  
  <main>
    <div class="checkout-wrapper">
      <div>
        <h1 class="page-title">Thanh toán</h1>
        
        <!-- Messages -->
        <?php if (!empty($_SESSION['flash_message'])): ?>
          <div class="success-msg">
            <?= htmlspecialchars($_SESSION['flash_message']) ?>
          </div>
          <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>
        
        <?php if ($message): ?>
          <div class="<?= $error_flash ? 'error-msg' : 'success-msg' ?>">
            <?= htmlspecialchars($message) ?>
          </div>
        <?php endif; ?>
        
        <!-- Form -->
        <form method="post" id="checkout-form">
          <!-- Contact Info -->
          <div class="form-card">
            <h3 class="section-title">Thông tin người nhận</h3>
            
            <div class="form-group">
              <label>Họ và tên <span class="required">*</span></label>
              <input type="text" name="name" required placeholder="Nguyễn Văn A" value="<?= htmlspecialchars($_POST['name'] ?? $_SESSION['user']['name'] ?? '') ?>">
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label>Số điện thoại <span class="required">*</span></label>
                <input type="tel" name="phone" required placeholder="0901234567" value="<?= htmlspecialchars($_POST['phone'] ?? $_SESSION['user']['phone'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? $_SESSION['user']['email'] ?? '') ?>">
              </div>
            </div>
          </div>
          
          <!-- Address -->
          <div class="form-card">
            <h3 class="section-title">Địa chỉ giao hàng</h3>
            
            <div class="form-row">
              <div class="form-group">
                <label>Tỉnh / Thành phố <span class="required">*</span></label>
                <input type="text" name="province" required placeholder="TP. Hồ Chí Minh" value="<?= htmlspecialchars($_POST['province'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Quận / Huyện <span class="required">*</span></label>
                <input type="text" name="district" required placeholder="Quận Cam" value="<?= htmlspecialchars($_POST['district'] ?? '') ?>">
              </div>
            </div>
            
            <div class="form-row">
              <div class="form-group">
                <label>Phường / Xã</label>
                <input type="text" name="ward" placeholder="Phường An L" value="<?= htmlspecialchars($_POST['ward'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Địa chỉ cụ thể <span class="required">*</span></label>
                <input type="text" name="address_specific" required placeholder="Số nhà, tên đường" value="<?= htmlspecialchars($_POST['address_specific'] ?? '') ?>">
              </div>
            </div>
          </div>
          
       
      <!-- Phương thức thanh toán -->
          <div class="form-card">
        <h3 class="section-title">Phương thức thanh toán</h3>
        <div class="radio-group">
          <label>
            <input type="radio" name="payment_method" value="cod" <?= (isset($payment_method) && $payment_method === 'cod') || !isset($payment_method) ? 'checked' : '' ?>>
            <span>Thanh toán khi nhận hàng (COD)</span>
          </label>
          <label>
            <input type="radio" name="payment_method" value="bank">
            <span>Chuyển khoản ngân hàng</span>
          </label>
        </div>
        <!-- Thông tin chuyển khoản hiện khi chọn -->
        <div id="bank-info" style="display:none; margin-top:12px; background:#f9f9f9; padding:12px; border-radius:8px; border:1px solid #ddd;">
          <p><strong>Ngân hàng:</strong> ACB</p>
          <p><strong>Chủ tài khoản:</strong> NGO THANH PHUC HAU</p>
          <p><strong>Số tài khoản:</strong> 37051817</p>
          <p><strong>Quét mã QR:</strong></p>
          <img src="<?= BASE_URL ?>/assets/images/acb-qr.png" alt="Mã QR chuyển khoản" style="width:150px;height:150px;">
        </div>
      </div>
          <!-- Terms -->
          <div class="form-card">
            <div class="checkbox-group">
              <label>
                <input type="checkbox" name="terms" required>
                <span>Tôi đã đọc và đồng ý với điều kiện bảo mật, điều khoản dịch vụ mua hàng online</span>
              </label>
            </div>
          </div>
        </form>
      </div>
      
      <!-- Summary -->
      <div class="summary-card">
        <h3 class="summary-title">Sản phẩm <span class="product-count"><?= count($cart) ?></span></h3>
        
        <ul class="items-list">
          <?php foreach ($cart as $c):
            $p = $c['product'];
            $price = $p['sale_price'] ?: $p['price'];
            $line_total = $price * $c['quantity'];
          ?>
            <li>
              <div class="item-img">
                <img src="<?= productImageUrl($p['image'] ?? '', $p['slug'] ?? $p['name']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
              </div>
              <div class="item-info">
                <div class="item-name"><?= htmlspecialchars($p['name']) ?></div>
                <div class="item-qty">x<?= intval($c['quantity']) ?></div>
              </div>
              <div class="item-price"><?= number_format($line_total, 0, ',', '.') ?> ₫</div>
            </li>
          <?php endforeach; ?>
        </ul>
        
        <hr class="divider">
        
        <div class="summary-row">
          <span>Tạm tính</span>
          <span><?= number_format($total, 0, ',', '.') ?> ₫</span>
        </div>
        
        <div class="summary-row">
          <span>Phí vận chuyển</span>
          <span>Miễn phí</span>
        </div>
        
        <div class="summary-row">
          <span>Giảm giá</span>
          <span>0 ₫</span>
        </div>
        
        <div class="summary-total">
          <span>TỔNG CỘNG</span>
          <span><?= number_format($total, 0, ',', '.') ?> ₫</span>
        </div>
        
        <button type="submit" form="checkout-form" class="btn-checkout">ĐẶT MUA</button>
        <a href="<?= BASE_URL ?>/" class="btn-continue">← Tiếp tục mua sắm</a>
      </div>
    </div>
  </main>
  <script>
    (function(){
      function updateBankInfo(){
        var val = document.querySelector('input[name="payment_method"]:checked');
        var bankInfo = document.getElementById('bank-info');
        if (!bankInfo) return;
        if (val && val.value === 'bank') bankInfo.style.display = 'block';
        else bankInfo.style.display = 'none';
      }
      document.addEventListener('DOMContentLoaded', function(){
        var radios = document.querySelectorAll('input[name="payment_method"]');
        radios.forEach(function(r){ r.addEventListener('change', updateBankInfo); });
        updateBankInfo();
      });
    })();
  </script>
</body>
</html>
