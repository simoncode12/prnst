<?php
require_once __DIR__ . '/../../app/config.php';

// Security Check: Redirect to login if not logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ' . SITE_URL . '/admin/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Admin Panel' ?> - <?= htmlspecialchars(get_setting('site_title')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex">
    <div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
        <a href="<?= SITE_URL ?>/admin/dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <span class="fs-4">Admin Panel</span>
        </a>
        <hr>
        <ul class="nav nav-pills flex-column mb-auto">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '') ?>">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="import.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) == 'import.php' ? 'active' : '') ?>">
                    <i class="bi bi-cloud-arrow-down-fill"></i> Import Videos
                </a>
            </li>
            <li>
                <a href="manage_videos.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) == 'manage_videos.php' ? 'active' : '') ?>">
                    <i class="bi bi-film"></i> Manage Videos
                </a>
            </li>
            <li>
                <a href="ads.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) == 'ads.php' ? 'active' : '') ?>">
                    <i class="bi bi-cash-coin"></i> Manage Ads
                </a>
            </li>
            <li>
                <a href="settings.php" class="nav-link text-white <?= (basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : '') ?>">
                    <i class="bi bi-gear-fill"></i> General Settings
                </a>
            </li>
        </ul>
        <hr>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <strong>admin</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="<?= SITE_URL ?>" target="_blank">View Site</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
            </ul>
        </div>
    </div>
    <div class="container-fluid p-4">
