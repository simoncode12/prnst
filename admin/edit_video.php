<?php
$page_title = 'Edit Video';
require_once __DIR__ . '/includes/header.php';

if (!isset($_GET['id'])) {
    header('Location: manage_videos.php');
    exit;
}
$id = (int)$_GET['id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $slug = slugify($_POST['slug']);
    $description = $_POST['description'];
    $video_url = $_POST['video_url'];
    $thumbnail_url = $_POST['thumbnail_url'];
    $duration = $_POST['duration'];
    $models = $_POST['models'];
    $categories = $_POST['categories'];
    $views = (int)$_POST['views'];
    $rating = (float)$_POST['rating'];

    $stmt = $pdo->prepare("UPDATE videos SET title=?, slug=?, description=?, video_url=?, thumbnail_url=?, duration=?, models=?, categories=?, views=?, rating=? WHERE id=?");
    $stmt->execute([$title, $slug, $description, $video_url, $thumbnail_url, $duration, $models, $categories, $views, $rating, $id]);
    
    echo "<div class='alert alert-success'>Video updated successfully. <a href='manage_videos.php'>Back to list</a></div>";
}

$stmt = $pdo->prepare("SELECT * FROM videos WHERE id = ?");
$stmt->execute([$id]);
$video = $stmt->fetch();

if (!$video) {
    echo "<div class='alert alert-danger'>Video not found.</div>";
    require_once __DIR__ . '/includes/footer.php';
    exit;
}
?>

<h1 class="mb-4">Edit Video: <?= htmlspecialchars($video['title']) ?></h1>

<div class="card">
    <div class="card-body">
        <form action="edit_video.php?id=<?= $id ?>" method="post">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($video['title']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" class="form-control" id="slug" name="slug" value="<?= htmlspecialchars($video['slug']) ?>">
                </div>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5"><?= htmlspecialchars($video['description']) ?></textarea>
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="video_url" class="form-label">Video URL</label>
                    <input type="url" class="form-control" id="video_url" name="video_url" value="<?= htmlspecialchars($video['video_url']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="thumbnail_url" class="form-label">Thumbnail URL</label>
                    <input type="url" class="form-control" id="thumbnail_url" name="thumbnail_url" value="<?= htmlspecialchars($video['thumbnail_url']) ?>">
                </div>
                 <div class="col-md-4 mb-3">
                    <label for="duration" class="form-label">Duration (MM:SS)</label>
                    <input type="text" class="form-control" id="duration" name="duration" value="<?= htmlspecialchars($video['duration']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="views" class="form-label">Views</label>
                    <input type="number" class="form-control" id="views" name="views" value="<?= htmlspecialchars($video['views']) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="rating" class="form-label">Rating (0.0 - 5.0)</label>
                    <input type="text" class="form-control" id="rating" name="rating" value="<?= htmlspecialchars($video['rating']) ?>">
                </div>
                 <div class="col-md-6 mb-3">
                    <label for="models" class="form-label">Models (comma separated)</label>
                    <input type="text" class="form-control" id="models" name="models" value="<?= htmlspecialchars($video['models']) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="categories" class="form-label">Categories (comma separated)</label>
                    <input type="text" class="form-control" id="categories" name="categories" value="<?= htmlspecialchars($video['categories']) ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
            <a href="manage_videos.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>