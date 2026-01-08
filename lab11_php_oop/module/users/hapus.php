<?php
/**
 * Proteksi Halaman: Hanya Admin yang boleh menghapus user
 */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='/lab11_php_oop/users';</script>";
    exit;
}

$db = new Database();

// Mengambil ID dari URL segments
$id = isset($segments[2]) ? $segments[2] : null;

// Keamanan: Pastikan admin tidak bisa menghapus dirinya sendiri
if ($id == $_SESSION['id_user']) {
    echo "<script>
        alert('Kesalahan: Anda tidak dapat menghapus akun Anda sendiri!');
        window.location='/lab11_php_oop/users';
    </script>";
    exit;
}

if ($id) {
    // Eksekusi penghapusan
    $res = $db->query("DELETE FROM users WHERE id = '$id'");
    
    if ($res) {
        echo "<script>
            alert('Data user berhasil dihapus!');
            window.location='/lab11_php_oop/users';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data!');
            window.location='/lab11_php_oop/users';
        </script>";
    }
} else {
    // Jika ID tidak ditemukan
    echo "<script>
        window.location='/lab11_php_oop/users';
    </script>";
}
?>