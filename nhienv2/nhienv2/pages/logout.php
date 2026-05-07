<?php
require_once __DIR__ . '/../includes/config.php';

unset($_SESSION['admin_logged_in']);
unset($_SESSION['user_logged_in']);
unset($_SESSION['user_name']);

setcookie('user_phone', '', time() - 3600, '/');
setcookie('user_password', '', time() - 3600, '/');
setcookie('user_name', '', time() - 3600, '/');

redirect('/');
?>
