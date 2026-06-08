<?php
/**
 * Configuration file for Blog Management System
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database Configuration
define('DB_TYPE', 'mysql'); // Using MySQL for live server
define('DB_HOST', 'sql202.infinityfree.com');
define('DB_NAME', 'if0_42085715_jobyaari');
define('DB_USER', 'if0_42085715');
define('DB_PASS', '3tiRaf5Q5d0eW'); // ← Replace with your InfinityFree account password

// Paths & URLs
define('BASE_URL', '/'); // Adjust based on your local web server path if needed
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', '/uploads/');

// Create upload directory if it doesn't exist
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
?>
