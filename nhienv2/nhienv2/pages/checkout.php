<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../crud/db.php';
include __DIR__ . '/../includes/header.php';

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    header('Location: ' . BASE_URL . '/pages/login.php?redirect=' . urlencode(BASE_URL . '/pages/checkout.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = $_POST['customer_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $total_amount = $_POST['total_amount'] ?? 0;

    if (empty($_SESSION['cart']) || empty($customer_name) || empty($phone)) {
        echo "<div style='padding:50px;text-align:center;'>Giỏ hàng trống hoặc thông tin không hợp lệ!</div>";
    } else {
        if ($payment_method === 'online') {
            // Giả lập thanh toán online
            $payment_success = rand(0,1); // 50% thành công
            if ($payment_success) {
                // Save order
                $orders = loadOrders();
                $new_order_id = count($orders) > 0 ? max(array_column($orders, 'id')) + 1 : 1;
                $orders[] = [
                    'id' => $new_order_id,
                    'customer_name' => $customer_name,
                    'phone' => $phone,
                    'items' => $_SESSION['cart'],
                    'total_amount' => (int)$total_amount,
                    'payment_method' => $payment_method,
                    'status' => 'Mới',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                saveOrders($orders);
                unset($_SESSION['cart']);
                echo "<div style='background:#fff; max-width:600px; margin:50px auto; padding:40px; text-align:center; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);'>
                    <i class='fa-solid fa-circle-check' style='color: #28a745; font-size: 70px; margin-bottom: 20px;'></i>
                    <h2 style='color: #28a745; margin-top:0; font-size: 28px;'>Thanh toán thành công!</h2>
                    <p>Đơn hàng của bạn đã được xử lý.</p>
                    <a href='" . BASE_URL . "/' class='btn'>Về trang chủ</a>
                </div>";
            } else {
                echo "<div style='background:#fff; max-width:600px; margin:50px auto; padding:40px; text-align:center; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);'>
                    <i class='fa-solid fa-times-circle' style='color: #dc3545; font-size: 70px; margin-bottom: 20px;'></i>
                    <h2 style='color: #dc3545; margin-top:0; font-size: 28px;'>Thanh toán thất bại!</h2>
                    <p>Vui lòng thử lại hoặc chọn thanh toán khi nhận hàng.</p>
                    <a href='" . BASE_URL . "/pages/checkout.php' class='btn'>Thử lại</a>
                </div>";
            }
        } else {
            // Save order
            $orders = loadOrders();
            $new_order_id = count($orders) > 0 ? max(array_column($orders, 'id')) + 1 : 1;
            $orders[] = [
                'id' => $new_order_id,
                'customer_name' => $customer_name,
                'phone' => $phone,
                'items' => $_SESSION['cart'],
                'total_amount' => (int)$total_amount,
                'payment_method' => $payment_method,
                'status' => 'Mới',
                'created_at' => date('Y-m-d H:i:s')
            ];
            saveOrders($orders);
            unset($_SESSION['cart']);
            ?>
            <div style="background:#fff; max-width:600px; margin:50px auto; padding:40px; text-align:center; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
                <i class="fa-solid fa-circle-check" style="color: #28a745; font-size: 70px; margin-bottom: 20px;"></i>
                <h2 style="color: #28a745; margin-top:0; font-size: 28px;">Đặt hàng thành công!</h2>
                <p style="font-size: 16px; margin-bottom: 15px;">Cảm ơn anh/chị <b><?=htmlspecialchars($customer_name)?></b> đã tin tưởng và mua sắm.</p>
                
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: left;">
                    <div style="margin-bottom: 10px;"><b>Số điện thoại:</b> <?=htmlspecialchars($phone)?></div>
                    <div style="margin-bottom: 10px;"><b>Tổng tiền thanh toán:</b> <span style="color: var(--price-red); font-weight: bold; font-size: 18px;"><?=number_format($total_amount,0,',','.')?>₫</span></div>
                    <div style="color: var(--muted); font-size: 14px;"><i>* Nhân viên của chúng tôi sẽ liên hệ trong ít phút để xác nhận đơn.</i></div>
                </div>

                <a href="<?=BASE_URL?>/" class="btn" style="padding: 12px 30px; font-size: 16px; display: inline-block;">Tiếp tục mua sắm</a>
                <a href="<?=BASE_URL?>/pages/profile.php" class="btn btn-outline" style="padding: 12px 30px; font-size: 16px; display: inline-block; margin-left: 10px;">Xem đơn hàng</a>
            </div>
            <?php
        }
    }
} else {
    // Hiển thị form checkout
    $cart = $_SESSION['cart'] ?? [];
    $total = 0;
    foreach ($cart as $id => $qty) {
        $product = getProductById($id);
        if ($product) {
            $total += $product['price'] * $qty;
        }
    }
    ?>
    <div class="container">
        <h1>Thanh toán</h1>
        <div style="display: flex; gap: 20px;">
            <div style="flex: 2;">
                <div style="background: #fff; padding: 20px; border-radius: var(--radius);">
                    <h3>Thông tin giao hàng</h3>
                    <form method="POST">
                        <div style="margin-bottom: 15px;">
                            <label>Họ tên:</label>
                            <input type="text" name="customer_name" value="<?=htmlspecialchars($_SESSION['user_name'] ?? $_COOKIE['user_name'])?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label>Số điện thoại:</label>
                            <input type="text" name="phone" value="<?=htmlspecialchars($_COOKIE['user_phone'])?>" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>
                        <div style="margin-bottom: 15px;">
                            <label>Phương thức thanh toán:</label><br>
                            <input type="radio" name="payment_method" value="cod" checked> Thanh toán khi nhận hàng<br>
                            <input type="radio" name="payment_method" value="online"> Thanh toán online qua app ngân hàng
                        </div>
                        <input type="hidden" name="total_amount" value="<?=$total?>">
                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px;">Đặt hàng</button>
                    </form>
                </div>
            </div>
            <div style="flex: 1;">
                <div style="background: #fff; padding: 20px; border-radius: var(--radius);">
                    <h3>Đơn hàng</h3>
                    <?php foreach ($cart as $id => $qty): 
                        $product = getProductById($id);
                        if (!$product) continue;
                    ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <span><?=$product['name']?> x<?=$qty?></span>
                            <span><?=number_format($product['price'] * $qty, 0, ',', '.')?>đ</span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div style="display: flex; justify-content: space-between; font-weight: bold;">
                        <span>Tổng cộng:</span>
                        <span style="color: var(--price-red);"><?=number_format($total, 0, ',', '.')?>đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

include __DIR__ . '/../includes/footer.php';
?>
