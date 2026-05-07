<?php
$data_file = __DIR__ . '/data.json';
if (!file_exists($data_file)) {
    file_put_contents($data_file, '[]');
}

$json_data = file_get_contents($data_file);
$products = json_decode($json_data, true) ?: [];

// Helper functions for easy CRUD
function saveProducts($products) {
    global $data_file;
    file_put_contents($data_file, json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function getProductById($id) {
    global $products;
    foreach ($products as $p) {
        if ($p['id'] == $id) return $p;
    }
    return null;
}

// Orders Management
$orders_file = __DIR__ . '/orders.json';
if (!file_exists($orders_file)) {
    file_put_contents($orders_file, '[]');
}

function loadOrders() {
    global $orders_file;
    $data = file_get_contents($orders_file);
    return json_decode($data, true) ?: [];
}

function saveOrders($orders) {
    global $orders_file;
    file_put_contents($orders_file, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Messages Management
$messages_file = __DIR__ . '/messages.json';
if (!file_exists($messages_file)) {
    file_put_contents($messages_file, '[]');
}

function loadMessages() {
    global $messages_file;
    $data = file_get_contents($messages_file);
    return json_decode($data, true) ?: [];
}

function saveMessages($messages) {
    global $messages_file;
    file_put_contents($messages_file, json_encode($messages, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Users Management
$users_file = __DIR__ . '/users.json';
if (!file_exists($users_file)) {
    file_put_contents($users_file, '[]');
}

function loadUsers() {
    global $users_file;
    $data = file_get_contents($users_file);
    return json_decode($data, true) ?: [];
}

function saveUsers($users) {
    global $users_file;
    file_put_contents($users_file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
?>
