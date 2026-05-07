<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include __DIR__ . '/../includes/header.php';
?>

<div class="promo-hero">
	<div class="promo-banner">
		<img src="https://placehold.co/1200x500/ffd400/111?text=THẾ+GIỚI+KHUYẾN+MÃI+THÁNG" alt="Khuyến mãi tháng">
		<div class="promo-banner-content">
			<span class="badge">HOT DEAL</span>
			<h2>Giảm đến 50% + Freeship toàn quốc</h2>
			<p>Mua ngay điện thoại, laptop, tablet và phụ kiện chính hãng với ưu đãi hấp dẫn. Trả góp 0%, giao hàng nhanh, quà tặng thêm.</p>
			<a href="<?=BASE_URL?>/pages/category.php?cat=phone" class="btn">Xem tất cả ưu đãi</a>
		</div>
	</div>

	<div class="promo-highlights">
		<div class="promo-item">
			<i class="fa-solid fa-percent"></i>
			<h4>Giảm trực tiếp đến 50%</h4>
			<p>Hàng ngàn sản phẩm giảm sâu ngay trong tháng, từ điện thoại đến phụ kiện.</p>
		</div>
		<div class="promo-item">
			<i class="fa-solid fa-truck-fast"></i>
			<h4>Freeship toà n quốc</h4>
			<p>Miễn phí vận chuyển cho đơn hàng đủ điều kiện, giao hàng nhanh trong 1-2 ngày.</p>
		</div>
		<div class="promo-item">
			<i class="fa-solid fa-credit-card"></i>
			<h4>Trả góp 0%</h4>
			<p>Thanh toán nhẹ nhàng với lãi suất 0% cho các thẻ tín dụng và gói trả góp.</p>
		</div>
	</div>
</div>

<section class="promo-section">
	<h2 class="section-title">Sản phẩm khuyến mãi nổi bật</h2>
	<div class="product-grid">
		<a href="#" class="product-card">
			<span class="tag">MỚI</span>
			<img src="https://placehold.co/400x300/111111/ffd400?text=Galaxy+Watch+6" alt="Samsung Galaxy Watch 6">
			<h3>Đồng hồ Samsung Galaxy Watch 6</h3>
			<div class="rating"><i class="fa-solid fa-star"></i> 4.8 (1.2k đánh giá)</div>
			<div class="price-group">
				<div class="price">4.990.000đ</div>
				<div class="old-price">8.990.000đ</div>
				<a href="#" class="btn">Mua ngay</a>
			</div>
		</a>

		<a href="#" class="product-card">
			<span class="tag">HOT</span>
			<img src="https://placehold.co/400x300/003366/fff?text=Sony+WH-1000XM5" alt="Sony WH-1000XM5">
			<h3>Tai nghe Sony WH-1000XM5</h3>
			<div class="rating"><i class="fa-solid fa-star"></i> 4.9 (850 đánh giá)</div>
			<div class="price-group">
				<div class="price">8.990.000đ</div>
				<div class="old-price">10.990.000đ</div>
				<a href="#" class="btn">Mua ngay</a>
			</div>
		</a>

		<a href="#" class="product-card">
			<span class="tag">GIẢM GIÁ</span>
			<img src="https://placehold.co/400x300/880000/fff?text=Xiaomi+Redmi+Note+13+Pro" alt="Xiaomi Redmi Note 13 Pro">
			<h3>Điện thoại Xiaomi Redmi Note 13 Pro</h3>
			<div class="rating"><i class="fa-solid fa-star"></i> 4.7 (980 đánh giá)</div>
			<div class="price-group">
				<div class="price">8.990.000đ</div>
				<div class="old-price">10.990.000đ</div>
				<a href="#" class="btn">Mua ngay</a>
			</div>
		</a>

		<a href="#" class="product-card">
			<span class="tag">SALE</span>
			<img src="https://placehold.co/400x300/222222/ffd400?text=Dell+Inspiron+15+3520" alt="Dell Inspiron 15 3520 i5">
			<h3>Laptop Dell Inspiron 15 3520 i5</h3>
			<div class="rating"><i class="fa-solid fa-star"></i> 4.6 (430 đánh giá)</div>
			<div class="price-group">
				<div class="price">15.990.000đ</div>
				<div class="old-price">18.990.000đ</div>
				<a href="#" class="btn">Mua ngay</a>
			</div>
		</a>

		<a href="#" class="product-card">
			<span class="tag">SIÊU KHUYẾN MÃI</span>
			<img src="https://placehold.co/400x300/006699/fff?text=iPad+10+WiFi+64GB" alt="Tablet iPad 10 WiFi 64GB">
			<h3>Tablet iPad 10 WiFi 64GB</h3>
			<div class="rating"><i class="fa-solid fa-star"></i> 4.8 (540 đánh giá)</div>
			<div class="price-group">
				<div class="price">10.490.000đ</div>
				<div class="old-price">12.990.000đ</div>
				<a href="#" class="btn">Mua ngay</a>
			</div>
		</a>
	</div>
</section>

<section class="promo-section">
	<h2 class="section-title">Ưu đãi đặc biệt tháng</h2>
	<div class="promo-row">
		<div class="promo-feature">
			<i class="fa-solid fa-gift"></i>
			<h4>Quà tặng liền tay</h4>
			<p>Nhiều sản phẩm tặng ngay ốp lưng, tai nghe, thẻ quà tặng đến 500k.</p>
		</div>
		<div class="promo-feature">
			<i class="fa-solid fa-shield"></i>
			<h4>Bảo hành chính hãng</h4>
			<p>An tâm mua sắm với chính sách bảo hành từ 12 đến 36 tháng.</p>
		</div>
		<div class="promo-feature">
			<i class="fa-solid fa-clock"></i>
			<h4>Ưu đãi giờ vàng</h4>
			<p>Đặt mua đúng khung giờ vàng để nhận thêm mã giảm giá và quà tặng.</p>
		</div>
	</div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
