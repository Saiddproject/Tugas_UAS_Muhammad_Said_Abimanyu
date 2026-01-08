<?php
/**
 * File: config.php
 */

// Memastikan session dimulai hanya jika belum ada session yang aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * PERBAIKAN BASE_URL:
 * Menggunakan deteksi otomatis folder proyek agar link tidak rusak 
 * jika nama folder di htdocs diubah.
 */
if (!defined('BASE_URL')) {
    // Mengambil folder tempat file config.php berada secara otomatis
    $project_folder = str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', __DIR__));
    $project_folder = rtrim($project_folder, '/');
    define('BASE_URL', $project_folder);
}

/**
 * KONFIGURASI DATABASE
 */
$config = [
    'host'      => 'localhost',
    'username'  => 'root',
    'password'  => '',
    'db_name'   => 'latihan_oop'
];

// Tetap mengembalikan nilai $config untuk digunakan di file lain (misal: Database.php)
return $config;