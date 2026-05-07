<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!defined('BASE_URL')) {
    $base_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    if (strpos($base_dir, '/pages') !== false) $base_dir = dirname($base_dir);
    if (strpos($base_dir, '/admin') !== false) $base_dir = dirname($base_dir);
    if (strpos($base_dir, '/crud') !== false) $base_dir = dirname($base_dir);
    if ($base_dir === '/') $base_dir = '';
    define('BASE_URL', $base_dir);
}

function productImageErrorFallback() {
    return "this.onerror=null; this.src='" . BASE_URL . "/img/no-image.svg'";
}

function getProductImage($product) {
    // Ưu tiên CDN URL nếu có, còn không thì dùng cục bộ
    if (!empty($product['cdn_url'])) {
        return htmlspecialchars($product['cdn_url']);
    }
    // Fallback đến image_url cục bộ
    if (strpos($product['image_url'], 'http') === 0) {
        return htmlspecialchars($product['image_url']);
    }
    return BASE_URL . htmlspecialchars($product['image_url']);
}

$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!doctype html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="referrer" content="no-referrer">
	<meta name="description" content="Thế Giới Di Động - Hệ thống bán lẻ điện thoại, laptop, tablet, phụ kiện chính hãng với giá tốt nhất. Giao hàng tận nơi, bảo hành chính hãng.">
	<meta name="keywords" content="điện thoại, laptop, tablet, phụ kiện, Thế Giới Di Động, TGDD">
	<meta name="author" content="Thế Giới Di Động">
	<link rel="icon" href="https://cdn.tgdd.vn/2024/05/favicon.ico" type="image/x-icon">
	<title>Thế Giới Di Động - Premium</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?=BASE_URL?>/css/style.css">
	<link rel="stylesheet" href="<?=BASE_URL?>/css/detail.css">
	<link rel="stylesheet" href="<?=BASE_URL?>/css/cart.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<header class="site-header">
	<div class="topbar">
		<div class="container">
			<div class="logo"><a href="<?=BASE_URL?>/"><img src="<?=BASE_URL?>/img/logo.png" alt="Thegioididong" style="height: 40px;"></a></div>
			
			<div class="top-actions">
				<a href="#" style="background: rgba(0,0,0,0.1); font-weight: normal; font-size: 12px; max-width: 120px; line-height: 1.2;">
					<i class="fa-solid fa-location-dot"></i> Xem giá, tồn kho tại:<br>Hồ Chí Minh
				</a>
			</div>

			<form class="search" action="<?=BASE_URL?>/pages/category.php" method="get">
				<input name="search" placeholder="Bạn tìm gì...">
				<button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
			</form>
			
			<div class="top-actions">
				<a href="#"><i class="fa-solid fa-file-invoice"></i> Tra cứu đơn</a>
				<a href="<?=BASE_URL?>/pages/cart.php"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng (<?=$cart_count?>)</a>
				<?php if(isset($_SESSION['user_logged_in']) || isset($_COOKIE['user_name'])): ?>
					<?php $display_name = $_SESSION['user_name'] ?? $_COOKIE['user_name']; ?>
					<div class="user-menu">
						<a href="#" class="user-link"><i class="fa-solid fa-user-check"></i> Xin chào, <?=htmlspecialchars($display_name)?> <i class="fa-solid fa-chevron-down"></i></a>
						<div class="user-dropdown">
							<a href="<?=BASE_URL?>/pages/profile.php">Hồ sơ cá nhân</a>
							<a href="<?=BASE_URL?>/pages/chat.php">Nhắn tin</a>
							<a href="<?=BASE_URL?>/pages/change_password.php">Đổi mật khẩu</a>
							<a href="<?=BASE_URL?>/pages/logout.php">Đăng xuất</a>
						</div>
					</div>
				<?php else: ?>
					<a href="<?=BASE_URL?>/pages/login.php"><i class="fa-solid fa-user"></i> Tài khoản</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<nav class="nav-main">
		<div class="container">
			<a href="<?=BASE_URL?>/pages/category.php?cat=phone"><i class="fa-solid fa-mobile-screen"></i> Điện thoại</a>
			<a href="<?=BASE_URL?>/pages/category.php?cat=laptop"><i class="fa-solid fa-laptop"></i> Laptop</a>
			<a href="<?=BASE_URL?>/pages/category.php?cat=tablet"><i class="fa-solid fa-tablet-screen-button"></i> Tablet</a>
			<a href="<?=BASE_URL?>/pages/category.php?cat=accessory"><i class="fa-solid fa-headphones"></i> Phụ kiện</a>
			<a href="<?=BASE_URL?>/pages/category.php?cat=watch"><i class="fa-solid fa-clock"></i> Đồng hồ thông minh</a>
			<a href="<?=BASE_URL?>/pages/category.php?cat=pc"><i class="fa-solid fa-desktop"></i> PC, Máy in</a>
			<a href="<?=BASE_URL?>/pages/category.php?cat=old"><i class="fa-solid fa-rotate"></i> Máy cũ giá rẻ</a>
			<a href="<?=BASE_URL?>/pages/khuyen-mai.php"><i class="fa-solid fa-tags"></i> Khuyến mãi</a>
		</div>
	</nav>
</header>

<main class="site-main container">
