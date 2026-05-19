<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$categories = json_read('categories.json');

usort($categories, function($a, $b) {
    return ($a['sort_order'] ?? 0) - ($b['sort_order'] ?? 0);
});

json_response($categories);
