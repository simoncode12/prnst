<?php
/**
 * Expects a $video array to be available
 * This template is for a single vertical "short" slide
 */
?>
<div class="short-slide d-flex justify-content-center align-items-center">
    <div class="video-container">
        <video class="short-video-player" loop muted playsinline preload="metadata" 
               src="<?= htmlspecialchars($video['video_url']) ?>#t=0.1" 
               poster="<?= htmlspecialchars($video['thumbnail_url']) ?>">
        </video>
        <div class="play-pause-overlay"><i class="bi bi-play-fill"></i></div>
    </div>
    
    <div class="short-overlay">
        <div class="short-info">
            <h5 class="short-title"><?= htmlspecialchars($video['title']) ?></h5>
            <p class="short-models mb-0"><?= htmlspecialchars($video['models']) ?></p>
        </div>
        <div class="short-actions">
            <button class="btn btn-outline-light btn-lg rounded-circle mute-btn"><i class="bi bi-volume-up-fill"></i></button>
        </div>
    </div>
</div>