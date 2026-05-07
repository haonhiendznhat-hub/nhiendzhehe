<?php 
include __DIR__ . '/includes/header.php'; 
require_once __DIR__ . '/crud/db.php';

$products = array_slice(array_reverse($products), 0, 50); // Get latest 50 products instead of 12 so they populate all categories
?>

<section class="hero-banner">
	<div class="hero-slider">
		<div class="slider-container">
			<div class="slide active">
				<img src="<?=BASE_URL?>/img/banner1.png" alt="Banner Chính">
			</div>
			<div class="slide">
				<img src="<?=BASE_URL?>/img/banner2.png" alt="Banner 2">
			</div>
			<div class="slide">
				<img src="<?=BASE_URL?>/img/banner3.png" alt="Banner 3">
			</div>
		</div>
		<button class="slider-btn prev" onclick="changeSlide(-1)">&#10094;</button>
		<button class="slider-btn next" onclick="changeSlide(1)">&#10095;</button>
	</div>
	<div class="hero-side">
		<img src="<?=BASE_URL?>/img/banner_side1.png" alt="Banner Phụ 1">
		<img src="<?=BASE_URL?>/img/banner_side2.png" alt="Banner Phụ 2">
	</div>
</section>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle('active', i === index);
    });
}

function changeSlide(direction) {
    currentSlide = (currentSlide + direction + slides.length) % slides.length;
    showSlide(currentSlide);
}

// Auto slide
setInterval(() => changeSlide(1), 5000);
</script>

<div class="promo-banner" style="margin-bottom: 20px;">
    <img src="https://cdn.tgdd.vn/2024/04/banner/1200-100-1200x100-33.png" alt="Khuyến mãi" style="width: 100%; border-radius: var(--radius);">
</div>

<div class="highlight-grid">
    <div class="highlight-card">
        <i class="fa-solid fa-truck-fast" style="color: #288ad6;"></i>
        <div class="text">
            <h4>Miễn phí giao hàng</h4>
            <p>Cho đơn hàng từ 500k</p>
        </div>
    </div>
    <div class="highlight-card">
        <i class="fa-regular fa-credit-card" style="color: #fb6e2e;"></i>
        <div class="text">
            <h4>Trả góp 0%</h4>
            <p>Duyệt hồ sơ trong 5 phút</p>
        </div>
    </div>
    <div class="highlight-card">
        <i class="fa-solid fa-gift" style="color: #cb1c22;"></i>
        <div class="text">
            <h4>Giảm giá siêu sốc</h4>
            <p>Hàng ngàn ưu đãi mỗi ngày</p>
        </div>
    </div>
</div>

