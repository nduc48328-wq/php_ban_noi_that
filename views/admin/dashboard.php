<?php
require_once __DIR__ . '/../../core/config.php';
require_once __DIR__ . '/../../core/database_new.php';
require_once __DIR__ . '/../../models/Product.php';
require_once __DIR__ . '/../../models\Category.php';
require_once __DIR__ . '/../../models/Order.php';

session_start();
if (empty($_SESSION['admin_user'])){
    header('Location: ' . BASE_URL . '/views/admin/login.php'); exit;
}

$db = new Database();
$productModel = new Product($db);
$categoryModel = new Category($db);
$orderModel = new Order($db);

$products = $productModel->getAll(100);
$categories = $categoryModel->getAll();
$orders = $orderModel->all();

$revenue = 0; foreach ($orders as $o) $revenue += $o['total_price'] ?? 0;

// Include header which has HTML structure
include __DIR__ . '/header.php';
?>
  
  <!-- Page Title -->
  <div style="margin-bottom:32px;">
    <h1 style="font-size:2rem;font-weight:800;color:#1e293b;margin-bottom:8px;">Dashboard</h1>
    <p style="color:#64748b;font-size:1rem;">Chào mừng trở lại! Đây là tổng quan hệ thống của bạn.</p>
  </div>
  
  <!-- Stats Cards -->
  <div class="stats">
    <div class="card" style="border-left:4px solid #10b981;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <h3 style="color:#10b981;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;font-weight:700;">💰 Doanh thu</h3>
        <span style="background:linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);color:#065f46;padding:4px 10px;border-radius:12px;font-size:0.75rem;font-weight:700;">+12%</span>
      </div>
      <p style="font-size:2.5rem;font-weight:800;color:#10b981;margin:0;line-height:1;"><?= number_format($revenue,0,',','.') ?> ₫</p>
      <p style="font-size:0.85rem;color:#64748b;margin-top:12px;">Tổng doanh thu từ đơn hàng</p>
    </div>
    
    <div class="card" style="border-left:4px solid #3b82f6;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <h3 style="color:#3b82f6;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;font-weight:700;">📦 Sản phẩm</h3>
        <span style="background:linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);color:#1e40af;padding:4px 10px;border-radius:12px;font-size:0.75rem;font-weight:700;">Hoạt động</span>
      </div>
      <p style="font-size:2.5rem;font-weight:800;color:#3b82f6;margin:0;line-height:1;"><?= count($products) ?></p>
      <p style="font-size:0.85rem;color:#64748b;margin-top:12px;">Sản phẩm trong kho</p>
    </div>
    
    <div class="card" style="border-left:4px solid #f59e0b;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <h3 style="color:#f59e0b;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;font-weight:700;">📂 Danh mục</h3>
        <span style="background:linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);color:#92400e;padding:4px 10px;border-radius:12px;font-size:0.75rem;font-weight:700;">Đầy đủ</span>
      </div>
      <p style="font-size:2.5rem;font-weight:800;color:#f59e0b;margin:0;line-height:1;"><?= count($categories) ?></p>
      <p style="font-size:0.85rem;color:#64748b;margin-top:12px;">Danh mục sản phẩm</p>
    </div>
    
    <div class="card" style="border-left:4px solid #8b5cf6;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px;">
        <h3 style="color:#8b5cf6;font-size:0.85rem;text-transform:uppercase;letter-spacing:1px;font-weight:700;">🛒 Đơn hàng</h3>
        <span style="background:linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);color:#5b21b6;padding:4px 10px;border-radius:12px;font-size:0.75rem;font-weight:700;">Mới</span>
      </div>
      <p style="font-size:2.5rem;font-weight:800;color:#8b5cf6;margin:0;line-height:1;"><?= count($orders) ?></p>
      <p style="font-size:0.85rem;color:#64748b;margin-top:12px;">Tổng số đơn hàng</p>
    </div>
  </div>

  <!-- Charts & Best Sellers -->
  <div style="display: flex; flex-direction: column; gap: 24px; margin-top: 32px;">
    <!-- Sales Chart -->
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 1.1rem; color: #1e293b; font-weight: 700;">Biểu đồ doanh thu (7 ngày qua)</h3>
        <div style="max-width: 800px; margin: 0 auto;">
            <canvas id="salesChart" style="width:100%; height:250px;"></canvas>
        </div>
    </div>

    <!-- Best Sellers -->
    <div class="card">
        <h3 style="margin-bottom: 20px; font-size: 1.1rem; color: #1e293b; font-weight: 700;">Sản phẩm bán chạy</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px;">
            <?php 
            $bestSellers = $productModel->getBestSellers(6);
            if(empty($bestSellers)): ?>
                <p style="color: #64748b; font-size: 0.9rem;">Chưa có dữ liệu bán hàng.</p>
            <?php else: ?>
                <?php foreach($bestSellers as $p): ?>
                <div style="display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #f1f5f9; border-radius: 8px;">
                    <img src="<?= BASE_URL . '/uploads/' . $p['image'] ?>" 
                         style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; background: #f1f5f9;"
                         onerror="this.src='https://placehold.co/48x48?text=No+Image'">
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-weight: 600; font-size: 0.9rem; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($p['name']) ?>">
                            <?= htmlspecialchars($p['name']) ?>
                        </div>
                        <div style="font-size: 0.8rem; color: #64748b;"><?= $p['sold_count'] ?> đã bán</div>
                    </div>
                    <div style="font-weight: 700; color: #10b981; font-size: 0.9rem;">
                        <?= number_format($p['price'], 0, ',', '.') ?>₫
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
  </div>

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    <?php
    $salesData = $orderModel->getSalesData(7);
    $dates = [];
    $revenues = [];
    foreach($salesData as $d){
        $dates[] = date('d/m', strtotime($d['date']));
        $revenues[] = $d['revenue'];
    }
    ?>
    
    const ctx = document.getElementById('salesChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($dates) ?>,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: <?= json_encode($revenues) ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#10b981',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { 
                        borderDash: [2, 4],
                        color: '#f1f5f9'
                    },
                    ticks: {
                        callback: function(value) {
                            if(value >= 1000000) return (value/1000000) + 'M';
                            if(value >= 1000) return (value/1000) + 'k';
                            return value;
                        },
                        font: { size: 11 }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 11 } }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
        }
    });
  </script>

<?php include __DIR__ . '/footer.php'; ?>

