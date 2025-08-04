<?php
// FILE: index.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

$page_title = 'Home - ' . get_setting('site_title');
require_once __DIR__ . '/templates/header.php';

// Ambil pengaturan jumlah video per halaman dari database
$videos_per_page = (int) get_setting('videos_per_page', 24);

// Ambil video terbaru dengan paginasi
$latest_videos_data = paginate($pdo, "SELECT * FROM videos ORDER BY date_added DESC", [], $videos_per_page);
$latest_videos = $latest_videos_data['results'];
$pagination_html = $latest_videos_data['pagination_html'];

// Ambil video trending (tanpa paginasi, hanya beberapa)
$trending_stmt = $pdo->query("SELECT * FROM videos ORDER BY views DESC LIMIT 6");
$trending_videos = $trending_stmt->fetchAll();

// Ambil video rating tertinggi (tanpa paginasi, hanya beberapa)
$top_rated_stmt = $pdo->query("SELECT * FROM videos ORDER BY rating DESC, views DESC LIMIT 6");
$top_rated_videos = $top_rated_stmt->fetchAll();
?>

<?= get_setting('ad_banner_home') ?>

<h3 class="text-white border-bottom border-danger border-2 pb-2 mb-3 mt-4">🔥 Trending Videos</h3>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-6 g-3 mb-5">
    <?php foreach ($trending_videos as $video): ?>
        <?php include 'templates/video_item.php'; ?>
    <?php endforeach; ?>
</div>

<h3 class="text-white border-bottom border-danger border-2 pb-2 mb-3">⭐ Top Rated</h3>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-6 g-3 mb-5">
    <?php foreach ($top_rated_videos as $video): ?>
        <?php include 'templates/video_item.php'; ?>
    <?php endforeach; ?>
</div>

<h3 class="text-white border-bottom border-danger border-2 pb-2 mb-3">🚀 Latest Videos</h3>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
    <?php foreach ($latest_videos as $video): ?>
        <?php include 'templates/video_item.php'; ?>
    <?php endforeach; ?>
</div>

<div class="mt-4">
    <?= $pagination_html ?>
</div>


<?php require_once __DIR__ . '/templates/footer.php'; ?>
