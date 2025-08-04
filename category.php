<?php
// FILE: category.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// Ambil slug kategori dari URL
$category_slug = $_GET['name'] ?? '';
if (empty($category_slug)) {
    header("Location: " . SITE_URL);
    exit();
}

// Ubah slug kembali menjadi format nama kategori yang lebih umum untuk judul
$page_title = ucwords(str_replace('-', ' ', $category_slug));

require_once __DIR__ . '/templates/header.php';

?>

<h2 class="text-white border-bottom border-danger border-2 pb-2 mb-4">
    Videos in Category: <?= htmlspecialchars($page_title) ?>
</h2>

<?php
// Ambil pengaturan jumlah video per halaman dari database
$videos_per_page = (int) get_setting('videos_per_page', 24);

// Siapkan query dan parameter menggunakan GAYA BERNAMA
$query = "SELECT * FROM videos WHERE categories LIKE :category_name ORDER BY date_added DESC";

// Pencarian menggunakan LIKE harus menyertakan nama kategori asli, bukan slug
$params = [':category_name' => '%' . $page_title . '%'];


// Panggil fungsi paginate yang akan menambahkan LIMIT dan OFFSET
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
    echo '<div class="alert alert-warning">No videos found in this category.</div>';
}

require_once __DIR__ . '/templates/footer.php';
?>
