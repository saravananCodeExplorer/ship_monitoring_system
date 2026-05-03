<?php
session_start();

// Define pages that don't require login
$public_pages = ['login.php', 'index.php'];
$current_page = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['username']) && !in_array($current_page, $public_pages)) {
    header("Location: /ship/ship_monitoring_system/php/login.php");
    exit();
}
?>
