<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../crud/db.php';
// Get some stats
$totalProducts = count($products);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: Arial, sans-serif; display: flex; height: 100vh; background: #f4f6f9; }
        .sidebar { width: 250px; background: #343a40; color: #fff; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; font-size: 20px; font-weight: bold; text-align: center; border-bottom: 1px solid #4f5962; }
        .sidebar a { padding: 15px 20px; color: #c2c7d0; text-decoration: none; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #4f5962; color: #fff; }
        .sidebar a i { margin-right: 10px; width: 20px; text-align: center; }
        .content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 60px; background: #fff; border-bottom: 1px solid #dee2e6; display: flex; align-items: center; padding: 0 20px; justify-content: flex-end; }
        .main { padding: 20px; flex: 1; overflow-y: auto; }
        .stat-box { background: #17a2b8; color: #fff; padding: 20px; border-radius: 5px; width: 250px; display: flex; align-items: center; justify-content: space-between; }
        .stat-box h3 { margin: 0; font-size: 30px; }
        .stat-box p { margin: 5px 0 0; }
        .stat-box i { font-size: 40px; opacity: 0.3; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">TGDD Admin</div>
        <a href="<?=BASE_URL?>/admin/index.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="<?=BASE_URL?>/admin/product_manage.php"><i class="fa-solid fa-box"></i> Quản lý sản phẩm</a>
        <a href="<?=BASE_URL?>/admin/order_manage.php"><i class="fa-solid fa-cart-arrow-down"></i> Quản lý đơn hàng</a>
        <a href="<?=BASE_URL?>/admin/user_manage.php"><i class="fa-solid fa-users"></i> Quản lý tài khoản</a>
        <a href="<?=BASE_URL?>/"><i class="fa-solid fa-globe"></i> Xem Website</a>
    </div>
    <div class="content">
        <div class="topbar" style="justify-content: space-between;">
            <span>Xin chào, Admin</span>
            <a href="<?=BASE_URL?>/pages/logout.php" style="color: #333; text-decoration: none;"><i class="fa-solid fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
        <div class="main">
            <h2>Dashboard</h2>
            <div style="display: flex; gap: 20px; margin-top: 20px;">
                <div class="stat-box">
                    <div>
                        <h3><?=$totalProducts?></h3>
                        <p>Tổng sản phẩm</p>
                    </div>
                    <i class="fa-solid fa-mobile-screen"></i>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
