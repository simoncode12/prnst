<?php
// FILE: watch.php

require_once __DIR__ . '/app/config.php';

if (!isset($_GET['slug'])) {
    header("Location: " . SITE_URL);
    exit();
}

$slug = $_GET['slug'];
$stmt = $pdo->prepare("SELECT * FROM videos WHERE slug = ?");
$stmt->execute([$slug]);
$video = $stmt->fetch();

if (!$video) {
    http_response_code(404);
    $page_title = '404 Not Found';
    require_once __DIR__ . '/templates/header.php';
    echo '<div class="alert alert-danger">Video not found.</div>';
    require_once __DIR__ . '/templates/footer.php';
    exit();
}

$pdo->prepare("UPDATE videos SET views = views + 1 WHERE id = ?")->execute([$video['id']]);

$page_title = htmlspecialchars($video['title']);
$page_description = htmlspecialchars(substr(strip_tags($video['description']), 0, 160));

require_once __DIR__ . '/templates/header.php';

$models = !empty($video['models']) ? explode(',', $video['models']) : [];
$categories = !empty($video['categories']) ? explode(',', $video['categories']) : [];
$share_url_wa = "https://api.whatsapp.com/send?text=" . urlencode($video['title'] . " " . SITE_URL . "/video/" . $video['slug']);
$share_url_tg = "https://t.me/share/url?url=" . urlencode(SITE_URL . "/video/" . $video['slug']) . "&text=" . urlencode($video['title']);
$embed_code = '<iframe src="' . SITE_URL . '/embed.php?id=' . $video['id'] . '" frameborder="0" width="100%" height="100%" allowfullscreen></iframe>';

// Ambil video terkait (initial load)
$initial_limit = 8;
$primary_category = explode(',', $video['categories'])[0];
$related_stmt = $pdo->prepare("SELECT * FROM videos WHERE categories LIKE :category AND id != :id ORDER BY date_added DESC LIMIT :limit");
$related_stmt->bindValue(':category', '%' . $primary_category . '%', PDO::PARAM_STR);
$related_stmt->bindValue(':id', $video['id'], PDO::PARAM_INT);
$related_stmt->bindValue(':limit', $initial_limit, PDO::PARAM_INT);
$related_stmt->execute();
$related_videos = $related_stmt->fetchAll();
?>

<div class="row gx-lg-4">
    <div class="col-lg-8">
        <div class="player-wrapper bg-black mb-3">
            <div id="playerContainer" class="ratio ratio-16x9"></div>
        </div>

        <h1 class="h2 video-main-title mb-3"><?= htmlspecialchars($video['title']) ?></h1>
        
        <div class="mb-4"><?= get_setting('ad_banner_player') ?></div>
        
        <div class="card bg-dark text-white border-secondary">
            <div class="card-body">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3">
                    <div class="d-flex align-items-center gap-3 text-white-50">
                        <span><i class="bi bi-eye-fill me-1"></i> <?= number_format($video['views']) ?></span>
                        <div class="star-rating" title="<?= $video['rating'] ?> / 5.0">
                            <?php for ($i = 1; $i <= 5; $i++) echo '<i class="bi bi-star' . ($i <= round($video['rating']) ? '-fill text-warning' : ' text-warning') . '"></i>'; ?>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-danger favorite-btn" data-video-id="<?= $video['id'] ?>"><i class="bi bi-heart-fill"></i> Favorite</button>
                        <div class="dropdown"><button class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"><i class="bi bi-share-fill"></i> Share</button>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= $share_url_wa ?>" target="_blank"><i class="bi bi-whatsapp me-2"></i>WhatsApp</a></li>
                                <li><a class="dropdown-item" href="<?= $share_url_tg ?>" target="_blank"><i class="bi bi-telegram me-2"></i>Telegram</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#embedModal"><i class="bi bi-code-slash me-2"></i>Embed</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="py-3 border-top border-secondary">
                    <a class="btn btn-outline-secondary d-block" data-bs-toggle="collapse" href="#videoDescription" role="button"><span class="btn-text">Show Description</span> <i class="bi bi-chevron-down"></i></a>
                    <div class="collapse pt-3" id="videoDescription"><p class="text-white-50 mb-0"><?= nl2br(htmlspecialchars($video['description'])) ?></p></div>
                </div>
                <div class="pt-3 border-top border-secondary">
                    <?php if (!empty($models)): ?>
                    <div class="mb-2">
                        <strong class="me-2"><i class="bi bi-people-fill"></i> Models:</strong>
                        <?php foreach($models as $model): ?>
                            <a href="<?= SITE_URL ?>/model/<?= slugify(trim($model)) ?>" class="btn btn-sm btn-outline-secondary mb-1 me-1"><?= htmlspecialchars(trim($model)) ?></a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($categories)): ?>
                    <div>
                        <strong class="me-2"><i class="bi bi-tags-fill"></i> Categories:</strong>
                        <?php foreach($categories as $cat): ?>
                            <a href="<?= SITE_URL ?>/category/<?= slugify(trim($cat)) ?>" class="btn btn-sm btn-outline-secondary mb-1 me-1"><?= htmlspecialchars(trim($cat)) ?></a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sidebar-ad-wrapper mb-4"><?= get_setting('ad_banner_sidebar') ?></div>
        <h4 class="text-white mb-3">Related Videos</h4>
        <div class="vstack gap-3" id="related-videos-container">
            <?php foreach($related_videos as $rel_video) include 'templates/related_video_item.php'; ?>
        </div>
        <div class="d-grid mt-4">
            <button class="btn btn-danger" id="load-more-btn" data-video-id="<?= $video['id'] ?>" data-category="<?= htmlspecialchars($primary_category) ?>" data-offset="<?= $initial_limit ?>">
                <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                Load More
            </button>
        </div>
    </div>
