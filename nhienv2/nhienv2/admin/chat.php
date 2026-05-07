<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../crud/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message']) && isset($_POST['receiver'])) {
    $all_msgs = loadMessages();
    $all_msgs[] = [
        'sender' => 'admin',
        'receiver' => $_POST['receiver'],
        'message' => $_POST['message'],
        'created_at' => date('Y-m-d H:i:s')
    ];
    saveMessages($all_msgs);
    header("Location: chat.php?user=" . urlencode($_POST['receiver']));
    exit;
}

$all_msgs = loadMessages();
$users = [];
foreach ($all_msgs as $m) {
    if ($m['sender'] !== 'admin' && !in_array($m['sender'], $users)) {
        $users[] = $m['sender'];
    }
    if ($m['receiver'] !== 'admin' && !in_array($m['receiver'], $users)) {
        $users[] = $m['receiver'];
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Quản lý tin nhắn</h1>
    <div style="display: flex; gap: 20px;">
        <div style="flex: 1;">
            <h3>Khách hàng</h3>
            <ul>
                <?php foreach ($users as $user): if($user === 'admin') continue; ?>
                    <li><a href="?user=<?=urlencode($user)?>"><?=$user?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div style="flex: 2;">
            <?php if (isset($_GET['user'])): $selected_user = $_GET['user']; ?>
                <h3>Chat với <?=$selected_user?></h3>
                <div id="chat-messages" style="height: 300px; overflow-y: auto; border: 1px solid #eee; padding: 10px; margin-bottom: 20px;">
                    <?php
                    $messages = array_filter($all_msgs, function($m) use ($selected_user) {
                        return ($m['sender'] === $selected_user && $m['receiver'] === 'admin') || 
                               ($m['sender'] === 'admin' && $m['receiver'] === $selected_user);
                    });
                    foreach ($messages as $msg):
                    ?>
                        <div style="margin-bottom: 10px; <?= $msg['sender'] === 'admin' ? 'text-align: right;' : '' ?>">
                            <strong><?=$msg['sender']?>:</strong> <?=htmlspecialchars($msg['message'])?>
                            <small style="color: #666;"><?=$msg['created_at']?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
                <form method="POST">
                    <input type="hidden" name="receiver" value="<?=$selected_user?>">
                    <div style="display: flex;">
                        <input type="text" name="message" placeholder="Nhập tin nhắn..." style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>
                        <button type="submit" class="btn btn-primary" style="margin-left: 10px;">Gửi</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>