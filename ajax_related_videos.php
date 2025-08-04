<?php
require_once __DIR__ . '/app/config.php';

// --- Parameters ---
$current_video_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$category = isset($_GET['category']) ? $_GET['category'] : '';
$offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
$limit = 8; // How many videos to load per click

if ($current_video_id === 0 || empty($category)) {
    exit(); // Exit if parameters are missing
}

// --- Fetch from DB ---
$stmt = $pdo->prepare(
    "SELECT * FROM videos 
    WHERE categories LIKE :category 
    AND id != :id 
    ORDER BY date_added DESC
    LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':category', '%' . $category . '%', PDO::PARAM_STR);
$stmt->bindValue(':id', $current_video_id, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$related_videos = $stmt->fetchAll();

// --- Render and Output HTML ---
if ($related_videos) {
    foreach ($related_videos as $rel_video) {
        // Use the reusable template part
        include 'templates/related_video_item.php';
    }
} else {
    // No more videos found
    http_response_code(204); // 204 No Content
}