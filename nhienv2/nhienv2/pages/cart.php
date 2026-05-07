<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../crud/db.php';

if(isset($_GET['action']) && $_GET['action']==='add' && isset($_GET['id'])){
	$id = (int)$_GET['id'];
	if(!isset($_SESSION['cart'])) $_SESSION['cart']=[];
	if(!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]=0;
	$_SESSION['cart'][$id]++;
	header('Location: ' . BASE_URL . '/pages/cart.php');
	exit;
}

if(isset($_GET['action']) && $_GET['action']==='remove' && isset($_GET['id'])){
	$id = (int)$_GET['id'];
	if(isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
	header('Location: ' . BASE_URL . '/pages/cart.php');
	exit;
}

$user_name = $_COOKIE['user_name'] ?? '';
$user_phone = $_COOKIE['user_phone'] ?? '';
?>

<div class="cart-wrap">
	<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
		<a href="/" style="color:var(--brand); text-decoration:none;"><i class="fa-solid fa-chevron-left"></i> Mua thêm sản phẩm khác</a>
		<span>Giỏ hàng của bạn</span>
	</div>

	<?php if(empty($_SESSION['cart'])): ?>
		<div style="text-align:center; padding:40px 0;">
			<i class="fa-solid fa-cart-xmark" style="font-size:60px; color:#ddd; margin-bottom:20px;"></i>
			<p>Không có sản phẩm nào trong giỏ hàng</p>
			<a href="<?=BASE_URL?>/" class="btn btn-outline" style="margin-top:10px;">Về trang chủ</a>
		</div>
	<?php else: ?>
		<div style="background:#fff; border-radius:var(--radius); box-shadow:0 1px 3px rgba(0,0,0,0.1); padding:20px;">
			<?php 
			$total=0;
			foreach($_SESSION['cart'] as $id=>$qty):
				$p = getProductById($id);
				
				if(!$p) continue;

				$line = $p['price'] * $qty;
				$total += $line;
			?>
				<div class="cart-item" data-id="<?=$id?>" data-price="<?=$p['price']?>">
					<img src="<?=getProductImage($p)?>" alt="Ảnh sản phẩm" onerror="<?=productImageErrorFallback()?>">
					<div class="cart-item-info">
						<div class="cart-item-title"><?=htmlspecialchars($p['name'])?></div>
						<div class="cart-item-price"><?=number_format($p['price'],0,',','.')?>₫</div>
						<div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
							<div class="cart-qty" style="display:flex;">
								<button type="button" onclick="updateQty(<?=$id?>, -1)" style="border:1px solid #ddd; background:#fff; width:30px; height:30px; cursor:pointer;">-</button>
								<input type="text" id="qty-<?=$id?>" value="<?=$qty?>" readonly style="width:40px; text-align:center; border:1px solid #ddd; border-left:none; border-right:none; height:30px; box-sizing:border-box;">
								<button type="button" onclick="updateQty(<?=$id?>, 1)" style="border:1px solid #ddd; background:#fff; width:30px; height:30px; cursor:pointer;">+</button>
							</div>
							<a href="<?=BASE_URL?>/pages/cart.php?action=remove&id=<?=$id?>" style="color:var(--muted); font-size:13px; text-decoration:none;"><i class="fa-solid fa-trash"></i> Xoá</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<div style="display:flex; justify-content:space-between; align-items:center; padding-top:20px; font-weight:bold; border-top:1px solid #eee; margin-top:15px;">
				<span>Tạm tính:</span>
				<span id="cart-total" style="color:var(--price-red); font-size:18px;"><?=number_format($total,0,',','.')?>₫</span>
			</div>

			<div style="margin-top:20px;">
				<input type="text" placeholder="Mã giảm giá/Phiếu mua hàng" style="width:100%; padding:12px; border:1px solid #ddd; border-radius:var(--radius); margin-bottom:15px; box-sizing:border-box;">
				
				<form action="<?=BASE_URL?>/pages/checkout.php" method="POST">
					<div style="margin-bottom:15px;">
						<b style="display:block; margin-bottom:10px;">Thông tin khách hàng</b>
						<div style="display:flex; gap:15px; margin-bottom:10px;">
							<label><input type="radio" name="gender" value="Anh" checked> Anh</label>
							<label><input type="radio" name="gender" value="Chị"> Chị</label>
						</div>
						<div style="display:flex; gap:10px;">
							<input type="text" name="customer_name" placeholder="Họ và tên" required value="<?=htmlspecialchars($user_name)?>" style="flex:1; padding:12px; border:1px solid #ddd; border-radius:var(--radius);">
							<input type="text" name="phone" placeholder="Số điện thoại" required value="<?=htmlspecialchars($user_phone)?>" style="flex:1; padding:12px; border:1px solid #ddd; border-radius:var(--radius);">
						</div>
					</div>
					
					<input type="hidden" id="form-total" name="total_amount" value="<?=$total?>">
					<button type="submit" class="btn" style="width:100%; padding:15px; font-size:16px;">ĐẶT HÀNG</button>
				</form>
			</div>
		</div>
	<?php endif; ?>
</div>

<script>
function updateQty(id, change) {
	let input = document.getElementById('qty-' + id);
	let currentVal = parseInt(input.value);
	let newVal = currentVal + change;
	
	if(newVal < 1) newVal = 1;

	input.value = newVal;

	// Calculate and update dynamically
	let sum = 0;
	document.querySelectorAll('.cart-item').forEach(item => {
		let price = parseInt(item.getAttribute('data-price'));
		let itemId = item.getAttribute('data-id');
		let pQty = parseInt(document.getElementById('qty-' + itemId).value);
		sum += (price * pQty);
	});

	document.getElementById('cart-total').innerText = sum.toLocaleString('vi-VN') + '₫';
	document.getElementById('form-total').value = sum;

	// Sync with server quietly
	fetch('<?=BASE_URL?>/pages/cart_ajax.php?action=update&id=' + id + '&qty=' + newVal);
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
