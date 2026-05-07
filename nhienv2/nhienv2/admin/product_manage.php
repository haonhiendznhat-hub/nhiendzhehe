<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../crud/db.php';
// $products is already defined in db.php
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="referrer" content="no-referrer">
    <title>Quản lý sản phẩm</title>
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
        
        .card { background: #fff; border-radius: 5px; box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2); }
        .card-header { padding: 15px 20px; border-bottom: 1px solid rgba(0,0,0,.125); display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        th { background: #f8f9fa; }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px; cursor: pointer; border: 1px solid transparent; }
        .btn-primary { background: #007bff; color: #fff; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-danger { background: #dc3545; color: #fff; }
        img.thumb { width: 50px; height: 50px; object-fit: contain; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">TGDD Admin</div>
        <a href="<?=BASE_URL?>/admin/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="<?=BASE_URL?>/admin/product_manage.php" class="active"><i class="fa-solid fa-box"></i> Quản lý sản phẩm</a>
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
            <div class="card">
                <div class="card-header">
                    <h3 style="margin:0">Danh sách sản phẩm</h3>
                    <a href="<?=BASE_URL?>/crud/add.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm mới</a>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ảnh</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Giá bán</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($products as $p): ?>
                            <tr>
                                <td><?=$p['id']?></td>
                                <td><img src="<?=getProductImage($p)?>" class="thumb" onerror="this.onerror=null; this.src='<?=BASE_URL?>/img/no-image.svg'"></td>
                                <td><?=$p['name']?></td>
                                <td><?=$p['category']?></td>
                                <td><?=number_format($p['price'],0,',','.')?>đ</td>
                                <td>
                                    <a href="<?=BASE_URL?>/crud/edit.php?id=<?=$p['id']?>" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                                    <a href="<?=BASE_URL?>/crud/delete.php?id=<?=$p['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?')"><i class="fa-solid fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($products)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center">Chưa có sản phẩm nào.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
