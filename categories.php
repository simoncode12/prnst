<?php
// FILE: categories.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

$page_title = 'Browse All Categories';
require_once __DIR__ . '/templates/header.php';

// --- Logika untuk Mengambil Semua Kategori Unik ---
$all_categories_str = $pdo->query("SELECT GROUP_CONCAT(categories) FROM videos")->fetchColumn();
$all_categories_raw = explode(',', $all_categories_str);

$all_categories_clean = [];
foreach ($all_categories_raw as $cat) {
    $trimmed_cat = trim($cat);
    if (!empty($trimmed_cat)) {
        $all_categories_clean[] = $trimmed_cat;
    }
}

// Buat unik dan urutkan berdasarkan abjad
$unique_categories = array_unique($all_categories_clean);
sort($unique_categories);
// --- Akhir Logika ---

?>

<h2 class="text-white border-bottom border-danger border-2 pb-2 mb-4">
    <i class="bi bi-tags-fill me-2"></i>Browse All Categories
</h2>

<?php if (count($unique_categories) > 0): ?>
    <div class="list-group list-group-flush">
        <div class="row">
            <?php 
            // Bagi daftar menjadi 4 kolom
            $items_per_column = ceil(count($unique_categories) / 4);
            $columns = array_chunk($unique_categories, $items_per_column);
            ?>
            <?php foreach ($columns as $column): ?>
                <div class="col-md-3">
                    <?php foreach ($column as $category): ?>
                        <a href="<?= SITE_URL ?>/category/<?= slugify($category) ?>" class="list-group-item list-group-item-action bg-dark text-white-50 border-secondary">
                            <?= htmlspecialchars($category) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-warning">No categories found.</div>
<?php endif; ?>

<?php
require_once __DIR__ . '/templates/footer.php';
?>