<?php
// error_reporting(0); // Uncomment for production
error_reporting(E_ALL); // Comment out for production
ini_set('display_errors', '1'); // Comment out for production

// --- DATABASE CONFIGURATION ---
define('DB_HOST', 'localhost');
define('DB_USER', 'user_shorts'); // Ganti dengan username database Anda
define('DB_PASS', 'Puputchen12$'); // Ganti dengan password database Anda
define('DB_NAME', 'user_shorts'); // Ganti dengan nama database Anda

// --- SITE CONFIGURATION ---
define('SITE_URL', 'https://pornshorts.xyz'); // Ganti dengan URL situs Anda

// --- PDO DATABASE CONNECTION ---
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

// --- GLOBAL FUNCTIONS & SETTINGS ---

// Load all settings from DB into a global variable
$settings_stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
$settings_list = $settings_stmt->fetchAll(PDO::FETCH_KEY_PAIR);

// Function to get a specific setting
function get_setting(string $key): string {
    global $settings_list;
    return $settings_list[$key] ?? '';
}

// Function to create SEO-friendly slugs
function slugify(string $text): string {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

// Start session for admin panel
if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}
