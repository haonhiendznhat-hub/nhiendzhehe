<?php
require_once __DIR__ . '/../includes/config.php';

if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    redirect('/pages/login.php');
}

require_once __DIR__ . '/../crud/db.php';

// Lấy đơn hàng của user
$user_phone = $_COOKIE['user_phone'] ?? '';
$all_orders = loadOrders();
$orders = array_filter($all_orders, function($o) use ($user_phone) {
    return $o['phone'] === $user_phone;
});

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1 style="margin-bottom: 20px;">Hồ sơ cá nhân</h1>
    
    <div class="profile-info" style="background: #fff; padding: 20px; border-radius: var(--radius); margin-bottom: 20px;">
        <h3>Thông tin tài khoản</h3>
        <p><strong>Họ tên:</strong> <?=htmlspecialchars($_COOKIE['user_name'] ?? '')?></p>
        <p><strong>Số điện thoại:</strong> <?=htmlspecialchars($_COOKIE['user_phone'] ?? '')?></p>
        <a href="<?=BASE_URL?>/pages/change_password.php" class="btn btn-primary">Đổi mật khẩu</a>
    </div>
    
    <div class="order-history" style="background: #fff; padding: 20px; border-radius: var(--radius);">
        <h3>Lịch sử đơn hàng</h3>
        <?php if (empty($orders)): ?>
            <p>Bạn chưa có đơn hàng nào.</p>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 10px; border: 1px solid #dee2e6;">ID</th>
                        <th style="padding: 10px; border: 1px solid #dee2e6;">Tổng tiền</th>
                        <th style="padding: 10px; border: 1px solid #dee2e6;">Trạng thái</th>
                        <th style="padding: 10px; border: 1px solid #dee2e6;">Ngày đặt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td style="padding: 10px; border: 1px solid #dee2e6;"><?=$order['id']?></td>
                            <td style="padding: 10px; border: 1px solid #dee2e6;"><?=number_format($order['total_amount'], 0, ',', '.')?>đ</td>
                            <td style="padding: 10px; border: 1px solid #dee2e6;"><?=$order['status']?></td>
                            <td style="padding: 10px; border: 1px solid #dee2e6;"><?=$order['created_at']?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>