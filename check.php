<?php
require_once __DIR__ . '/../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Kung hindi naka-login, ipapadala siya sa login page
    header('Location: ' . SITE_URL . '/auth/login.php');
    exit();
}
?>