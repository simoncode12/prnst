<?php
/**
 * Expects a $rel_video array to be available
 * This template is for a single related video card
 */
?>
<div class="card bg-dark text-white related-video-card">
    <div class="row g-0">
        <div class="col-4">
            <a href="<?= SITE_URL . '/video/' . htmlspecialchars($rel_video['slug']) ?>" 
               class="video-thumbnail-container d-block h-100" 
               data-video-url="<?= htmlspecialchars($rel_video['video_url']) ?>">

                <div class="position-relative h-100">
                    <img src="<?= htmlspecialchars($rel_video['thumbnail_url']) ?>" class="img-fluid rounded-start h-100 object-fit-cover video-poster" alt="<?= htmlspecialchars($rel_video['title']) ?>">
                    
                    <video class="video-preview position-absolute top-0 start-0 w-100 h-100" loop muted playsinline style="display: none;"></video>

                    <span class="badge bg-dark position-absolute bottom-0 end-0 m-1" style="font-size: 0.7em;"><?= htmlspecialchars($rel_video['duration']) ?></span>
                </div>
            </a>
        </div>
        <div class="col-8">
            <div class="card-body py-2 px-3">
                <a href="<?= SITE_URL . '/video/' . htmlspecialchars($rel_video['slug']) ?>" class="text-white text-decoration-none fw-bold small stretched-link video-title-clamp">
                    <?= htmlspecialchars($rel_video['title']) ?>
                </a>
                <div class="d-flex justify-content-between small text-white-50 mt-1">
                    <span><i class="bi bi-eye-fill"></i> <?= number_format($rel_video['views']) ?></span>
                    <span><i class="bi bi-star-fill text-warning"></i> <?= htmlspecialchars($rel_video['rating']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
