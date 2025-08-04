<?php
// FILE: ajax_shorts.php

require_once __DIR__ . '/app/config.php';
require_once __DIR__ . '/app/functions.php';

// Ambil nomor halaman/offset dari request
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 5; // Muat 5 video setiap kali scroll
$offset = ($page - 1) * $limit;

// --- PERUBAHAN DI SINI ---
// Mengganti ORDER BY RAND() dengan ORDER BY id DESC agar lebih stabil dan cepat
$stmt = $pdo->prepare("SELECT * FROM videos ORDER BY id DESC LIMIT :limit OFFSET :offset");

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$videos = $stmt->fetchAll();

// Render HTML untuk setiap video baru menggunakan template
foreach ($videos as $video) {
    include 'templates/short_item.php';
}