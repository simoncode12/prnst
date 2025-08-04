<?php
$page_title = 'Import Videos';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../app/functions.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feed_url'], $_POST['feed_type'])) {
    $feed_url = filter_var($_POST['feed_url'], FILTER_VALIDATE_URL);
    $feed_type = $_POST['feed_type'];

    if (!$feed_url) {
        $message = "Invalid URL provided.";
        $message_type = "danger";
    } else {
        try {
            $context = stream_context_create(['http' => ['timeout' => 120]]);
            $feed_content = @file_get_contents($feed_url, false, $context);
            if ($feed_content === false) throw new Exception("Could not fetch content from URL.");

            $lines = explode("\n", $feed_content);
            $imported_count = 0;
            $skipped_count = 0;

            $stmt = $pdo->prepare("INSERT INTO videos (title, slug, video_url, thumbnail_url, description, duration, models, categories, views, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            // --- PERUBAHAN DI SINI: Cek berdasarkan SLUG, bukan TITLE ---
            $check_stmt = $pdo->prepare("SELECT id FROM videos WHERE slug = ?");
            
            $min_views = (int)get_setting('fake_views_min');
            $max_views = (int)get_setting('fake_views_max');
            $min_rate = (float)get_setting('fake_rate_min');
            $max_rate = (float)get_setting('fake_rate_max');

            foreach ($lines as $line_num => $line) {
                if ($line_num === 0 && $feed_type === 'avrevenue') continue; // Lewati baris header untuk AVRevenue
                if (empty(trim($line))) continue;

                $parts = str_getcsv($line, '|');
                $title = $video_url = $thumbnail = $description = $duration = $models = $categories = '';

                switch ($feed_type) {
                    case 'avrevenue':
                        if (count($parts) < 14) { $skipped_count++; continue 2; }
                        $title       = trim($parts[3]);
                        $description = trim($parts[4]);
                        $categories  = trim($parts[5]);
                        $models      = trim($parts[7]);
                        $duration    = trim($parts[8]);
                        $video_url   = trim($parts[12]);
                        $thumbnail   = trim($parts[13]);
                        break;
                    
                    case 'general':
                    default:
                        if (count($parts) < 7) { $skipped_count++; continue 2; }
                        $video_url   = trim($parts[0]);
                        $title       = trim($parts[1]);
                        $models      = trim($parts[2]);
                        $thumbnail   = trim($parts[3]);
                        $description = trim($parts[4]);
                        $duration    = format_duration((int)trim($parts[5]));
                        $categories  = trim($parts[6]);
                        break;
                }
                
                if (empty($title)) {
                    $skipped_count++;
                    continue;
                }

                // --- PERUBAHAN LOGIKA CEK DUPLIKAT ---
                // 1. Buat slug terlebih dahulu
                $slug = slugify($title);
                
                // 2. Cek apakah slug sudah ada di database
                $check_stmt->execute([$slug]);
                if ($check_stmt->fetch()) {
                    $skipped_count++; // Jika sudah ada, lewati
                    continue;
                }
                // --- AKHIR PERUBAHAN ---

                $views = rand($min_views, $max_views);
                $rating = round($min_rate + mt_rand() / mt_getrandmax() * ($max_rate - $min_rate), 1);
                
                $stmt->execute([$title, $slug, $video_url, $thumbnail, $description, $duration, $models, $categories, $views, $rating]);
                $imported_count++;
            }

            $message = "Import complete. <strong>{$imported_count}</strong> videos imported, <strong>{$skipped_count}</strong> videos skipped (duplicate or invalid format).";
            $message_type = "success";

        } catch (Exception $e) {
            $message = "An error occurred: " . $e->getMessage();
            $message_type = "danger";
        }
    }
}
?>

<h1 class="mb-4">Import Videos from Feed</h1>

<?php if ($message): ?>
<div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
    <?= $message ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">Feed Importer</div>
    <div class="card-body">
        <form action="import.php" method="post">
            <div class="mb-3">
                <label for="feed_type" class="form-label">Feed Format Type</label>
                <select class="form-select" id="feed_type" name="feed_type">
                    <option value="avrevenue">AVRevenue Format</option>
                    <option value="general">General Format (video_url|title|...)</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="feed_url" class="form-label">Feed URL</label>
                <input type="url" class="form-control" id="feed_url" name="feed_url" placeholder="https://feeds.domain.com/..." required>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-cloud-arrow-down-fill"></i> Start Import</button>
        </form>
    </div>
    <div class="card-footer">
        <small class="text-muted">Pastikan Anda memilih tipe format yang benar sesuai dengan URL feed yang Anda gunakan.</small>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
