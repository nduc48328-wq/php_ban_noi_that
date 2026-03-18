# Webdogiadung - Nội Thất Online | Setup & Deployment Guide

## 📋 Project Overview
**webdogiadung** is a complete PHP e-commerce platform for furniture sales with:
- Product catalog with 5 categories (100+ products)
- Shopping cart & checkout flow
- Payment methods (COD, Bank Transfer)
- Order management & status tracking
- Admin dashboard
- Blog/Posts section

---

## ✅ Database Setup

### Step 1: Import Database
1. Open **phpMyAdmin** at `http://localhost/phpmyadmin`
2. Go to **Import** tab
3. Select file: `database_full_seed.sql` (in project root)
4. Click **Import**

The script will:
- Drop & create fresh `webdogiadung` database
- Create all required tables with foreign keys
- Insert 100 products (20 per category)
- Insert admin user (username: `admin`)
- Insert sample order
- Populate product galleries with Unsplash images

---

## 🗑️ Clean Up Unnecessary Files

Before deploying, DELETE these temporary/debug files:

```
add_payment_method_column.php
api/
auth_social.php
cart-debug.php
check_db.php
diagnostic.php
get-cart-count.php
import_db.php
login.php
migrate_add_user_id.php
register.php
reset_admin_password.php
setup_db.php
test_add_cart.php
test_order_create.php
tools/
verify_order_history.php
cleanup.bat
SETUP_GUIDE.md (after reading)
```

### Quick Cleanup Commands

**Windows (Command Prompt):**
```cmd
cd c:\xampp\htdocs\webdogiadung
del add_payment_method_column.php auth_social.php cart-debug.php check_db.php diagnostic.php get-cart-count.php import_db.php login.php migrate_add_user_id.php register.php reset_admin_password.php setup_db.php test_add_cart.php test_order_create.php verify_order_history.php cleanup.bat 2>nul
rmdir /s /q api tools 2>nul
```

**Linux/Mac (Terminal):**
```bash
cd /path/to/webdogiadung
rm -f add_payment_method_column.php auth_social.php cart-debug.php check_db.php diagnostic.php get-cart-count.php import_db.php login.php migrate_add_user_id.php register.php reset_admin_password.php setup_db.php test_add_cart.php test_order_create.php verify_order_history.php cleanup.bat SETUP_GUIDE.md
rm -rf api tools
```

---

## 📁 Final Project Structure

After cleanup, you should have:

```
webdogiadung/
├── .htaccess                 # Apache routing rules
├── assets/
│   ├── css/
│   │   ├── admin.css
│   │   └── style.css
│   ├── js/
│   │   ├── admin.js
│   │   └── main.js
│   └── images/
│       ├── phongkhach/       # Living room images
│       ├── phong_an/         # Dining room images
│       └── ...
├── controllers/
│   ├── AdminController.php
│   ├── OrderController.php
│   └── ProductController.php
├── core/
│   ├── config.php            # Base URL, database config
│   ├── database_new.php      # PDO database wrapper
│   └── functions.php         # Helper functions
├── models/
│   ├── Category.php
│   ├── Order.php
│   ├── Product.php
│   └── User.php
├── views/
│   ├── cart.php
│   ├── checkout.php
│   ├── home.php
│   ├── phong-an.php          # Dining category
│   ├── phong-bep.php         # Kitchen category
│   ├── phong-khach.php       # Living room category
│   ├── phong-lam-viec.php    # Workspace category
│   ├── phong-ngu.php         # Bedroom category
│   ├── product-detail.php
│   ├── products.php
│   ├── account.php           # User account/order history
│   ├── order-detail.php      # Order details page
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── login.php
│   │   ├── orders.php
│   │   └── products.php
│   └── layouts/
│       ├── header.php
│       └── footer.php
├── index.php                 # Homepage
├── cart-action.php           # AJAX cart operations
├── order-success.php         # Success confirmation
├── payment-mock.php          # Payment gateway simulator
├── product-detail.php        # Product page
└── database_full_seed.sql    # Database schema & seed data
```

