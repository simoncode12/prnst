<?php
// FILE: ajax_shorts_grid.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = (int) get_setting('videos_per_page', 12); // Gunakan pengaturan dari admin
$offset = ($page - 1) * $limit;

// Ambil video secara acak
$stmt = $pdo->prepare("SELECT * FROM videos ORDER BY RAND() LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$videos = $stmt->fetchAll();

// Render setiap video menggunakan template grid standar
foreach ($videos as $video) {
    include 'templates/video_item.php';
}