<section style="background: #cb1c22; padding: 20px; border-radius: var(--radius); margin-bottom: 30px;">
	<h2 class="section-title" style="color: #ffd400;">GIÁ RẺ QUÁ - DEAL CHỚP NHOÁNG</h2>
	<div class="grid" style="margin-bottom: 0;">
		<?php foreach($products as $p): if(empty($p['old_price']) || $p['old_price'] <= $p['price']) continue; ?>
			<a class="card" href="<?=BASE_URL?>/pages/detail.php?id=<?=$p['id']?>">
				<?php if($p['badge']): ?>
					<div class="badge"><?=$p['badge']?></div>
				<?php endif; ?>
					<img src="<?=getProductImage($p)?>" alt="<?=htmlspecialchars($p['name'])?>" onerror="<?=productImageErrorFallback()?>"
				<h3><?=htmlspecialchars($p['name'])?></h3>
				<div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;">
					<?php for($i=0; $i<$p['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
				</div>
				<div class="price-group">
					<?php if(!empty($p['old_price'])): ?>
						<div class="price-strike"><?=number_format($p['old_price'],0,',','.')?>đ</div>
					<?php endif; ?>
					<div class="price"><?=number_format($p['price'],0,',','.')?>đ</div>
				</div>
                <button class="btn-buy" onclick="event.preventDefault(); addToCartRedirect(<?=$p['id']?>);"><i class="fa-solid fa-cart-plus"></i> Mua ngay</button>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section>
	<h2 class="section-title">Điện thoại nổi bật</h2>
	<div class="grid">
		<?php foreach($products as $p): if($p['category'] !== 'phone') continue; ?>
			<a class="card" href="<?=BASE_URL?>/pages/detail.php?id=<?=$p['id']?>">
				<?php if($p['badge']): ?>
					<div class="badge"><?=$p['badge']?></div>
				<?php endif; ?>
				<img src="<?=getProductImage($p)?>" alt="<?=htmlspecialchars($p['name'])?>" onerror="<?=productImageErrorFallback()?>">
				<h3><?=htmlspecialchars($p['name'])?></h3>
				<div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;">
					<?php for($i=0; $i<$p['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
				</div>
				<div class="price-group">
					<?php if(!empty($p['old_price'])): ?>
						<div class="price-strike"><?=number_format($p['old_price'],0,',','.')?>đ</div>
					<?php endif; ?>
					<div class="price"><?=number_format($p['price'],0,',','.')?>đ</div>
				</div>
                <button class="btn-buy" onclick="event.preventDefault(); addToCartRedirect(<?=$p['id']?>);"><i class="fa-solid fa-cart-plus"></i> Mua ngay</button>
			</a>
		<?php endforeach; ?>
	</div>
	<div style="text-align:center; margin-top:20px; margin-bottom:30px;">
		<a href="<?=BASE_URL?>/pages/category.php" class="btn-outline">Xem thêm Điện thoại <i class="fa-solid fa-angle-down"></i></a>
	</div>
</section>

<section>
	<h2 class="section-title">Laptop bán chạy</h2>
	<div class="grid">
		<?php foreach($products as $p): if($p['category'] !== 'laptop') continue; ?>
			<a class="card" href="<?=BASE_URL?>/pages/detail.php?id=<?=$p['id']?>">
				<?php if($p['badge']): ?>
					<div class="badge"><?=$p['badge']?></div>
				<?php endif; ?>
				<img src="<?=getProductImage($p)?>" alt="<?=htmlspecialchars($p['name'])?>" onerror="<?=productImageErrorFallback()?>">
				<h3><?=htmlspecialchars($p['name'])?></h3>
				<div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;">
					<?php for($i=0; $i<$p['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
				</div>
				<div class="price-group">
					<?php if(!empty($p['old_price'])): ?>
						<div class="price-strike"><?=number_format($p['old_price'],0,',','.')?>đ</div>
					<?php endif; ?>
					<div class="price"><?=number_format($p['price'],0,',','.')?>đ</div>
				</div>
                <button class="btn-buy" onclick="event.preventDefault(); addToCartRedirect(<?=$p['id']?>);"><i class="fa-solid fa-cart-plus"></i> Mua ngay</button>
			</a>
		<?php endforeach; ?>
	</div>
	<div style="text-align:center; margin-top:20px; margin-bottom:30px;">
		<a href="<?=BASE_URL?>/pages/category.php" class="btn-outline">Xem thêm Laptop <i class="fa-solid fa-angle-down"></i></a>
	</div>
</section>

<section>
	<h2 class="section-title">Tablet & iPad</h2>
	<div class="grid">
		<?php foreach($products as $p): if($p['category'] !== 'tablet') continue; ?>
			<a class="card" href="<?=BASE_URL?>/pages/detail.php?id=<?=$p['id']?>">
				<?php if($p['badge']): ?>
					<div class="badge"><?=$p['badge']?></div>
				<?php endif; ?>
				<img src="<?=getProductImage($p)?>" alt="<?=htmlspecialchars($p['name'])?>" onerror="<?=productImageErrorFallback()?>">
				<h3><?=htmlspecialchars($p['name'])?></h3>
				<div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;">
					<?php for($i=0; $i<$p['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
				</div>
				<div class="price-group">
					<?php if(!empty($p['old_price'])): ?>
						<div class="price-strike"><?=number_format($p['old_price'],0,',','.')?>đ</div>
					<?php endif; ?>
					<div class="price"><?=number_format($p['price'],0,',','.')?>đ</div>
				</div>
                <button class="btn-buy" onclick="event.preventDefault(); addToCartRedirect(<?=$p['id']?>);"><i class="fa-solid fa-cart-plus"></i> Mua ngay</button>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section>
	<h2 class="section-title">Đồng hồ thông minh</h2>
	<div class="grid">
		<?php foreach($products as $p): if($p['category'] !== 'watch') continue; ?>
			<a class="card" href="<?=BASE_URL?>/pages/detail.php?id=<?=$p['id']?>">
				<?php if($p['badge']): ?>
					<div class="badge"><?=$p['badge']?></div>
				<?php endif; ?>
				<img src="<?=getProductImage($p)?>" alt="<?=htmlspecialchars($p['name'])?>" onerror="<?=productImageErrorFallback()?>">
				<h3><?=htmlspecialchars($p['name'])?></h3>
				<div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;">
					<?php for($i=0; $i<$p['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
				</div>
				<div class="price-group">
					<?php if(!empty($p['old_price'])): ?>
						<div class="price-strike"><?=number_format($p['old_price'],0,',','.')?>đ</div>
					<?php endif; ?>
					<div class="price"><?=number_format($p['price'],0,',','.')?>đ</div>
				</div>
                <button class="btn-buy" onclick="event.preventDefault(); addToCartRedirect(<?=$p['id']?>);"><i class="fa-solid fa-cart-plus"></i> Mua ngay</button>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<section>
	<h2 class="section-title">Phụ kiện công nghệ</h2>
	<div class="grid">
		<?php foreach($products as $p): if($p['category'] !== 'accessory') continue; ?>
			<a class="card" href="<?=BASE_URL?>/pages/detail.php?id=<?=$p['id']?>">
				<?php if($p['badge']): ?>
					<div class="badge"><?=$p['badge']?></div>
				<?php endif; ?>
				<img src="<?=getProductImage($p)?>" alt="<?=htmlspecialchars($p['name'])?>" onerror="<?=productImageErrorFallback()?>">
				<h3><?=htmlspecialchars($p['name'])?></h3>
				<div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;">
					<?php for($i=0; $i<$p['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
				</div>
				<div class="price-group">
					<?php if(!empty($p['old_price'])): ?>
						<div class="price-strike"><?=number_format($p['old_price'],0,',','.')?>đ</div>
					<?php endif; ?>
					<div class="price"><?=number_format($p['price'],0,',','.')?>đ</div>
				</div>
                <button class="btn-buy" onclick="event.preventDefault(); addToCartRedirect(<?=$p['id']?>);"><i class="fa-solid fa-cart-plus"></i> Mua ngay</button>
			</a>
		<?php endforeach; ?>
	</div>
</section>

<div class="vip-offer">
    <div class="vip-offer-left">
        <i class="fa-solid fa-crown"></i>
        <div>
            <h3>Đặc quyền VIP - Thành viên thân thiết</h3>
            <p>Tích điểm lên đến 5% cho mỗi đơn hàng, đổi điểm lấy phiếu giảm giá siêu khủng!</p>
        </div>
    </div>
    <a href="#" class="btn-vip">Đăng ký ngay</a>
</div>

<div class="feedback-box">
	<span>Bạn có hài lòng với trải nghiệm tìm kiếm thông tin, sản phẩm trên website không?</span>
	<div class="emojis">
		<div class="emoji"><i class="fa-solid fa-face-smile-beam"></i> Hài lòng</div>
		<div class="emoji" style="color: #999;"><i class="fa-solid fa-face-frown"></i> Không hài lòng</div>
	</div>
</div>

<div class="seo-box">
	<h2>THÔNG TIN NGÀNH HÀNG</h2>
	<p>Trong kỷ nguyên công nghệ số, điện thoại di động đã trở thành một phần không thể thiếu trong cuộc sống của mỗi người. Từ liên lạc, tra cứu thông tin đến chụp ảnh, quay phim, giải trí, điện thoại ngày càng chứng minh vai trò quan trọng và hữu dụng của mình. Với thiết kế nhỏ gọn, điện thoại đã trở thành vật mang theo bên mình không thể thiếu.</p>
	<a href="#" style="color: #288ad6; text-decoration: none; display: block; margin-top: 10px;">Xem thêm <i class="fa-solid fa-angle-down"></i></a>
</div>

<script>
function addToCartRedirect(id) {
	fetch('<?=BASE_URL?>/pages/cart_ajax.php?action=add&id=' + id)
		.then(res => res.json())
		.then(data => {
			if(data.status === 'ok') {
				window.location.href = '<?=BASE_URL?>/pages/cart.php';
			}
		})
		.catch(err => {
			console.error('Error:', err);
			window.location.href = '<?=BASE_URL?>/pages/cart.php?action=add&id=' + id;
		});
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
