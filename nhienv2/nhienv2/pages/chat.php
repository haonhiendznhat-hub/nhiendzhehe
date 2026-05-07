<?php
require_once __DIR__ . '/../includes/config.php';
if (!isset($_SESSION['user_logged_in']) || !$_SESSION['user_logged_in']) {
    redirect('/pages/login.php');
}
require_once __DIR__ . '/../crud/db.php';

$user_name = $_SESSION['user_name'] ?? $_COOKIE['user_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $all_msgs = loadMessages();
    $all_msgs[] = [
        'sender' => $user_name,
        'receiver' => 'admin',
        'message' => $_POST['message'],
        'created_at' => date('Y-m-d H:i:s')
    ];
    saveMessages($all_msgs);
    header("Location: chat.php");
    exit;
}

$all_msgs = loadMessages();
$messages = array_filter($all_msgs, function($m) use ($user_name) {
    return ($m['sender'] === $user_name && $m['receiver'] === 'admin') || 
           ($m['sender'] === 'admin' && $m['receiver'] === $user_name);
});

include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <h1>Nhắn tin với chúng tôi</h1>
    <div style="background: #fff; padding: 20px; border-radius: var(--radius); max-width: 800px; margin: 0 auto;">
        <div id="chat-messages" style="height: 400px; overflow-y: auto; border: 1px solid #eee; padding: 10px; margin-bottom: 20px;">
            <?php foreach ($messages as $msg): ?>
                <div style="margin-bottom: 10px; <?= $msg['sender'] === $user_name ? 'text-align: right;' : '' ?>">
                    <strong><?=$msg['sender']?>:</strong> <?=htmlspecialchars($msg['message'])?>
                    <small style="color: #666;"><?=$msg['created_at']?></small>
                </div>
            <?php endforeach; ?>
        </div>
        <form method="POST">
            <div style="display: flex;">
                <input type="text" name="message" placeholder="Nhập tin nhắn..." style="flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" required>
                <button type="submit" class="btn btn-primary" style="margin-left: 10px;">Gửi</button>
            </div>
        </form>
    </div>
</div>

<script>
setInterval(() => {
    fetch('chat_ajax.php')
        .then(res => res.json())
        .then(data => {
            const chat = document.getElementById('chat-messages');
            chat.innerHTML = data.messages;
            chat.scrollTop = chat.scrollHeight;
        });
}, 2000);
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>