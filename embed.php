<?php
// FILE: embed.php

require_once __DIR__ . '/app/config.php';

// Ambil ID video dari parameter URL
$videoId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($videoId === 0) {
    // Jika tidak ada ID, tampilkan pesan error
    http_response_code(400); // Bad Request
    die('Error: Video ID is required.');
}

// Ambil detail video dari database
$stmt = $pdo->prepare("SELECT title, video_url, thumbnail_url FROM videos WHERE id = ?");
$stmt->execute([$videoId]);
$video = $stmt->fetch();

if (!$video) {
    // Jika video tidak ditemukan
    http_response_code(404); // Not Found
    die('Error: Video not found.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($video['title']) ?></title>
    
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: #000;
        }
        #playerContainer {
            width: 100%;
            height: 100%;
        }
    </style>

    <script src="https://content.jwplatform.com/libraries/IDzF9Zmk.js"></script>
    <script type="text/javascript">jwplayer.key = "Rj7tDuYSCqZdNKNAqsjWoMDBdHhp1THggDFOUhr0Zj8=";</script>
</head>
<body>

    <div id="playerContainer">Loading player...</div>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            const playerInstance = jwplayer("playerContainer");
            playerInstance.setup({
                // Sumber video dari database
                sources: [ 
                    { file: "<?= htmlspecialchars($video['video_url']) ?>", type: "video/mp4" } 
                ],
                image: "<?= htmlspecialchars($video['thumbnail_url']) ?>",
                width: "100%",
                height: "100%",
                aspectratio: "16:9",
                // Pengaturan iklan VAST dari database
                advertising: {
                    client: "vast",
                    skiptext: "Skip Ad",
                    skipmessage: "Skip in XX seconds",
                    admessage: "Video plays in XX",
                    schedule: {
                        adbreak1: { offset: "pre", tag: "<?= get_setting('vast_preroll') ?>" },
                        adbreak2: { offset: "50%", tag: "<?= get_setting('vast_midroll') ?>" },
                        adbreak3: { offset: "post", tag: "<?= get_setting('vast_postroll') ?>" }
                    }
                }
            });
        });
    </script>

</body>
</html>