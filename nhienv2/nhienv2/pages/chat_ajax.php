<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../crud/db.php';

$user_name = $_SESSION['user_name'] ?? $_COOKIE['user_name'];

$all_msgs = loadMessages();
$messages = array_filter($all_msgs, function($m) use ($user_name) {
    return ($m['sender'] === $user_name && $m['receiver'] === 'admin') || 
           ($m['sender'] === 'admin' && $m['receiver'] === $user_name);
});

$output = '';
foreach ($messages as $msg) {
    $align = $msg['sender'] === $user_name ? 'text-align: right;' : '';
    $output .= "<div style='margin-bottom: 10px; $align'>
        <strong>{$msg['sender']}:</strong> " . htmlspecialchars($msg['message']) . "
        <small style='color: #666;'>{$msg['created_at']}</small>
    </div>";
}

echo json_encode(['messages' => $output]);
?>