<?php
// FILE: shorts_grid.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

$page_title = 'Shorts Feed';
require_once __DIR__ . '/templates/header.php';

// Ambil video awal
$limit = (int) get_setting('videos_per_page', 12);
$stmt = $pdo->prepare("SELECT * FROM videos ORDER BY RAND() LIMIT :limit");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->execute();
$initial_videos = $stmt->fetchAll();
?>

<h2 class="text-white border-bottom border-danger border-2 pb-2 mb-4">
    <i class="bi bi-grid-3x3-gap-fill me-2"></i>Shorts Feed
</h2>

<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4" id="shorts-grid-container">
    <?php foreach ($initial_videos as $video): ?>
        <?php include 'templates/video_item.php'; ?>
    <?php endforeach; ?>
</div>

<div id="loader" class="text-center p-5">
    <div class="spinner-border text-light" role="status"></div>
</div>


<div class="modal fade" id="videoPlayerModal" tabindex="-1" aria-labelledby="videoPlayerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark">
      <div class="modal-header border-secondary">
        <h5 class="modal-title text-white" id="videoPlayerModalLabel"></h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div id="modalPlayerContainer" class="ratio ratio-16x9"></div>
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const gridContainer = document.getElementById('shorts-grid-container');
    const loader = document.getElementById('loader');
    const videoModal = new bootstrap.Modal(document.getElementById('videoPlayerModal'));
    const modalTitle = document.getElementById('videoPlayerModalLabel');
    let currentPage = 1;
    let isLoading = false;

    // --- LOGIKA UNTUK INFINITE SCROLL ---
    const loadMore = async () => {
        if (isLoading) return;
        isLoading = true;
        currentPage++;
        
        try {
            const response = await fetch(`<?= SITE_URL ?>/ajax_shorts_grid.php?page=${currentPage}`);
            const newItemsHtml = await response.text();
            if (newItemsHtml.trim() !== "") {
                gridContainer.insertAdjacentHTML('beforeend', newItemsHtml);
            } else {
                loader.style.display = 'none';
                loadObserver.disconnect();
            }
        } catch (error) {
            console.error("Failed to load more:", error);
        } finally {
            isLoading = false;
        }
    };

    const loadObserver = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            loadMore();
        }
    }, { threshold: 0.1 });

    loadObserver.observe(loader);

    // --- LOGIKA UNTUK LIGHTBOX VIDEO PLAYER ---
    gridContainer.addEventListener('click', function(event) {
        const videoLink = event.target.closest('.video-thumbnail-container');
        if (videoLink) {
            event.preventDefault(); // Mencegah pindah halaman

            const videoUrl = videoLink.dataset.videoUrl;
            const posterUrl = videoLink.querySelector('img').src;
            const title = videoLink.closest('.video-card').querySelector('.card-title a').textContent;

            // Set judul modal
            modalTitle.textContent = title;
            
            // Tampilkan modal
            videoModal.show();

            // Setup JWPlayer di dalam modal
            jwplayer("modalPlayerContainer").setup({
                sources: [{ file: videoUrl, type: "video/mp4" }],
                image: posterUrl,
                width: "100%",
                aspectratio: "16:9",
                autoplay: true
            });
        }
    });

    // Hancurkan player saat modal ditutup untuk menghentikan video
    document.getElementById('videoPlayerModal').addEventListener('hidden.bs.modal', function () {
        if (jwplayer("modalPlayerContainer").getState()) {
            jwplayer("modalPlayerContainer").remove();
        }
    });
});
</script>

<?php require_once __DIR__ . '/templates/footer.php'; ?>