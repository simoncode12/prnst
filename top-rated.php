<?php
// FILE: top-rated.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

$page_title = 'Top Rated Videos';
require_once __DIR__ . '/templates/header.php';

?>

<h2 class="text-white border-bottom border-danger border-2 pb-2 mb-4">
    <i class="bi bi-star-fill me-2 text-warning"></i>Top Rated Videos
</h2>

<?php
// Ambil pengaturan jumlah video per halaman dari database
$videos_per_page = (int) get_setting('videos_per_page', 24);

// Siapkan query untuk mengambil video berdasarkan rating tertinggi,
// lalu berdasarkan views terbanyak jika ratingnya sama.
$query = "SELECT * FROM videos ORDER BY rating DESC, views DESC";

// Panggil fungsi paginate untuk membagi hasil ke beberapa halaman
$pagination = paginate($pdo, $query, [], $videos_per_page);

$videos = $pagination['results'];
$pagination_html = $pagination['pagination_html'];

if (count($videos) > 0) {
    // Tampilkan grid video
    echo '<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">';
    foreach ($videos as $video) {
        // Gunakan template item video yang sudah ada
        include 'templates/video_item.php';
    }
    echo '</div>';

    // Tampilkan navigasi halaman
    echo '<div class="mt-4">' . $pagination_html . '</div>';
} else {
    // Tampilkan pesan jika tidak ada video
    echo '<div class="alert alert-warning">No videos found.</div>';
}

require_once __DIR__ . '/templates/footer.php';
?>