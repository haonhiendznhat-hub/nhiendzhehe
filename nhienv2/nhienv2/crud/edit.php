<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProductById($id);

if (!$product) {
    die("Không tìm thấy sản phẩm");
}

$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $old_price = !empty($_POST['old_price']) ? $_POST['old_price'] : null;
    $category = $_POST['category'] ?? 'phone';
    $description = $_POST['description'] ?? '';
    $image_url = !empty($_POST['image_url']) ? $_POST['image_url'] : 'https://placehold.co/200x200/fff/333?text=Product';

    if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = __DIR__ . '/../img/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            $file_name = time() . '_' . basename($_FILES['image_upload']['name']);
            $target_file = $upload_dir . $file_name;
            if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $target_file)) {
                $image_url = '/img/' . $file_name;
            } else {
                $error_msg = "Không thể lưu file ảnh vào thư mục img/.";
            }
        } else {
            $err_code = $_FILES['image_upload']['error'];
            $error_msg = "Lỗi tải ảnh lên (Mã lỗi: $err_code). ";
            if ($err_code == UPLOAD_ERR_INI_SIZE || $err_code == UPLOAD_ERR_FORM_SIZE) {
                $error_msg .= "File ảnh quá lớn (vượt quá dung lượng cho phép của server). Vui lòng chọn ảnh nhỏ hơn 2MB.";
            }
        }
    }

    if (empty($error_msg)) {
        foreach ($products as &$p) {
        if ($p['id'] == $id) {
            $p['name'] = $name;
            $p['price'] = (int)$price;
            $p['old_price'] = $old_price ? (int)$old_price : null;
            $p['category'] = $category;
            $p['description'] = $description;
            $p['image_url'] = $image_url;
            $p['badge'] = $badge;
            $p['rating'] = (int)$rating;
            break;
        }
        }
        saveProducts($products);
        
        header('Location: ' . BASE_URL . '/admin/product_manage.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="referrer" content="no-referrer">
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: flex; height: 100vh; background: #f4f6f9; color: #333; }
        .sidebar { width: 260px; background: #2c3e50; color: #fff; display: flex; flex-direction: column; box-shadow: 2px 0 5px rgba(0,0,0,0.1); z-index: 10; }
        .sidebar-header { padding: 20px; font-size: 22px; font-weight: 800; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); color: #ffd400; text-transform: uppercase; }
        .sidebar a { padding: 15px 25px; color: #ecf0f1; text-decoration: none; display: block; transition: all 0.3s; border-left: 4px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: #ffd400; border-left-color: #ffd400; }
        .sidebar a i { margin-right: 15px; width: 20px; text-align: center; }
        .content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { height: 65px; background: #fff; border-bottom: 1px solid #e0e0e0; display: flex; align-items: center; padding: 0 30px; justify-content: flex-end; box-shadow: 0 2px 5px rgba(0,0,0,0.02); }
        .main { padding: 30px; flex: 1; overflow-y: auto; display: flex; gap: 30px; align-items: flex-start; }
        
        .card { background: #fff; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); flex: 2; overflow: hidden; border: none; }
        .card-header { padding: 20px 30px; border-bottom: 1px solid #f0f0f0; background: #fff; }
        .card-body { padding: 30px; }
        
        .preview-panel { flex: 1; position: sticky; top: 0; }
        .preview-card { background: #fff; border-radius: 16px; padding: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.3s; display: flex; flex-direction: column; }
        .preview-card img { max-width: 100%; height: 200px; object-fit: contain; margin-bottom: 15px; }
        .preview-card h3 { font-size: 14px; margin: 0 0 10px 0; font-weight: normal; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .preview-card .price { color: #d0021c; font-weight: bold; font-size: 16px; }
        .preview-card .old-price { color: #999; text-decoration: line-through; font-size: 13px; margin-right: 5px; }
        .preview-card .badge-tgdd { background: linear-gradient(90deg, #ff9c00, #ff0000); color: #fff; font-size: 11px; padding: 4px 8px; border-radius: 12px; display: inline-block; margin-bottom: 10px; font-weight: bold; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #555; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; transition: border-color 0.3s; }
        .form-control:focus { outline: none; border-color: #3498db; box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1); }
        textarea.form-control { height: 120px; resize: vertical; }
        
        .btn { display: inline-block; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: bold; cursor: pointer; border: none; transition: all 0.3s; }
        .btn-primary { background: linear-gradient(135deg, #007bff, #0056b3); color: #fff; box-shadow: 0 4px 10px rgba(0,123,255,0.3); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(0,123,255,0.4); }
        .btn-secondary { background: #e9ecef; color: #495057; }
        .btn-secondary:hover { background: #dde2e6; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">TGDD Admin</div>
        <a href="<?=BASE_URL?>/admin/index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="<?=BASE_URL?>/admin/product_manage.php" class="active"><i class="fa-solid fa-box"></i> Quản lý sản phẩm</a>
        <a href="<?=BASE_URL?>/admin/order_manage.php"><i class="fa-solid fa-cart-arrow-down"></i> Quản lý đơn hàng</a>
        <a href="<?=BASE_URL?>/admin/chat.php"><i class="fa-solid fa-comments"></i> Chat với khách</a>
        <a href="<?=BASE_URL?>/"><i class="fa-solid fa-globe"></i> Xem Website</a>
    </div>
    <div class="content">
        <div class="topbar" style="justify-content: space-between;">
            <span>Xin chào, Admin</span>
            <a href="<?=BASE_URL?>/pages/logout.php" style="color: #333; text-decoration: none;"><i class="fa-solid fa-sign-out-alt"></i> Đăng xuất</a>
        </div>
        <div class="main">
            <!-- Form Card -->
            <div class="card">
                <div class="card-header">
                    <h2 style="margin:0; font-size: 20px; color: #333;"><i class="fa-solid fa-edit" style="color: #007bff;"></i> Cập nhật sản phẩm #<?=$id?></h2>
                </div>
                <div class="card-body">
                    <?php if(!empty($error_msg)): ?>
                        <div style="background: #ffe6e6; color: #d0021c; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; border-left: 4px solid #d0021c;">
                            <i class="fa-solid fa-triangle-exclamation"></i> <?=$error_msg?>
                        </div>
                    <?php endif; ?>
                    <form action="" method="post" id="productForm" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Tên sản phẩm <span style="color:red">*</span></label>
                            <input type="text" name="name" id="inp_name" class="form-control" value="<?=htmlspecialchars($product['name'])?>" required>
                        </div>
                        <div class="form-group" style="display: flex; gap: 20px;">
                            <div style="flex:1">
                                <label>Giá bán (VNĐ) <span style="color:red">*</span></label>
                                <input type="number" name="price" id="inp_price" class="form-control" value="<?=$product['price']?>" required>
                            </div>
                            <div style="flex:1">
                                <label>Giá cũ (VNĐ)</label>
                                <input type="number" name="old_price" id="inp_old_price" class="form-control" value="<?=$product['old_price'] ?? ''?>">
                            </div>
                        </div>
                        <div class="form-group" style="display: flex; gap: 20px;">
                            <div style="flex:1">
                                <label>Danh mục <span style="color:red">*</span></label>
                                <select name="category" id="inp_category" class="form-control" required>
                                    <option value="phone" <?=$product['category']=='phone'?'selected':''?>>Điện thoại</option>
                                    <option value="laptop" <?=$product['category']=='laptop'?'selected':''?>>Laptop</option>
                                    <option value="tablet" <?=$product['category']=='tablet'?'selected':''?>>Tablet</option>
                                    <option value="accessory" <?=$product['category']=='accessory'?'selected':''?>>Phụ kiện</option>
                                    <option value="watch" <?=$product['category']=='watch'?'selected':''?>>Đồng hồ</option>
                                </select>
                            </div>
                            <div style="flex:1">
                                <label>Đánh giá sao (1-5)</label>
                                <input type="number" name="rating" id="inp_rating" min="1" max="5" value="<?=$product['rating'] ?? 5?>" class="form-control">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Tải ảnh mới lên (Bỏ trống nếu giữ ảnh cũ)</label>
                            <input type="file" name="image_upload" id="inp_image_file" class="form-control" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label>Hoặc URL Hình ảnh hiện tại</label>
                            <input type="text" name="image_url" id="inp_image" class="form-control" value="<?=htmlspecialchars($product['image_url'])?>">
                        </div>
                        <div class="form-group">
                            <label>Nhãn nổi bật (Badge)</label>
                            <input type="text" name="badge" id="inp_badge" class="form-control" value="<?=htmlspecialchars($product['badge'] ?? '')?>">
                        </div>
                        <div class="form-group">
                            <label>Mô tả chi tiết</label>
                            <textarea name="description" class="form-control"><?=htmlspecialchars($product['description'])?></textarea>
                        </div>
                        <div class="form-group" style="margin-top: 30px; display: flex; gap: 15px;">
                            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Cập nhật</button>
                            <a href="<?=BASE_URL?>/admin/product_manage.php" class="btn btn-secondary">Hủy bỏ</a>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Live Preview Panel -->
            <div class="preview-panel">
                <h4 style="margin: 0 0 15px 0; color: #555;">Xem trước hiển thị</h4>
                <div class="preview-card" id="preview_box">
                    <div id="prev_badge" class="badge-tgdd" style="display:none;"></div>
                    <img id="prev_img" src="https://placehold.co/400x400/f4f4f4/aaa?text=H%C3%ACnh+%E1%BA%A3nh+SP" alt="Preview">
                    <h3 id="prev_name">Tên sản phẩm sẽ hiển thị ở đây...</h3>
                    <div style="color: #fb6e2e; font-size: 12px; margin-bottom: 5px;" id="prev_rating">
                        <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <div>
                        <span id="prev_old_price" class="old-price"></span>
                        <span id="prev_price" class="price">0đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    const BASE_URL = '<?=BASE_URL?>';
    
    const inpName = document.getElementById('inp_name');
    const inpPrice = document.getElementById('inp_price');
    const inpOldPrice = document.getElementById('inp_old_price');
    const inpImage = document.getElementById('inp_image');
    const inpBadge = document.getElementById('inp_badge');
    const inpRating = document.getElementById('inp_rating');
    
    const prevName = document.getElementById('prev_name');
    const prevPrice = document.getElementById('prev_price');
    const prevOldPrice = document.getElementById('prev_old_price');
    const prevImg = document.getElementById('prev_img');
    const prevBadge = document.getElementById('prev_badge');
    const prevRating = document.getElementById('prev_rating');

    function formatCurrency(num) {
        if (!num) return '';
        return parseInt(num).toLocaleString('vi-VN') + 'đ';
    }

    function updatePreview() {
        // Name
        prevName.textContent = inpName.value || 'Tên sản phẩm sẽ hiển thị ở đây...';
        
        // Prices
        prevPrice.textContent = formatCurrency(inpPrice.value) || '0đ';
        if (inpOldPrice.value) {
            prevOldPrice.textContent = formatCurrency(inpOldPrice.value);
            prevOldPrice.style.display = 'inline';
        } else {
            prevOldPrice.style.display = 'none';
        }
        
        // Badge
        if (inpBadge.value) {
            prevBadge.textContent = inpBadge.value;
            prevBadge.style.display = 'inline-block';
        } else {
            prevBadge.style.display = 'none';
        }
        
        // Image
        let url = inpImage.value.trim();
        if (url) {
            if (url.startsWith('http')) {
                prevImg.src = url;
            } else {
                prevImg.src = BASE_URL + (url.startsWith('/') ? '' : '/') + url;
            }
        } else {
            prevImg.src = 'https://placehold.co/400x400/f4f4f4/aaa?text=H%C3%ACnh+%E1%BA%A3nh+SP';
        }
        
        // Rating
        let stars = parseInt(inpRating.value) || 5;
        if(stars > 5) stars = 5;
        if(stars < 1) stars = 1;
        prevRating.innerHTML = '';
        for(let i=0; i<stars; i++) {
            prevRating.innerHTML += '<i class="fa-solid fa-star"></i>';
        }
    }

    // Attach listeners
    ['input', 'change'].forEach(evt => {
        inpName.addEventListener(evt, updatePreview);
        inpPrice.addEventListener(evt, updatePreview);
        inpOldPrice.addEventListener(evt, updatePreview);
        inpImage.addEventListener(evt, updatePreview);
        inpBadge.addEventListener(evt, updatePreview);
        inpRating.addEventListener(evt, updatePreview);
    });
    
    const inpImageFile = document.getElementById('inp_image_file');
    if(inpImageFile) {
        inpImageFile.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    prevImg.src = e.target.result;
                    // inpImage.value = ''; // keep old url so if they don't upload it won't break, actually the file upload overrides it anyway
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    // Init preview on load
    updatePreview();
</script>
</body>
</html>
