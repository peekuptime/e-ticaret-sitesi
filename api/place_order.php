<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Geçersiz istek'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['csrf_token']) || !csrf_verify($input['csrf_token'])) {
    json_response(['error' => 'CSRF doğrulaması başarısız.'], 403);
}

$name = trim($input['name'] ?? '');
$phone = trim($input['phone'] ?? '');
$email = trim($input['email'] ?? '');
$address = trim($input['address'] ?? '');
$note = trim($input['note'] ?? '');
$items = $input['items'] ?? [];

if (empty($name) || empty($phone) || empty($address)) {
    json_response(['error' => 'Ad, telefon ve adres alanları zorunludur.'], 400);
}

if (empty($items)) {
    json_response(['error' => 'Sepetiniz boş.'], 400);
}

$orders = json_read('orders.json');

$newId = 1;
if (!empty($orders)) {
    $newId = max(array_column($orders, 'id')) + 1;
}

$trackingCode = 'ND' . date('Ymd') . str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);

$order = [
    'id' => $newId,
    'tracking_code' => $trackingCode,
    'tracking_link' => '',
    'items' => $items,
    'customer' => [
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'address' => $address,
        'note' => $note
    ],
    'total' => array_sum(array_map(function($item) {
        return $item['price'] * $item['quantity'];
    }, $items)),
    'status' => 'Beklemede',
    'date' => date('Y-m-d H:i:s')
];

$orders[] = $order;
json_write('orders.json', $orders);

$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

json_response([
    'success' => true,
    'message' => 'Siparişiniz başarıyla alındı!',
    'order_id' => $newId
]);
