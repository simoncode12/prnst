<?php
// FILE: templates/video_item.php
// Expects a $video array to be available
$video_url_page = SITE_URL . '/video/' . htmlspecialchars($video['slug']);
?>
<div class="col">
    <div class="card h-100 video-card bg-dark text-white">
        <a href="<?= $video_url_page ?>" class="video-thumbnail-container" data-video-url="<?= htmlspecialchars($video['video_url']) ?>">
            <div class="position-relative">
                <img src="<?= htmlspecialchars($video['thumbnail_url']) ?>" class="card-img-top video-poster" alt="<?= htmlspecialchars($video['title']) ?>">
                
                <video class="video-preview position-absolute top-0 start-0 w-100 h-100" loop muted playsinline style="display: none;"></video>

                <span class="badge bg-dark position-absolute bottom-0 end-0 m-1"><?= htmlspecialchars($video['duration']) ?></span>
            </div>
        </a>
        <div class="card-body">
            <h6 class="card-title">
                <a href="<?= $video_url_page ?>" class="text-white text-decoration-none stretched-link"><?= htmlspecialchars($video['title']) ?></a>
            </h6>
            <div class="card-text small text-white-50 d-flex justify-content-between">
                <span><i class="bi bi-eye-fill"></i> <?= number_format($video['views']) ?></span>
                <span><i class="bi bi-star-fill text-warning"></i> <?= htmlspecialchars($video['rating']) ?></span>
            </div>
        </div>
    </div>
</div>
