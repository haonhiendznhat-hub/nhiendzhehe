<?php
require_once __DIR__ . '/config.php';

// Kiểm tra xem admin đã đăng nhập chưa
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Chưa đăng nhập thì đẩy về trang login
    redirect('/pages/login.php');
}
?>
