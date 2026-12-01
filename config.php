<?php
// ============================================
// DATABASE CONFIGURATION
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'adz_website_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// ============================================
// SITE CONFIGURATION
// ============================================

define('SITE_NAME', 'MY WEBSITE');
define('SITE_OWNER', 'Adzmeirah Calim Sailila');
define('SITE_URL', 'http://localhost/adz-website');
// ============================================
// SESSION START (for login)
// ============================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>