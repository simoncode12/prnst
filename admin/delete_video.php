<?php
require_once 'auth_check.php';
require_once '../app/config.php';

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
    $stmt->execute([$id]);
}

header('Location: manage_videos.php');
exit();