<?php require_once __DIR__ . '/../app/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? get_setting('site_title')) ?></title>
    <meta name="description" content="<?= htmlspecialchars($page_description ?? get_setting('site_description')) ?>">
    <?= get_setting('webmaster_meta_tag') ?>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
    <link rel="icon" href="<?= htmlspecialchars(get_setting('favicon_url')) ?>" type="image/x-icon">
    
    <script src="https://content.jwplatform.com/libraries/IDzF9Zmk.js"></script>
    <script type="text/javascript">jwplayer.key = "Rj7tDuYSCqZdNKNAqsjWoMDBdHhp1THggDFOUhr0Zj8=";</script>

    <?= get_setting('ga_tracking_id') ? "<script async src=\"https://www.googletagmanager.com/gtag/js?id=".get_setting('ga_tracking_id')."\"></script><script>window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js', new Date());gtag('config', '".get_setting('ga_tracking_id')."');</script>" : "" ?>

    <style>
        :root {
            --title-color-light: <?= htmlspecialchars(get_setting('title_color_light_mode', '#212529')) ?>;
            --accent-color: <?= htmlspecialchars(get_setting('theme_accent_color', '#dc3545')) ?>;
        }
        /* Terapkan warna judul */
        .video-main-title {
            color: var(--title-color-light);
        }
        body.dark-mode .video-main-title {
            color: #f8f9fa; /* Warna putih default untuk dark mode */
        }

        /* Terapkan warna aksen tema */
        .btn-danger, 
        .border-danger {
            background-color: var(--accent-color);
            border-color: var(--accent-color) !important;
        }
        .btn-danger:hover {
            opacity: 0.9;
            background-color: var(--accent-color);
        }
        
        /* CSS Kustom dari Admin Panel */
        <?= get_setting('custom_css') ?>
    </style>
</head>
<body class="bg-light-subtle" data-trailers-enabled="<?= htmlspecialchars(get_setting('enable_hover_trailer', '1')) ?>">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= SITE_URL ?>">
            <img src="<?= htmlspecialchars(get_setting('logo_url')) ?>" alt="Logo" style="height: 30px;">
            
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/trending">Trending</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/top-rated">Top Rated</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/categories">All Categories</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/shorts.php">Shorts</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>/favorites">My Favorites</a></li>
            </ul>
            <form class="d-flex" action="<?= SITE_URL ?>/search.php" method="get">
                <input class="form-control me-2" type="search" name="q" placeholder="Search videos..." required>
                <button class="btn btn-danger" type="submit">Search</button>
            </form>
            <button id="darkModeToggle" class="btn btn-outline-light ms-2"><i class="bi bi-moon-stars-fill"></i></button>
        </div>
    </div>
</nav>

<main class="container-fluid mt-4">
