<?php
/**
 * Expects a $video array to be available
 * This is the V2 template for the immersive shorts experience
 */
?>
<div class="short-slide-v2">
    <video class="short-video-player-v2" loop muted playsinline preload="metadata" 
           src="<?= htmlspecialchars($video['video_url']) ?>#t=0.1" 
           poster="<?= htmlspecialchars($video['thumbnail_url']) ?>">
    </video>

    <div class="short-overlay-v2">
        <button class="btn btn-icon mute-btn-v2"><i class="bi bi-volume-up-fill"></i></button>

        <div class="glass-panel">
            <div class="panel-content">
                <div class="video-info">
                    <h5 class="video-title"><?= htmlspecialchars($video['title']) ?></h5>
                    <p class="video-models"><?= htmlspecialchars($video['models']) ?></p>
                </div>
                <div class="video-actions">
                    <button class="btn btn-icon favorite-btn" data-video-id="<?= $video['id'] ?>"><i class="bi bi-heart"></i></button>
                    <button class="btn btn-icon share-btn"><i class="bi bi-send-fill"></i></button>
                </div>
            </div>
            <button class="btn details-handle">
                <i class="bi bi-chevron-up"></i>
                <span>Details</span>
            </button>
        </div>
        
        <div class="details-sheet">
            <div class="details-content">
                <h6><i class="bi bi-info-circle-fill me-2"></i>Description</h6>
                <p class="video-description"><?= nl2br(htmlspecialchars($video['description'])) ?></p>
                <hr>
                <h6><i class="bi bi-tags-fill me-2"></i>Categories</h6>
                <div class="video-categories">
                    <?php 
                    $categories = !empty($video['categories']) ? explode(',', $video['categories']) : [];
                    foreach($categories as $cat): ?>
                        <a href="<?= SITE_URL ?>/category/<?= slugify(trim($cat)) ?>" class="badge bg-secondary text-decoration-none"><?= htmlspecialchars(trim($cat)) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>