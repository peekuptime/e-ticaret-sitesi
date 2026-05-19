<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

function isAdmin() {
    if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
        if (isset($_SESSION['admin_ip']) && $_SESSION['admin_ip'] === $_SERVER['REMOTE_ADDR']) {
            if (isset($_SESSION['admin_ua']) && $_SESSION['admin_ua'] === $_SERVER['HTTP_USER_AGENT']) {
                return true;
            }
        }
    }
    return false;
}

function requireAdmin() {
    if (!isAdmin()) {
        redirect('index.php');
    }
}
