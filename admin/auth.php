<?php
require_once __DIR__ . '/../config/config.php';

// Check if user is logged in
function check_auth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: ' . BASE_URL . 'admin/login.php');
        exit;
    }
}
?>
