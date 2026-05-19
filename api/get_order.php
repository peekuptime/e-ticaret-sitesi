<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$order_id = intval($_GET['order_id'] ?? 0);
if ($order_id < 1) {
    json_response(['error' => 'Geçersiz sipariş ID.'], 400);
}

$orders = json_read('orders.json');
foreach ($orders as $o) {
    if ($o['id'] === $order_id) {
        json_response($o);
    }
}

json_response(['error' => 'Sipariş bulunamadı.'], 404);
