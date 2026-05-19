<?php
session_start();
error_reporting(0);
ini_set('display_errors', 0);

define('ADMIN_USER', 'Peek');
define('ADMIN_PASS', '122136');
define('BASE_PATH', __DIR__ . '/..');
define('DB_PATH', BASE_PATH . '/db');
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('SITE_URL', 'http://localhost/NovaDeri');

date_default_timezone_set('Europe/Istanbul');
