<?php 
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../crud/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($id);

if (!$product) {
    echo "<div style='text-align:center; padding:50px;'>Không tìm thấy sản phẩm.</div>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    // Fake review submission (disabled DB)
    header("Location: detail.php?id=$id&review=success");
    exit;
}
?>

<div class="detail-container">
	<div class="detail-title">
		<?=htmlspecialchars($product['name'])?>
		<span style="font-size:14px; color:#fb6e2e; margin-left:15px; font-weight:normal;">
			<?php for($i=0; $i<$product['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
			(125 đánh giá)
		</span>
	</div>

	<div class="detail-flex">
		<div class="detail-gallery">
			<img src="<?=getProductImage($product)?>" alt="<?=htmlspecialchars($product['name'])?>" onerror="<?=productImageErrorFallback()?>">
			<div style="display:flex; gap:10px; margin-top:20px; justify-content:center;">
				<img src="<?=getProductImage($product)?>" style="border:1px solid var(--brand); cursor:pointer; width:60px; height:60px; object-fit:contain;" onerror="<?=productImageErrorFallback()?>">
				<img src="https://placehold.co/60x60/eee/333" style="border:1px solid transparent; cursor:pointer;">
				<img src="https://placehold.co/60x60/eee/333" style="border:1px solid transparent; cursor:pointer;">
			</div>
		</div>

		<div class="detail-info">
			<div style="margin-bottom: 20px;">
				<span style="font-size:24px; color:var(--price-red); font-weight:bold; margin-right:15px;"><?=number_format($product['price'],0,',','.')?>đ</span>
				<?php if(!empty($product['old_price'])): ?>
					<span style="font-size:16px; color:var(--muted); text-decoration:line-through;"><?=number_format($product['old_price'],0,',','.')?>đ</span>
				<?php endif; ?>
				<?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
					<a href="/crud/edit.php?id=<?=$product['id']?>" class="btn btn-warning" style="margin-left:15px; font-size:12px; padding:5px 10px;">Chỉnh sửa</a>
				<?php endif; ?>
			</div>

			<div class="promo-box">
				<div class="promo-title"><i class="fa-solid fa-gift"></i> Khuyến mãi trị giá 500.000đ</div>
				<p style="font-size:13px; color:var(--muted); margin-bottom:10px;">Giá và khuyến mãi dự kiến áp dụng đến 23:00 mai</p>
				<ul class="promo-list">
					<li>Thu cũ Đổi mới: Giảm đến 2 triệu (Tuỳ model máy cũ, Không kèm thanh toán qua cổng online, mua kèm).</li>
					<li>Giảm thêm 500.000đ khi thanh toán qua thẻ tín dụng ngân hàng.</li>
					<li>Tặng gói bảo hành rơi vỡ 6 tháng.</li>
				</ul>
			</div>

			<div style="margin-bottom: 20px;">
				<h4 style="margin-bottom: 5px;">Mô tả sản phẩm:</h4>
				<p style="font-size: 14px; line-height: 1.6;"><?=nl2br(htmlspecialchars($product['description'] ?? ''))?></p>
			</div>

			<div style="display:flex; gap:10px; margin-bottom:10px;">
				<a class="btn" href="<?=BASE_URL?>/pages/cart.php?action=add&id=<?=$product['id']?>" style="flex: 2; text-align:center; text-transform:uppercase; padding:15px; font-size:16px;">
					Mua ngay<br>
					<span style="font-size:13px; font-weight:normal; text-transform:none;">Giao hàng miễn phí hoặc nhận tại shop</span>
				</a>
				<button type="button" class="btn btn-outline" onclick="addToCart(<?=$product['id']?>)" style="flex: 1; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:10px; border-color:var(--brand); color:var(--text-main); font-weight:bold;">
					<i class="fa-solid fa-cart-plus" style="font-size:20px; color:var(--price-red); margin-bottom:5px;"></i>
					<span style="font-size:12px;">Thêm vào giỏ</span>
				</button>
			</div>
			<div style="display:flex; gap:10px; margin-top:10px;">
				<a class="btn btn-outline" href="#" style="flex:1; text-align:center;">Trả góp 0%</a>
				<a class="btn btn-outline" href="#" style="flex:1; text-align:center;">Trả góp qua thẻ</a>
			</div>

		</div>
	</div>
</div>

<!-- Đánh giá sản phẩm -->
<div style="background: #fff; padding: 20px; border-radius: var(--radius); margin-bottom: 20px;">
	<h3>Đánh giá sản phẩm</h3>
	<?php
	// Fake reviews since SQL is removed
	$reviews = [
		['user_name' => 'Nguyễn Văn A', 'rating' => 5, 'created_at' => '2024-05-15 10:30:00', 'comment' => 'Sản phẩm rất tốt, giao hàng nhanh chóng!'],
		['user_name' => 'Trần Thị B', 'rating' => 4, 'created_at' => '2024-05-14 14:20:00', 'comment' => 'Máy xài mượt, giá hợp lý, nhưng chờ hàng hơi lâu.'],
	];
	?>
	<?php if (!empty($reviews)): ?>
		<div style="margin-bottom: 20px;">
			<?php foreach ($reviews as $review): ?>
				<div style="border-bottom: 1px solid #eee; padding: 10px 0;">
					<strong><?=htmlspecialchars($review['user_name'])?></strong> 
					<span style="color: #fb6e2e;">
						<?php for($i=0; $i<$review['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
					</span>
					<small style="color: #666; margin-left: 10px;"><?=$review['created_at']?></small>
					<p style="margin: 5px 0;"><?=nl2br(htmlspecialchars($review['comment']))?></p>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	
	<?php if (isset($_SESSION['user_logged_in'])): ?>
		<h4>Viết đánh giá</h4>
		<form method="POST" action="">
			<div style="margin-bottom: 10px;">
				<label>Đánh giá: </label>
				<select name="rating" required>
					<option value="5">5 sao</option>
					<option value="4">4 sao</option>
					<option value="3">3 sao</option>
					<option value="2">2 sao</option>
					<option value="1">1 sao</option>
				</select>
			</div>
			<div style="margin-bottom: 10px;">
				<textarea name="comment" placeholder="Nhập bình luận..." rows="3" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required></textarea>
			</div>
			<button type="submit" name="submit_review" class="btn btn-primary">Gửi đánh giá</button>
		</form>
	<?php else: ?>
		<p><a href="<?=BASE_URL?>/pages/login.php">Đăng nhập</a> để đánh giá sản phẩm.</p>
	<?php endif; ?>
</div>

<!-- Toast Component -->
<div id="toast" class="toast">Đã thêm vào giỏ hàng!</div>

<script>
function addToCart(id) {
	fetch('<?=BASE_URL?>/pages/cart_ajax.php?action=add&id=' + id)
		.then(res => res.json())
		.then(data => {
			if(data.status === 'ok') {
				// Update cart count in header
				const badge = document.getElementById('cart-count');
				if(badge) badge.innerText = data.count;
				
				// Show toast
				const toast = document.getElementById('toast');
				toast.classList.add('show');
				setTimeout(() => { toast.classList.remove('show'); }, 2500);
			}
		});
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
