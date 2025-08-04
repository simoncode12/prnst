<?php
// /admin/auth_check.php

// Panggil config jika belum terpanggil (memastikan session dimulai)
if (session_status() === PHP_SESSION_NONE) {
    require_once '../app/config.php';
}

// Jika session admin tidak ada, tendang ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}
?>