</div>

<div class="modal fade" id="embedModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content bg-dark text-white">
<div class="modal-header border-secondary"><h5 class="modal-title">Embed Video</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<div class="modal-body"><p>Copy and paste this code to your website.</p><textarea class="form-control" rows="3" readonly onclick="this.select()"><?= htmlspecialchars($embed_code) ?></textarea></div>
</div></div></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Player Setup
    const playerInstance = jwplayer("playerContainer");
    playerInstance.setup({
        sources: [ { file: "<?= htmlspecialchars($video['video_url']) ?>", type: "video/mp4" } ],
        image: "<?= htmlspecialchars($video['thumbnail_url']) ?>",
        width: "100%", aspectratio: "16:9",
        advertising: { client: "vast", skiptext: "Skip Ad", skipmessage: "Skip in XX seconds", admessage: "Video plays in XX",
            schedule: { adbreak1: { offset: "pre", tag: "<?= get_setting('vast_preroll') ?>" }, adbreak2: { offset: "50%", tag: "<?= get_setting('vast_midroll') ?>" }, adbreak3: { offset: "post", tag: "<?= get_setting('vast_postroll') ?>" }}
        }
    });

    // Description Collapse Handler
    const descCollapse = document.getElementById('videoDescription');
    const collapseBtn = document.querySelector('a[href="#videoDescription"]');
    if(descCollapse && collapseBtn) {
        descCollapse.addEventListener('show.bs.collapse', () => { collapseBtn.querySelector('.btn-text').textContent = 'Hide Description'; collapseBtn.querySelector('i').classList.replace('bi-chevron-down', 'bi-chevron-up'); });
        descCollapse.addEventListener('hide.bs.collapse', () => { collapseBtn.querySelector('.btn-text').textContent = 'Show Description'; collapseBtn.querySelector('i').classList.replace('bi-chevron-up', 'bi-chevron-down'); });
    }

    // Load More Related Videos Handler
    const loadMoreBtn = document.getElementById('load-more-btn');
    const relatedContainer = document.getElementById('related-videos-container');
    if(loadMoreBtn) {
        const spinner = loadMoreBtn.querySelector('.spinner-border');
        loadMoreBtn.addEventListener('click', async function() {
            spinner.classList.remove('d-none');
            loadMoreBtn.disabled = true;

            const videoId = this.dataset.videoId;
            const category = this.dataset.category;
            let offset = parseInt(this.dataset.offset);

            try {
                const response = await fetch(`<?= SITE_URL ?>/ajax_related_videos.php?id=${videoId}&category=${category}&offset=${offset}`);
                
                if (response.status === 200) {
                    const newVideosHtml = await response.text();
                    if (newVideosHtml.trim() !== "") {
                        relatedContainer.insertAdjacentHTML('beforeend', newVideosHtml);
                        this.dataset.offset = offset + <?= $initial_limit ?>;
                    } else {
                        this.style.display = 'none';
                    }
                } else if (response.status === 204) {
                    this.style.display = 'none';
                } else {
                    console.error('Error loading more videos:', response.statusText);
                }
            } catch (error) {
                console.error('Fetch error:', error);
            } finally {
                spinner.classList.add('d-none');
                loadMoreBtn.disabled = false;
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
