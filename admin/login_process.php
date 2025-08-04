<?php
// /admin/login_process.php

// Memuat file konfigurasi dan koneksi database
require_once '../app/config.php';

// Pastikan request datang dari metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// Ambil input dari form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['error_message'] = 'Username dan password tidak boleh kosong.';
    header('Location: index.php');
    exit();
}

try {
    // 1. Cari admin berdasarkan username menggunakan prepared statement (ANTI SQL INJECTION)
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // 2. Verifikasi password
    // Cek apakah admin ditemukan DAN password cocok dengan hash di database
    if ($admin && password_verify($password, $admin['password_hash'])) {
        // 3. Jika berhasil, simpan data ke session
        session_regenerate_id(true); // Mencegah session fixation
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        
        // Update info login terakhir (opsional tapi bagus untuk keamanan)
        $updateStmt = $pdo->prepare("UPDATE admin SET last_login = NOW(), last_login_ip = ? WHERE id = ?");
        $updateStmt->execute([$_SERVER['REMOTE_ADDR'], $admin['id']]);

        // 4. Redirect ke halaman dashboard
        header('Location: dashboard.php');
        exit();
    } else {
        // Jika gagal, kirim pesan error kembali ke halaman login
        $_SESSION['error_message'] = 'Username atau password salah.';
        header('Location: index.php');
        exit();
    }

} catch (PDOException $e) {
    // Tangani error database
    error_log($e->getMessage()); // Catat error ke log server
    $_SESSION['error_message'] = 'Terjadi masalah pada sistem. Silakan coba lagi.';
    header('Location: index.php');
    exit();
}