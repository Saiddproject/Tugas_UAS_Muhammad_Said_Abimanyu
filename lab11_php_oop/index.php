<?php
/**
 * File: index.php
 * Router Utama Aplikasi
 */

// 1. Load konfigurasi dengan error handling
if (!file_exists("config.php")) {
    die("Error: File config.php tidak ditemukan!");
}

$config = include "config.php";

// Pastikan session sudah dimulai (fallback jika config.php lupa)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan BASE_URL terdefinisi
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST']);
}

// 2. Include Class Core dengan error handling
$required_files = [
    "class/Database.php",
    "class/Form.php"
];

foreach ($required_files as $file) {
    if (!file_exists($file)) {
        die("Error: File {$file} tidak ditemukan!");
    }
    include $file;
}

// 3. ROUTING LOGIC
$path = isset($_SERVER['PATH_INFO']) ? $_SERVER['PATH_INFO'] : '/home/index';
$segments = explode('/', trim($path, '/'));

// Filter empty segments
$segments = array_filter($segments, function($val) {
    return $val !== '';
});
$segments = array_values($segments); // Reindex array

$mod = isset($segments[0]) ? $segments[0] : 'home';
$page = isset($segments[1]) ? $segments[1] : 'index';
$id_params = isset($segments[2]) ? $segments[2] : null;

// 4. SISTEM PROTEKSI LOGIN
$public_modules = ['login', 'register']; // Modul yang bisa diakses tanpa login

if (!isset($_SESSION['id_user']) && !in_array($mod, $public_modules)) {
    // Redirect ke login dengan PATH_INFO yang konsisten
    header("Location: " . BASE_URL . "/index.php/login/index");
    exit;
}

// 5. Jika sudah login tapi akses halaman login, redirect ke home
if (isset($_SESSION['id_user']) && in_array($mod, $public_modules)) {
    header("Location: " . BASE_URL . "/index.php/home/index");
    exit;
}

// 6. Sanitasi input untuk keamanan
$mod = preg_replace('/[^a-zA-Z0-9_-]/', '', $mod);
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// 7. Menentukan path file modul
$file = "module/" . $mod . "/" . $page . ".php";

// 8. LOAD TEMPLATE (hanya jika bukan halaman login)
if (!in_array($mod, $public_modules)) {
    if (file_exists("template/header.php")) {
        include "template/header.php";
    }
    // include "template/sidebar.php"; // Aktifkan jika diperlukan
}

// 9. RENDER KONTEN
echo '<main class="content-wrapper" style="padding: 20px;">';

if (file_exists($file)) {
    include $file;
} else {
    // Daftar modul yang tersedia
    $availableModules = ['artikel', 'home', 'users', 'dashboard', 'settings', 'login', 'register'];
    
    if (in_array($mod, $availableModules)) {
        echo '<div style="text-align:center; padding:50px;">
                <h1 style="font-size:4rem; color:#cbd5e1;">404</h1>
                <p style="color:#64748b;">Halaman <b>' . htmlspecialchars($mod) . '/' . htmlspecialchars($page) . '</b> tidak ditemukan.</p>
                <a href="'.BASE_URL.'/index.php/home/index" style="color:#6366f1;">Kembali ke Dashboard</a>
              </div>';
    } else {
        echo '<div style="text-align:center; padding:50px;">
                <h2 style="color:#e11d48;">Module Tidak Dikenali</h2>
                <p>Sistem tidak memiliki module <b>' . htmlspecialchars($mod) . '</b>.</p>
                <a href="'.BASE_URL.'/index.php/home/index" style="display:inline-block; margin-top:15px; padding:10px 20px; background:#6366f1; color:white; border-radius:10px; text-decoration:none;">Beranda</a>
              </div>';
    }
}

echo '</main>';

// 10. LOAD TEMPLATE FOOTER (hanya jika bukan halaman login)
if (!in_array($mod, $public_modules)) {
    if (file_exists("template/footer.php")) {
        include "template/footer.php";
    }
}
?>