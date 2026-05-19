<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Geçersiz istek'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
} else {
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
}

if ($username === ADMIN_USER && $password === ADMIN_PASS) {
    session_regenerate_id(true);
    $_SESSION['admin_logged'] = true;
    $_SESSION['admin_ip'] = $_SERVER['REMOTE_ADDR'];
    $_SESSION['admin_ua'] = $_SERVER['HTTP_USER_AGENT'];

    json_response(['success' => true, 'message' => 'Giriş başarılı.']);
} else {
    json_response(['error' => 'Kullanıcı adı veya şifre hatalı.'], 401);
}
