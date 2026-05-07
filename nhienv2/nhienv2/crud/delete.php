<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    foreach ($products as $key => $p) {
        if ($p['id'] == $id) {
            unset($products[$key]);
            break;
        }
    }
    // Reindex array
    $products = array_values($products);
    saveProducts($products);
}

header('Location: ' . BASE_URL . '/admin/product_manage.php');
exit;
?>
