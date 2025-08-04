<?php
// We must start the session to be able to clear it
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Unset all of the session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Get the site URL from config to ensure correct redirection
require_once __DIR__ . '/../app/config.php';
header('Location: ' . SITE_URL . '/admin/index.php');
exit;
