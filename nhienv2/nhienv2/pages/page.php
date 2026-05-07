<?php
if (session_status() === PHP_SESSION_NONE) session_start();
include __DIR__ . '/../includes/header.php';

$title = isset($_GET['title']) ? htmlspecialchars($_GET['title']) : 'Trang thông tin';
?>

<div class="container" style="min-height: 50vh; padding: 40px 0; display: flex; align-items: center; justify-content: center;">
    <div style="background: #fff; border-radius: var(--radius-lg, 16px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 50px; text-align: center; max-width: 600px; width: 100%;">
        <h1 style="color: var(--brand); margin-bottom: 20px; font-size: 28px;"><?=$title?></h1>
        <i class="fa-solid fa-person-digging" style="font-size: 60px; color: #ccc; margin-bottom: 20px;"></i>
        <p style="font-size: 18px; color: var(--text-main); margin-bottom: 10px;">
            Trang <b><?=$title?></b> hiện đang trong quá trình nâng cấp và hoàn thiện dữ liệu.
        </p>
        <p style="color: var(--muted); margin-bottom: 30px; font-size: 15px;">
            Chúng tôi đang nỗ lực cập nhật thông tin sớm nhất để phục vụ bạn. Xin lỗi vì sự bất tiện này. Quý khách vui lòng quay lại sau nhé!
        </p>
        <a href="<?=BASE_URL?>/" class="btn" style="padding: 12px 30px; font-size: 16px; border-radius: 8px;">Quay lại trang chủ</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
