<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Geçersiz istek'], 405);
}

requireAdmin();

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['csrf_token']) || !csrf_verify($input['csrf_token'])) {
    json_response(['error' => 'CSRF doğrulaması başarısız.'], 403);
}

$order_id = intval($input['order_id'] ?? 0);
$new_status = $input['status'] ?? '';
$tracking_code = trim($input['tracking_code'] ?? '');
$tracking_link = trim($input['tracking_link'] ?? '');

if ($order_id < 1 || !in_array($new_status, ['Beklemede', 'Kargolandı'])) {
    json_response(['error' => 'Geçersiz sipariş ID veya durum.'], 400);
}

$orders = json_read('orders.json');
$updated = false;

foreach ($orders as &$o) {
    if ($o['id'] === $order_id) {
        $o['status'] = $new_status;
        if (!empty($tracking_code)) $o['tracking_code'] = $tracking_code;
        if (!empty($tracking_link)) $o['tracking_link'] = $tracking_link;
        $updated = true;
        break;
    }
}

if (!$updated) {
    json_response(['error' => 'Sipariş bulunamadı.'], 404);
}

json_write('orders.json', $orders);

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

json_response(['success' => true, 'message' => 'Sipariş durumu güncellendi.']);
