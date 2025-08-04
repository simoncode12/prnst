<?php
$page_title = 'Manage Ads';
require_once __DIR__ . '/includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $settings_to_update = [
        'vast_preroll', 'vast_midroll', 'vast_postroll',
        'ad_banner_home', 'ad_banner_player', 'ad_banner_sidebar', 'ad_banner_footer',
        'ad_popunder'
    ];
    $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
    foreach ($settings_to_update as $key) {
        if (isset($_POST[$key])) {
            $stmt->execute([$_POST[$key], $key]);
        }
    }
    // Refresh settings variable
    $settings_stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $settings_list = $settings_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    echo "<div class='alert alert-success'>Ad settings updated successfully.</div>";
}
?>

<h1 class="mb-4">Manage Advertisements</h1>

<form action="ads.php" method="post">
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-play-btn-fill"></i> VAST Ad Tags (for JWPlayer)
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="vast_preroll" class="form-label">Pre-roll VAST Tag URL</label>
                <input type="url" class="form-control" id="vast_preroll" name="vast_preroll" value="<?= htmlspecialchars(get_setting('vast_preroll')) ?>">
            </div>
            <div class="mb-3">
                <label for="vast_midroll" class="form-label">Mid-roll VAST Tag URL</label>
                <input type="url" class="form-control" id="vast_midroll" name="vast_midroll" value="<?= htmlspecialchars(get_setting('vast_midroll')) ?>" placeholder="e.g., https://adserver.com/vast.xml">
            </div>
            <div class="mb-3">
                <label for="vast_postroll" class="form-label">Post-roll VAST Tag URL</label>
                <input type="url" class="form-control" id="vast_postroll" name="vast_postroll" value="<?= htmlspecialchars(get_setting('vast_postroll')) ?>">
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-card-image"></i> Banner Ad Slots (HTML/Script)
        </div>
        <div class="card-body">
             <div class="mb-3">
                <label for="ad_banner_home" class="form-label">Homepage Banner</label>
                <textarea class="form-control" id="ad_banner_home" name="ad_banner_home" rows="3"><?= htmlspecialchars(get_setting('ad_banner_home')) ?></textarea>
            </div>
             <div class="mb-3">
                <label for="ad_banner_player" class="form-label">Under Player Banner</label>
                <textarea class="form-control" id="ad_banner_player" name="ad_banner_player" rows="3"><?= htmlspecialchars(get_setting('ad_banner_player')) ?></textarea>
            </div>
             <div class="mb-3">
                <label for="ad_banner_sidebar" class="form-label">Sidebar Banner</label>
                <textarea class="form-control" id="ad_banner_sidebar" name="ad_banner_sidebar" rows="3"><?= htmlspecialchars(get_setting('ad_banner_sidebar')) ?></textarea>
            </div>
             <div class="mb-3">
                <label for="ad_banner_footer" class="form-label">Footer Banner</label>
                <textarea class="form-control" id="ad_banner_footer" name="ad_banner_footer" rows="3"><?= htmlspecialchars(get_setting('ad_banner_footer')) ?></textarea>
            </div>
        </div>
    </div>

     <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-window"></i> Popunder Ad
        </div>
        <div class="card-body">
             <div class="mb-3">
                <label for="ad_popunder" class="form-label">Popunder Script Code</label>
                <textarea class="form-control" id="ad_popunder" name="ad_popunder" rows="5"><?= htmlspecialchars(get_setting('ad_popunder')) ?></textarea>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Save Ad Settings</button>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
