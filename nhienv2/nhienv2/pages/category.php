<?php 
include __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../crud/db.php';

$q = isset($_GET['search']) ? trim($_GET['search']) : '';
$cat = isset($_GET['cat']) ? trim($_GET['cat']) : '';
$sort = isset($_GET['sort']) ? trim($_GET['sort']) : 'id DESC';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 0;

$results = [];
foreach ($products as $p) {
    if ($cat && $p['category'] !== $cat) continue;
    if ($q && stripos($p['name'], $q) === false) continue;
    if ($min_price > 0 && $p['price'] < $min_price) continue;
    if ($max_price > 0 && $p['price'] > $max_price) continue;
    $results[] = $p;
}

usort($results, function($a, $b) use ($sort) {
    if ($sort === 'price ASC') return $a['price'] <=> $b['price'];
    if ($sort === 'price DESC') return $b['price'] <=> $a['price'];
    if ($sort === 'rating DESC') return $b['rating'] <=> $a['rating'];
    return $b['id'] <=> $a['id']; // default id DESC
});

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 12;
$total = count($results);
$total_pages = ceil($total / $limit);
$offset = ($page - 1) * $limit;
$results_paged = array_slice($results, $offset, $limit);

// Helper for title
$cat_names = [
	'phone' => 'Điện thoại',
	'laptop' => 'Laptop',
	'tablet' => 'Máy tính bảng',
	'accessory' => 'Phụ kiện',
	'watch' => 'Đồng hồ',
];
$title = "Tất cả sản phẩm";
if($q) $title = "Kết quả tìm kiếm cho: '" . htmlspecialchars($q) . "'";
elseif($cat && isset($cat_names[$cat])) $title = $cat_names[$cat];
?>

<div style="background: #fff; padding: 15px; border-radius: var(--radius); margin-bottom: 20px;">
	<h2 style="margin: 0; font-size: 18px; text-transform: uppercase;"><?=$title?> (<?=count($results)?>)</h2>
	<?php if($cat || $q): ?>
	<div style="margin-top: 10px;">
		<form method="get" style="display: inline-block; margin-right: 20px;">
			<?php if($cat): ?><input type="hidden" name="cat" value="<?=$cat?>"><?php endif; ?>
			<?php if($q): ?><input type="hidden" name="search" value="<?=$q?>"><?php endif; ?>
			<label>Sắp xếp: </label>
			<select name="sort" onchange="this.form.submit()">
				<option value="id DESC" <?=isset($_GET['sort']) && $_GET['sort']=='id DESC' ? 'selected' : ''?>>Mới nhất</option>
				<option value="price ASC" <?=isset($_GET['sort']) && $_GET['sort']=='price ASC' ? 'selected' : ''?>>Giá thấp đến cao</option>
				<option value="price DESC" <?=isset($_GET['sort']) && $_GET['sort']=='price DESC' ? 'selected' : ''?>>Giá cao đến thấp</option>
				<option value="rating DESC" <?=isset($_GET['sort']) && $_GET['sort']=='rating DESC' ? 'selected' : ''?>>Đánh giá cao</option>
			</select>
		</form>
		<form method="get" style="display: inline-block;">
			<?php if($cat): ?><input type="hidden" name="cat" value="<?=$cat?>"><?php endif; ?>
			<?php if($q): ?><input type="hidden" name="search" value="<?=$q?>"><?php endif; ?>
			<?php if($sort): ?><input type="hidden" name="sort" value="<?=$sort?>"><?php endif; ?>
			<label>Giá từ: </label>
			<input type="number" name="min_price" value="<?=$min_price?>" placeholder="VNĐ" style="width: 80px;">
			<label>đến: </label>
			<input type="number" name="max_price" value="<?=$max_price?>" placeholder="VNĐ" style="width: 80px;">
			<button type="submit" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Lọc</button>
		</form>
	</div>
	<?php endif; ?>
</div>

<?php if(empty($results_paged)): ?>
	<div style="background: #fff; padding: 40px; text-align: center; border-radius: var(--radius); min-height: 300px;">
		<i class="fa-solid fa-box-open" style="font-size: 50px; color: #ccc; margin-bottom: 15px;"></i>
		<p>Rất tiếc, không tìm thấy sản phẩm phù hợp.</p>
		<a href="<?=BASE_URL?>/" class="btn btn-outline" style="margin-top: 10px;">Về trang chủ</a>
	</div>
<?php else: ?>
	<div class="grid">
		<?php foreach($results_paged as $p): ?>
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
			</a>
		<?php endforeach; ?>
	</div>

	<?php if ($total_pages > 1): ?>
	<div class="pagination" style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
		<?php
		$query_params = $_GET;
		for ($i = 1; $i <= $total_pages; $i++): 
			$query_params['page'] = $i;
			$qs = http_build_query($query_params);
		?>
			<a href="?<?=$qs?>" style="display: inline-block; padding: 8px 16px; margin: 0 4px; background: <?=$i == $page ? 'var(--brand)' : '#fff'?>; color: #333; text-decoration: none; border-radius: 4px; font-weight: <?=$i == $page ? 'bold' : 'normal'?>; border: 1px solid #ddd;">
				<?=$i?>
			</a>
		<?php endfor; ?>
	</div>
	<?php endif; ?>

<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
