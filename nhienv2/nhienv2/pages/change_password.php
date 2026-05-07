<?php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    redirect('/pages/login.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    } elseif ($current_password !== $_COOKIE['user_password']) {
        $error = 'Mật khẩu hiện tại không chính xác!';
    } elseif ($new_password !== $confirm_password) {
        $error = 'Mật khẩu mới và xác nhận không khớp!';
    } elseif (strlen($new_password) < 6) {
        $error = 'Mật khẩu mới phải ít nhất 6 ký tự!';
    } else {
        // Cập nhật cookie
        setcookie('user_password', $new_password, time() + (86400 * 30), "/");
        $success = 'Đổi mật khẩu thành công!';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f1f1f1; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .auth-box { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); width: 100%; max-width: 450px; text-align: center; }
        .auth-logo { margin-bottom: 25px; display: inline-block; font-size: 32px; font-weight: bold; color: var(--dark); text-decoration: none; }
        .auth-box h2 { margin-top: 0; color: var(--text-main); margin-bottom: 30px; font-size: 24px; font-weight: 700; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: var(--text-main); font-size: 14px; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 15px; transition: border-color 0.3s; }
        .form-control:focus { outline: none; border-color: var(--brand); box-shadow: 0 0 0 3px rgba(255, 212, 0, 0.2); }
        .btn-auth { background: var(--brand); color: #000; border: none; padding: 14px; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 10px; transition: 0.3s; }
        .btn-auth:hover { background: #e5be00; transform: translateY(-1px); }
        .error-msg { color: var(--price-red); margin-bottom: 20px; font-size: 14px; background: #ffe6e6; padding: 10px; border-radius: 4px; }
        .success-msg { color: #28a745; margin-bottom: 20px; font-size: 14px; background: #e6ffed; padding: 10px; border-radius: 4px; }
        .auth-footer { margin-top: 25px; font-size: 14px; color: var(--muted); }
        .auth-footer a { color: #288ad6; text-decoration: none; font-weight: 600; }
        .auth-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-box">
        <a href="/" class="auth-logo">Thegioididong</a>
        <h2>Đổi Mật Khẩu</h2>
        
        <?php if($error): ?><div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?=$error?></div><?php endif; ?>
        <?php if($success): ?><div class="success-msg"><i class="fa-solid fa-circle-check"></i> <?=$success?></div><?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label>Mật khẩu hiện tại</label>
                <input type="password" name="current_password" class="form-control" placeholder="Nhập mật khẩu hiện tại" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu mới</label>
                <input type="password" name="new_password" class="form-control" placeholder="Mật khẩu mới ít nhất 6 ký tự" required>
            </div>
            <div class="form-group">
                <label>Xác nhận mật khẩu mới</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
            </div>
            <button type="submit" class="btn-auth">Đổi mật khẩu</button>
            <div class="auth-footer">
                <a href="/" style="color: var(--muted);">&larr; Quay lại trang chủ</a>
            </div>
        </form>
    </div>
</body>
</html>