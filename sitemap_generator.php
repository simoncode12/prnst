<?php
require_once 'app/config.php';

header("Content-Type: application/xml; charset=utf-8");
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// URL Halaman Utama
echo '  <url>' . "\n";
echo '    <loc>' . SITE_URL . '</loc>' . "\n";
echo '    <priority>1.0</priority>' . "\n";
echo '  </url>' . "\n";

// URL Semua Video
$stmt = $pdo->query("SELECT slug, date_added FROM videos ORDER BY id DESC");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $video_url = SITE_URL . '/video/' . htmlspecialchars($row['slug']);
    $last_mod = date('Y-m-d', strtotime($row['date_added']));
    
    echo '  <url>' . "\n";
    echo '    <loc>' . $video_url . '</loc>' . "\n";
    echo '    <lastmod>' . $last_mod . '</lastmod>' . "\n";
    echo '    <priority>0.8</priority>' . "\n";
    echo '  </url>' . "\n";
}

// Anda bisa menambahkan URL kategori di sini juga nanti

echo '</urlset>';