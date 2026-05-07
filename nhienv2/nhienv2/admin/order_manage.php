<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../crud/db.php';

$orders = loadOrders();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    foreach ($orders as &$o) {
        if ($o['id'] === $order_id) {
            $o['status'] = $new_status;
            break;
        }
    }
    saveOrders($orders);
    header("Location: " . BASE_URL . "/admin/order_manage.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: Arial, sans-serif; display: flex; height: 100vh; background: #f4f6f9; }
        .sidebar { width: 250px; background: #343a40; color: #fff; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; font-size: 20px; font-weight: bold; text-align: center; border-bottom: 1px solid #4f5962; }
        .sidebar a { padding: 15px 20px; color: #c2c7d0; text-decoration: none; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #4f5962; color: #fff; }
        .sidebar a i { margin-right: 10px; width: 20px; text-align: center; }
        .content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 60px; background: #fff; border-bottom: 1px solid #dee2e6; display: flex; align-items: center; padding: 0 20px; justify-content: space-between; }
        .main { padding: 20px; flex: 1; overflow-y: auto; }
        
        .card { background: #fff; border-radius: 5px; box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2); }
        .card-header { padding: 15px 20px; border-bottom: 1px solid rgba(0,0,0,.125); }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        th { background: #f8f9fa; }
        .status-Mới { color: #007bff; font-weight: bold; }
        .status-Đang { color: #ffc107; font-weight: bold; }
        .status-Hoàn { color: #28a745; font-weight: bold; }
        .status-Đã { color: #dc3545; font-weight: bold; }
        select { padding: 5px; border-radius: 3px; border: 1px solid #ccc; }
        .btn { padding: 5px 10px; border: none; background: #007bff; color: white; border-radius: 3px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">TGDD Admin</div>
        <a href="<?=BASE_URL?>/admin/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="<?=BASE_URL?>/admin/product_manage.php"><i class="fa-solid fa-box"></i> Quản lý sản phẩm</a>
        <a href="<?=BASE_URL?>/admin/order_manage.php" class="active"><i class="fa-solid fa-cart-arrow-down"></i> Quản lý đơn hàng</a>
        <a href="<?=BASE_URL?>/admin/chat.php"><i class="fa-solid fa-comments"></i> Chat với khách</a>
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
                    <h3 style="margin:0">Danh sách đơn hàng</h3>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Mã ĐH</th>
                                <th>Khách hàng</th>
                                <th>Số điện thoại</th>
                                <th>Tổng tiền</th>
                                <th>Ngày đặt</th>
                                <th>Trạng thái</th>
                                <th>Cập nhật</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($orders as $o): ?>
                            <tr>
                                <td>#<?=$o['id']?></td>
                                <td><?=htmlspecialchars($o['customer_name'])?></td>
                                <td><?=htmlspecialchars($o['phone'])?></td>
                                <td style="color:red; font-weight:bold;"><?=number_format($o['total_amount'],0,',','.')?>đ</td>
                                <td><?=$o['created_at']?></td>
                                <td>
                                    <?php 
                                        $sc = mb_substr($o['status'], 0, 4);
                                        echo "<span class='status-$sc'>{$o['status']}</span>";
                                    ?>
                                </td>
                                <td>
                                    <form method="POST" style="display:flex; gap:5px;">
                                        <input type="hidden" name="order_id" value="<?=$o['id']?>">
                                        <select name="status">
                                            <option value="Mới" <?=$o['status']=='Mới'?'selected':''?>>Mới</option>
                                            <option value="Đang giao" <?=$o['status']=='Đang giao'?'selected':''?>>Đang giao</option>
                                            <option value="Hoàn thành" <?=$o['status']=='Hoàn thành'?'selected':''?>>Hoàn thành</option>
                                            <option value="Đã hủy" <?=$o['status']=='Đã hủy'?'selected':''?>>Đã hủy</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn">Lưu</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($orders)): ?>
                            <tr>
                                <td colspan="7" style="text-align:center">Chưa có đơn hàng nào.</td>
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
