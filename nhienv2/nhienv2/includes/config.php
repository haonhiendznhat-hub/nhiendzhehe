<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cấu hình cơ bản của hệ thống
define('SITE_NAME', 'Thế Giới Di Động Demo');
// Tùy chỉnh base URL nếu cần, ví dụ: '/nhienv2/nhienv2'
define('BASE_URL', '/nhienv2/nhienv2');

// Hàm tiện ích
function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit;
}
?>
