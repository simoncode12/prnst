<?php
$page_title = 'Manage Videos';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/../app/functions.php';

// --- Logika Pencarian ---
$search_term = $_GET['search'] ?? '';
$query = "SELECT * FROM videos";
$params = [];

if (!empty($search_term)) {
    $query .= " WHERE title LIKE :search_term";
    $params[':search_term'] = '%' . $search_term . '%';
}

$query .= " ORDER BY id DESC";
// --- Akhir Logika Pencarian ---


$pagination = paginate($pdo, $query, $params, 10); // Tampilkan 10 video per halaman
$videos = $pagination['results'];
$pagination_html = $pagination['pagination_html'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Manage Videos</h1>
    <form action="manage_videos.php" method="GET" class="d-flex" style="width: 300px;">
        <input type="text" class="form-control me-2" name="search" placeholder="Search by title..." value="<?= htmlspecialchars($search_term) ?>">
        <button type="submit" class="btn btn-secondary">Search</button>
    </form>
</div>


<form id="bulk-action-form">
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <input type="checkbox" id="select-all" class="form-check-input me-3" title="Select All on This Page">
                <div class="input-group" style="max-width: 300px;">
                    <label class="input-group-text" for="bulk-action-select">Action:</label>
                    <select class="form-select" id="bulk-action-select" name="action">
                        <option selected>Choose...</option>
                        <option value="gen_title">Generate Titles (AI)</option>
                        <option value="gen_desc">Generate Descriptions (AI)</option>
                        <option value="gen_title_desc">Generate Title & Desc (AI)</option> <option value="delete">Delete Selected</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary ms-2">Apply</button>
            </div>
            <div>
                <?= $pagination_html ?>
            </div>
        </div>

        <div class="list-group list-group-flush">
            <?php foreach ($videos as $video): ?>
            <div class="list-group-item" id="video-row-<?= $video['id'] ?>">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <input type="checkbox" class="video-checkbox form-check-input" name="video_ids[]" value="<?= $video['id'] ?>">
                    </div>
                    <div class="col-md-2">
                        <img src="<?= htmlspecialchars($video['thumbnail_url']) ?>" class="img-fluid rounded">
                    </div>
                    <div class="col-md-7">
                        <h6 class="mb-1" id="title-<?= $video['id'] ?>"><?= htmlspecialchars($video['title']) ?></h6>
                        <small class="text-muted">
                            <span class="me-3"><strong>ID:</strong> <?= $video['id'] ?></span>
                            <span class="me-3"><i class="bi bi-eye-fill"></i> <?= number_format($video['views']) ?></span>
                            <span class="me-3"><i class="bi bi-star-fill text-warning"></i> <?= $video['rating'] ?></span>
                        </small>
                        <p class="video-description-truncate text-muted small mb-0 mt-1"><?= htmlspecialchars($video['description']) ?></p>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="edit_video.php?id=<?= $video['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-outline-info dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                AI Tools
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item ai-generate-btn" href="#" data-id="<?= $video['id'] ?>" data-type="title"><i class="bi bi-magic me-2"></i>Generate Title</a></li>
                                <li><a class="dropdown-item ai-generate-btn" href="#" data-id="<?= $video['id'] ?>" data-type="description"><i class="bi bi-magic me-2"></i>Generate Description</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($videos)): ?>
            <div class="card-body text-center">
                <p>No videos found. Try adjusting your search.</p>
            </div>
        <?php endif; ?>

        <div class="card-footer bg-light d-flex justify-content-end">
             <?= $pagination_html ?>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Bagian untuk Aksi Massal (Bulk Action) ---
    const selectAllCheckbox = document.getElementById('select-all');
    const videoCheckboxes = document.querySelectorAll('.video-checkbox');
    const bulkForm = document.getElementById('bulk-action-form');

    if(selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            videoCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }

    if(bulkForm) {
        bulkForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const action = document.getElementById('bulk-action-select').value;
            const checkedBoxes = document.querySelectorAll('.video-checkbox:checked');
            if (action === 'Choose...') { alert('Please select an action.'); return; }
            if (checkedBoxes.length === 0) { alert('Please select at least one video.'); return; }
            if (action === 'delete' && !confirm(`Are you sure you want to delete ${checkedBoxes.length} selected videos?`)) { return; }

            const videoIds = Array.from(checkedBoxes).map(cb => cb.value);
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Processing...';

            const formData = new FormData();
            formData.append('action', action);
            videoIds.forEach(id => formData.append('video_ids[]', id));

            try {
                const response = await fetch('../ajax_bulk_actions.php', { method: 'POST', body: formData });
                const result = await response.json();
                alert(result.message || 'An error occurred.');
                if (result.success) location.reload();
            } catch (error) {
                console.error('Fetch error:', error);
                alert('An unexpected error occurred.');
            } finally {
                submitButton.disabled = false;
                submitButton.innerHTML = 'Apply';
            }
        });
    }

    // --- Bagian untuk Aksi per Baris (Single Action AI) ---
    document.querySelectorAll('.ai-generate-btn').forEach(button => {
        button.addEventListener('click', async function(e) {
            e.preventDefault();
            const videoId = this.dataset.id;
            const type = this.dataset.type;
            const originalText = this.innerHTML;
            const row = document.getElementById(`video-row-${videoId}`);

            this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Generating...';
            this.disabled = true;

            const formData = new FormData();
            formData.append('id', videoId);
            formData.append('type', type);

            try {
                const response = await fetch('../ajax_generate_ai.php', { method: 'POST', body: formData });
                const result = await response.json();

                if (result.success) {
                    if(row) row.style.backgroundColor = '#d1e7dd'; // Highlight green
                    // Update text directly instead of reloading
                    if (result.type === 'title') {
                        document.getElementById(`title-${videoId}`).textContent = result.text;
                    } else if (result.type === 'description') {
                        document.querySelector(`#video-row-${videoId} .video-description-truncate`).textContent = result.text;
                    }
                    setTimeout(() => { if(row) row.style.backgroundColor = ''; }, 2000);
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Fetch error:', error);
                alert('An unexpected error occurred.');
            } finally {
                 this.innerHTML = originalText;
                 this.disabled = false;
            }
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
