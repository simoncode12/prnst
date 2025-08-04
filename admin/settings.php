<?php
require_once 'auth_check.php';
require_once '../app/config.php';

$success_message = '';

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        foreach ($_POST as $key => $value) {
            $stmt->execute([$value, $key]);
        }
        $pdo->commit();
        $success_message = 'Pengaturan berhasil disimpan!';
    } catch (Exception $e) {
        $pdo->rollBack();
        // Seharusnya ada pesan error di sini
    }
}

// Ambil semua pengaturan dari DB untuk ditampilkan di form
$settings = [];
$result = $pdo->query("SELECT setting_key, setting_value FROM settings");
foreach ($result as $row) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

include 'includes/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Pengaturan Situs</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Pengaturan</li>
    </ol>
    
    <?php if ($success_message): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <form action="settings.php" method="POST">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation"><button class="nav-link active" id="umum-tab" data-bs-toggle="tab" data-bs-target="#umum" type="button">Umum & SEO</button></li>
                    <li class="nav-item" role="presentation"><button class="nav-link" id="iklan-tab" data-bs-toggle="tab" data-bs-target="#iklan" type="button">Iklan</button></li>
                </ul>

                <div class="tab-content p-3 border border-top-0">
                    <div class="tab-pane fade show active" id="umum">
                        <div class="mb-3"><label class="form-label">Judul Situs</label><input class="form-control" name="site_title" value="<?php echo htmlspecialchars($settings['site_title']); ?>"></div>
                        <div class="mb-3"><label class="form-label">Deskripsi Situs (untuk SEO)</label><textarea class="form-control" name="site_description" rows="3"><?php echo htmlspecialchars($settings['site_description']); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Google Analytics ID</label><input class="form-control" name="google_analytics_id" value="<?php echo htmlspecialchars($settings['google_analytics_id']); ?>"></div>
                        <div class="mb-3"><label class="form-label">Meta Tag Verifikasi Webmaster</label><input class="form-control" name="webmaster_verification_tag" value="<?php echo htmlspecialchars($settings['webmaster_verification_tag']); ?>"></div>
                    </div>

                    <div class="tab-pane fade" id="iklan">
                        <div class="mb-3"><label class="form-label">VAST Tag URL (untuk JWPlayer)</label><input type="text" class="form-control" name="vast_tag" value="<?php echo htmlspecialchars($settings['vast_tag']); ?>"></div>
                        <div class="mb-3"><label class="form-label">Kode Iklan Banner Home</label><textarea class="form-control" name="ad_banner_home" rows="4"><?php echo htmlspecialchars($settings['ad_banner_home']); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Kode Iklan Bawah Player</label><textarea class="form-control" name="ad_banner_player" rows="4"><?php echo htmlspecialchars($settings['ad_banner_player']); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Kode Iklan Sidebar</label><textarea class="form-control" name="ad_banner_sidebar" rows="4"><?php echo htmlspecialchars($settings['ad_banner_sidebar']); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Kode Iklan Footer</label><textarea class="form-control" name="ad_banner_footer" rows="4"><?php echo htmlspecialchars($settings['ad_banner_footer']); ?></textarea></div>
                        <div class="mb-3"><label class="form-label">Script Popunder</label><textarea class="form-control" name="ad_popunder" rows="4"><?php echo htmlspecialchars($settings['ad_popunder']); ?></textarea></div>
                    </div>
                </div>
                <button type="submit" class="btn btn-success mt-3">Simpan Semua Pengaturan</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
