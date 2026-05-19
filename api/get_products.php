<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$products = json_read('products.json');
$settings = settings_get();

$currency = $settings['currency'] ?? '₺';

$data = [];
foreach ($products as $p) {
    $data[] = [
        'id' => $p['id'],
        'name' => $p['name'],
        'price' => $p['price'],
        'price_formatted' => $currency . number_format($p['price'], 2, ',', '.'),
        'image' => $p['image'],
        'description' => $p['description']
    ];
}

json_response($data);
