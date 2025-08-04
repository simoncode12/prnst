<?php
// FILE: model.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// Ambil slug model dari URL
$model_slug = $_GET['name'] ?? '';
if (empty($model_slug)) {
    header("Location: " . SITE_URL);
    exit();
}

// Ubah slug kembali menjadi nama asli untuk judul dan pencarian
$model_name = ucwords(str_replace('-', ' ', $model_slug));
$page_title = 'Videos Starring ' . htmlspecialchars($model_name);

require_once __DIR__ . '/templates/header.php';

?>

<h2 class="text-white border-bottom border-danger border-2 pb-2 mb-4">
    <i class="bi bi-person-video2 me-2"></i>Videos Starring: <?= htmlspecialchars($model_name) ?>
</h2>

<?php
// Ambil pengaturan jumlah video per halaman dari database
$videos_per_page = (int) get_setting('videos_per_page', 24);

// Siapkan query untuk mencari video berdasarkan nama model
$query = "SELECT * FROM videos WHERE models LIKE :model_name ORDER BY date_added DESC";
$params = [':model_name' => '%' . $model_name . '%'];

// Panggil fungsi paginate
$pagination = paginate($pdo, $query, $params, $videos_per_page);

$videos = $pagination['results'];
$pagination_html = $pagination['pagination_html'];

if (count($videos) > 0) {
    echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">';
    foreach ($videos as $video) {
        include 'templates/video_item.php';
    }
    echo '</div>';

    echo '<div class="mt-4">' . $pagination_html . '</div>';
} else {
    echo '<div class="alert alert-warning">No videos found for this model.</div>';
}

require_once __DIR__ . '/templates/footer.php';
?>