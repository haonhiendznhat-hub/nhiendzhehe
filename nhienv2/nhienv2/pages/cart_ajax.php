<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
    if(!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = 0;
    }
    $_SESSION['cart'][$id]++;
    echo json_encode(['status' => 'ok', 'count' => array_sum($_SESSION['cart'])]);
    exit;
}

if ($action === 'update') {
    if ($qty > 0) {
        $_SESSION['cart'][$id] = $qty;
    } else {
        unset($_SESSION['cart'][$id]);
    }
    // Cannot auto recalc total nicely without db here if we want full payload,
    // so we just return ok, then frontend reloads or recalculates.
    echo json_encode(['status' => 'ok', 'count' => array_sum($_SESSION['cart'])]);
    exit;
}

echo json_encode(['status' => 'error']);
exit;
?>