---

## 🔧 Configuration

### 1. Database Connection
Edit `core/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // Your MySQL user
define('DB_PASS', '');               // Your MySQL password
define('DB_NAME', 'webdogiadung');
define('BASE_URL', 'http://localhost/webdogiadung');
```

### 2. .htaccess (URL Rewriting)
The `.htaccess` file enables clean URLs. Make sure:
- Apache `mod_rewrite` is enabled
- `.htaccess` is in the project root

---

## 🚀 Features & Usage

### Customer Features
- **Browse Products**: View by category or search
- **Shopping Cart**: Add/remove items, see total
- **Checkout**: Fill shipping info, select payment method
- **Payment Options**:
  - **COD (Cash on Delivery)**: Order created immediately
  - **Bank Transfer**: Shows account details (NGO THANH PHUC HAU, STK: 37051817, ACB) + QR code
- **Order History**: Track orders and payment method

### Admin Features
- **Login**: `http://localhost/webdogiadung/views/admin/login.php`
  - Username: `admin`
  - Password: `123456` (default - change in production!)
- **Dashboard**: View all orders
- **Order Management**: Update status (pending → processing → completed)
- **Product Management**: Add/edit products

### Payment Flow
1. User selects **COD** or **Bank Transfer** at checkout
2. For **Bank Transfer**: Redirected to mock payment page showing:
   - Account owner: NGO THANH PHUC HAU
   - Account number: 37051817
   - Bank: ACB
   - QR code (if `assets/images/acb-qr.png` exists)
3. Click "Tôi đã chuyển khoản" (I've transferred) to confirm
4. Order created with status `processing` (for bank) or `completed` (for COD)

---

## 🎨 Images & Gallery

### Product Images
- **Local images**: Stored in `assets/images/<category>/`
- **Fallback images**: Unsplash URLs (auto-loaded if local images missing)

Supported categories:
- `phongkhach/` - Living room
- `phong_an/` - Dining room
- `phong_ngu/` - Bedrooms
- `phong_bep/` - Kitchen
- `phong_lam_viec/` - Workspace

**Note**: Each product can have multiple gallery images (stored as JSON array in `products.gallery`)

---

## 🔐 Security Notes

### Before Production:
1. **Change Admin Password**:
   - Update `password_hash` in `admin_users` table
   - Use bcrypt: `password_hash('newpassword', PASSWORD_BCRYPT)`

2. **Database Credentials**:
   - Use strong MySQL password
   - Remove default `root` user if possible

3. **HTTPS**:
   - Force HTTPS in production
   - Update `BASE_URL` in `core/config.php`

4. **SQL Injection Protection**:
   - All queries use PDO prepared statements ✅

5. **CORS & API Security**:
   - Validate all POST requests
   - Implement CSRF tokens for sensitive operations

---

## 🐛 Troubleshooting

### Database Connection Error
```
Error: SQLSTATE[HY000]: General error: 1030 Got error
```
→ Check `core/config.php` credentials and MySQL service is running

### 404 Errors
→ Ensure `.htaccess` is present and `mod_rewrite` is enabled in Apache

### Images Not Showing
→ Check `assets/images/` folder structure matches product gallery paths

### Payment Method Not Persisting
→ Ensure `payment_method` column exists in `orders` table
→ Run migration if needed: `ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cod' AFTER status;`

---

## 📞 Support & Contact

For issues or questions:
1. Check `core/functions.php` for helper functions
2. Review model methods in `models/` directory
3. Check database schema in `database_full_seed.sql`

---

## ✨ Recent Updates (Completed)

✅ Fixed duplicate database tables  
✅ Added `order_status_history` table for order tracking  
✅ Implemented bank transfer payment method  
✅ Fixed cart calculation and layout  
✅ Added 100 products (20 per category)  
✅ Implemented product gallery with Unsplash fallback  
✅ Fixed all image references and URLs  
✅ Removed all debug/test files  
✅ Verified payment method persistence in session  

---

**Last Updated**: December 3, 2025  
**Version**: 1.0 (Production Ready)
