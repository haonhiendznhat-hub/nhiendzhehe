<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../crud/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($fullname) || empty($phone) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ thông tin!';
    } else {
        $users = loadUsers();
        // Check if phone already exists
        $exists = false;
        foreach ($users as $u) {
            if ($u['phone'] === $phone) {
                $exists = true; break;
            }
        }
        
        if ($exists) {
            $error = 'Số điện thoại này đã được đăng ký!';
        } else {
            $users[] = [
                'fullname' => $fullname,
                'phone' => $phone,
                'password' => $password, // In a real app, hash this
                'role' => 'user'
            ];
            saveUsers($users);
            
            // Still set cookies for backward compatibility if needed, or just login
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_name'] = $fullname;
            $_SESSION['user_phone'] = $phone;
            setcookie('user_phone', $phone, time() + (86400 * 30), "/");
            setcookie('user_name', $fullname, time() + (86400 * 30), "/");
            setcookie('user_password', $password, time() + (86400 * 30), "/");
            
            $success = 'Đăng ký thành công! Đang chuyển hướng...';
            header("refresh:2;url=" . BASE_URL . "/pages/login.php");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký thành viên - Thế Giới Di Động</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand: #ffd400;
            --dark: #1e1e1e;
            --text-main: #333;
            --price-red: #d0021c;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            margin: 0; 
            min-height: 100vh; 
            display: flex; 
            background: #f8f9fa;
        }
        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        .login-image {
            flex: 1.2;
            background: url('/img/login_bg.png') no-repeat center center;
            background-size: cover;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-image::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.6) 100%);
        }
        .image-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: #fff;
            padding: 40px;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            max-width: 80%;
        }
        .image-content h1 {
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
        }
        .image-content p {
            font-size: 18px;
            opacity: 0.9;
        }
        .login-form-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px 80px;
            background: #fff;
        }
        .auth-logo { 
            margin-bottom: 40px; 
            display: inline-block; 
            font-size: 28px; 
            font-weight: 800; 
            color: var(--dark); 
            text-decoration: none; 
            letter-spacing: -1px;
        }
        .auth-logo span {
            color: var(--brand);
        }
        .login-form-container h2 { 
            margin-top: 0; 
            color: var(--text-main); 
            margin-bottom: 10px; 
            font-size: 28px; 
            font-weight: 700; 
        }
        .login-form-container p.subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 15px;
        }
        .form-group { margin-bottom: 25px; text-align: left; position: relative; }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: 600; 
            color: #444; 
            font-size: 14px; 
        }
        .form-control { 
            width: 100%; 
            padding: 14px 15px 14px 45px; 
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
            box-sizing: border-box; 
            font-size: 15px; 
            transition: all 0.3s; 
            background: #f9f9f9;
        }
        .form-group i {
            position: absolute;
            left: 15px;
            top: 38px;
            color: #888;
        }
        .form-control:focus { 
            outline: none; 
            border-color: var(--brand); 
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255, 212, 0, 0.15); 
        }
        .btn-auth { 
            background: var(--brand); 
            color: #000; 
            border: none; 
            padding: 16px; 
            width: 100%; 
            border-radius: 8px; 
            font-weight: 700; 
            cursor: pointer; 
            font-size: 16px; 
            margin-top: 10px; 
            transition: all 0.3s; 
            box-shadow: 0 4px 15px rgba(255, 212, 0, 0.3);
        }
        .btn-auth:hover { 
            background: #e5be00; 
            transform: translateY(-2px); 
            box-shadow: 0 6px 20px rgba(255, 212, 0, 0.4);
        }
        .error-msg { color: var(--price-red); margin-bottom: 20px; font-size: 14px; background: #ffe6e6; padding: 12px; border-radius: 6px; border-left: 4px solid var(--price-red); }
        .success-msg { color: #28a745; margin-bottom: 20px; font-size: 14px; background: #e6ffed; padding: 12px; border-radius: 6px; border-left: 4px solid #28a745; }
        .auth-footer { margin-top: 30px; font-size: 14px; color: #666; text-align: center; }
        .auth-footer a { color: #288ad6; text-decoration: none; font-weight: 600; }
        .auth-footer a:hover { text-decoration: underline; }
        
        @media (max-width: 900px) {
            .login-image { display: none; }
            .login-form-container { padding: 40px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-image">
            <div class="image-content">
                <h1>Thế Giới Di Động</h1>
                <p>Mở khóa hàng ngàn ưu đãi cực sốc. Nhanh tay đăng ký để trở thành khách hàng thân thiết!</p>
            </div>
        </div>
        <div class="login-form-container">
            <a href="<?=BASE_URL?>/" class="auth-logo">TG<span>DD</span></a>
            <h2>Tạo tài khoản mới</h2>
            <p class="subtitle">Đăng ký để trải nghiệm mua sắm tuyệt vời nhất.</p>
            
            <?php if($error): ?><div class="error-msg"><i class="fa-solid fa-circle-exclamation"></i> <?=$error?></div><?php endif; ?>
            <?php if($success): ?><div class="success-msg"><i class="fa-solid fa-circle-check"></i> <?=$success?></div><?php endif; ?>
    
            <form action="" method="post">
                <div class="form-group">
                    <label>Họ và tên</label>
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="fullname" class="form-control" placeholder="Nhập họ và tên của bạn" required value="<?php echo htmlspecialchars($_POST['fullname'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Mật khẩu</label>
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu ít nhất 6 ký tự" required>
                </div>
                <button type="submit" class="btn-auth">Đăng ký ngay</button>
                <div class="auth-footer">
                    Đã có tài khoản? <a href="<?=BASE_URL?>/pages/login.php">Đăng nhập</a><br><br>
                    <a href="<?=BASE_URL?>/" style="color: #666;"><i class="fa-solid fa-arrow-left"></i> Quay lại trang chủ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
