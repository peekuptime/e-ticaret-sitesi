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

$id = intval($input['id'] ?? 0);
if ($id < 1) {
    json_response(['error' => 'Geçersiz ürün ID.'], 400);
}

$products = json_read('products.json');
$found = false;

foreach ($products as $k => $p) {
    if ($p['id'] === $id) {
        $imagePath = BASE_PATH . '/' . $p['image'];
        if (file_exists($imagePath) && is_file($imagePath)) {
            @unlink($imagePath);
        }
        array_splice($products, $k, 1);
        $found = true;
        break;
    }
}

if (!$found) {
    json_response(['error' => 'Ürün bulunamadı.'], 404);
}

json_write('products.json', $products);
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

json_response(['success' => true, 'message' => 'Ürün silindi.']);
