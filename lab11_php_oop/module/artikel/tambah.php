<?php
/**
 * File: module/artikel/tambah.php
 * Deskripsi: Form tambah artikel dengan gaya modern & profesional.
 */

// --- PERBAIKAN: BLOK PENGAMAN OBJEK ---
if (!isset($artikel)) {
    require_once "class/Database.php";
    require_once "class/Artikel.php";
    $database = new Database();
    $db = $database->getConnection();
    $artikel = new Artikel($db);
}
// --- END PERBAIKAN ---

// Logika Pemrosesan Data
if (isset($_POST['submit'])) {
    $judul    = htmlspecialchars($_POST['judul']);
    $kategori = htmlspecialchars($_POST['kategori']);
    $isi      = $_POST['isi'];
    $penulis  = $_SESSION['username'] ?? 'Admin';

    // Pengaturan Gambar
    $gambar    = $_FILES['gambar']['name'];
    $tmp       = $_FILES['gambar']['tmp_name'];
    $ekstensi  = pathinfo($gambar, PATHINFO_EXTENSION);
    $nama_baru = date('YmdHis') . '.' . $ekstensi; // Rename unik
    $path      = "assets/img/" . $nama_baru;

    // Pastikan folder assets/img ada
    if (!is_dir('assets/img')) {
        mkdir('assets/img', 0777, true);
    }

    if (move_uploaded_file($tmp, $path)) {
        // Objek $artikel sekarang dijamin tidak null
        if ($artikel->tambah($judul, $kategori, $isi, $nama_baru, $penulis)) {
            echo "<script>alert('Artikel berhasil diterbitkan!'); window.location='index.php?page=artikel';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Gagal mengunggah gambar. Pastikan folder assets/img dapat ditulis.');</script>";
    }
}
?>

<style>
    .form-container {
        background: #ffffff;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        max-width: 850px;
        margin: 20px auto;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .form-header {
        margin-bottom: 30px;
        border-bottom: 2px solid #f8f9fa;
        padding-bottom: 15px;
    }

    .form-header h2 { 
        color: #2d3436; 
        margin: 0; 
        font-size: 1.8rem;
    }

    .form-header p { 
        color: #636e72; 
        font-size: 0.95rem; 
        margin-top: 5px;
    }

    .modern-form .form-group { 
        margin-bottom: 20px; 
    }

    .modern-form label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #444;
        font-size: 0.9rem;
    }

    .modern-form input[type="text"], 
    .modern-form select, 
    .modern-form textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1.5px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        color: #2d3436;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .modern-form input:focus, 
    .modern-form select:focus, 
    .modern-form textarea:focus {
        border-color: #6c5ce7;
        outline: none;
        box-shadow: 0 0 0 4px rgba(108, 92, 231, 0.1);
    }

    .form-row { 
        display: flex; 
        gap: 20px; 
        margin-bottom: 20px;
    }

    .form-row .form-group { 
        flex: 1; 
        margin-bottom: 0;
    }

    .modern-form input[type="file"] {
        padding: 10px;
        background: #f8f9fa;
        border: 1.5px dashed #dfe6e9;
        border-radius: 10px;
        cursor: pointer;
        width: 100%;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f1f2f6;
    }

    .btn {
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s, opacity 0.2s;
        border: none;
        font-size: 0.95rem;
    }

    .btn:active { transform: scale(0.98); }

    .btn-primary { 
        background: linear-gradient(135deg, #6c5ce7, #a29bfe); 
        color: white; 
    }

    .btn-secondary { 
        background: #f1f2f6; 
        color: #2d3436; 
    }

    .btn-primary:hover { opacity: 0.9; }
</style>

<div class="form-container">
    <div class="form-header">
        <h2>Buat Artikel Baru</h2>
        <p>Kelola konten informasi Anda dengan pengisian data yang akurat.</p>
    </div>

    <form action="" method="POST" enctype="multipart/form-data" class="modern-form">
        <div class="form-group">
            <label>Judul Artikel</label>
            <input type="text" name="judul" placeholder="Contoh: Manfaat Belajar PHP OOP" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">Pilih Kategori...</option>
                    <option value="Berita">Berita</option>
                    <option value="Edukasi">Edukasi</option>
                    <option value="Teknologi">Teknologi</option>
                    <option value="Pengumuman">Pengumuman</option>
                </select>
            </div>
            <div class="form-group">
                <label>Gambar Utama</label>
                <input type="file" name="gambar" accept="image/*" required>
            </div>
        </div>

        <div class="form-group">
            <label>Konten Lengkap</label>
            <textarea name="isi" rows="8" placeholder="Tuliskan isi artikel secara detail di sini..."></textarea>
        </div>

        <div class="form-actions">
            <button type="button" onclick="history.back()" class="btn btn-secondary">Kembali</button>
            <button type="submit" name="submit" class="btn btn-primary">Simpan & Terbitkan</button>
        </div>
    </form>
</div>