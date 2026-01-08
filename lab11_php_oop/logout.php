<?php
/**
 * File: logout.php
 * Letakkan di root folder (sejajar dengan index.php)
 */

// 1. Load config untuk mendapatkan BASE_URL dan memulai session_start()
include "config.php"; 

// 2. Kosongkan semua data session
$_SESSION = [];

// 3. Jika menggunakan cookie untuk session, hapus cookie tersebut dari browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Hancurkan session di server
session_destroy();

// 5. Redirect ke halaman login menggunakan BASE_URL yang benar
header("Location: " . BASE_URL . "/login.php");
exit;