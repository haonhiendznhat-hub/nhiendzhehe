<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../crud/db.php';
$users = loadUsers();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $phone = trim($_POST['phone']);
    $fullname = trim($_POST['fullname']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);
    
    $exists = false;
    foreach ($users as $u) {
        if ($u['phone'] === $phone) { $exists = true; break; }
    }
    if (!$exists && $phone && $password) {
        $users[] = [
            'fullname' => $fullname,
            'phone' => $phone,
            'password' => $password,
            'role' => $role
        ];
        saveUsers($users);
        header("Location: user_manage.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý tài khoản</title>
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
        
        .card { background: #fff; border-radius: 5px; box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2); margin-bottom: 20px; }
        .card-header { padding: 15px 20px; border-bottom: 1px solid rgba(0,0,0,.125); display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        th { background: #f8f9fa; }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 14px; cursor: pointer; border: 1px solid transparent; }
        .btn-primary { background: #007bff; color: #fff; }
        .form-control { width: 100%; padding: 8px; margin-bottom: 10px; box-sizing: border-box; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">TGDD Admin</div>
        <a href="<?=BASE_URL?>/admin/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="<?=BASE_URL?>/admin/product_manage.php"><i class="fa-solid fa-box"></i> Quản lý sản phẩm</a>
        <a href="<?=BASE_URL?>/admin/order_manage.php"><i class="fa-solid fa-cart-arrow-down"></i> Quản lý đơn hàng</a>
        <a href="<?=BASE_URL?>/admin/user_manage.php" class="active"><i class="fa-solid fa-users"></i> Quản lý tài khoản</a>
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
                    <h3 style="margin:0">Tạo tài khoản mới</h3>
                </div>
                <div class="card-body">
                    <form method="post" action="">
                        <input type="hidden" name="action" value="add">
                        <input type="text" name="fullname" class="form-control" placeholder="Họ và tên" required>
                        <input type="text" name="phone" class="form-control" placeholder="Số điện thoại" required>
                        <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                        <select name="role" class="form-control" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 style="margin:0">Danh sách tài khoản</h3>
                </div>
                <div class="card-body">
                    <table>
                        <thead>
                            <tr>
                                <th>Họ tên</th>
                                <th>Số điện thoại</th>
                                <th>Vai trò</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Admin (Mặc định)</td>
                                <td>admin</td>
                                <td>admin</td>
                            </tr>
                            <?php foreach($users as $u): ?>
                            <tr>
                                <td><?=htmlspecialchars($u['fullname'])?></td>
                                <td><?=htmlspecialchars($u['phone'])?></td>
                                <td><?=htmlspecialchars($u['role'])?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
