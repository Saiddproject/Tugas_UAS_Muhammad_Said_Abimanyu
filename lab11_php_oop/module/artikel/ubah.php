<?php
/**
 * File: module/artikel/ubah.php
 */

// 1. Ambil ID dari variabel $id_params yang dikirim oleh router index.php
$id = null;
if (isset($id_params)) {
    $id = $id_params;
} elseif (isset($_GET['id'])) {
    $id = $_GET['id'];
}

// Jika ID tetap kosong, tampilkan error dengan style
if (!$id) {
    die('
    <div style="padding:40px; text-align:center; font-family:sans-serif;">
        <div style="background:#fff1f2; color:#e11d48; padding:20px; border-radius:12px; display:inline-block; border:1px solid #fda4af;">
            <strong style="display:block; font-size:1.2rem;">Akses Ditolak</strong>
            ID artikel tidak ditemukan dalam URL.
        </div>
    </div>');
}

// 2. Load data artikel berdasarkan ID
if (!isset($artikel)) {
    require_once "class/Database.php";
    require_once "class/Artikel.php";
    $database = new Database();
    $db = $database->getConnection();
    $artikel = new Artikel($db);
}

$data = $artikel->ambilSatu($id);

if (!$data) {
    die('
    <div style="padding:40px; text-align:center; font-family:sans-serif;">
        <div style="background:#f8fafc; color:#64748b; padding:20px; border-radius:12px; display:inline-block; border:1px solid #e2e8f0;">
            Data artikel tidak ditemukan di database.
        </div>
    </div>');
}

// 3. Proses Update jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul    = $_POST['judul'];
    $kategori = $_POST['kategori'];
    $isi      = $_POST['isi'];
    $penulis  = $_SESSION['nama_user'] ?? 'Admin';
    
    $gambar = null;
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "assets/img/" . $gambar);
    }

    if ($artikel->ubah($id, $judul, $kategori, $isi, $gambar, $penulis)) {
        echo "<script>alert('Artikel berhasil diperbarui!'); window.location.href='../../artikel';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui artikel.');</script>";
    }
}
?>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-container {
        max-width: 850px;
        margin: 20px auto;
        animation: fadeInUp 0.6s ease-out;
        font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
    }

    .glass-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .card-header-gradient {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        padding: 35px 40px;
        color: white;
    }

    .card-header-gradient h2 {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .card-header-gradient p {
        margin: 8px 0 0;
        opacity: 0.8;
        font-size: 0.95rem;
    }

    .form-body {
        padding: 40px;
    }

    .input-group {
        margin-bottom: 25px;
    }

    .input-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .input-control {
        width: 100%;
        padding: 12px 16px;
        border-radius: 10px;
        border: 1.5px solid #e2e8f0;
        font-size: 1rem;
        color: #334155;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .input-control:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    textarea.input-control {
        resize: vertical;
        min-height: 150px;
        line-height: 1.6;
    }

    .file-upload-wrapper {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .file-upload-wrapper:hover {
        border-color: #6366f1;
        background: #f5f7ff;
    }

    .current-img-hint {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 10px;
        padding: 10px;
        background: #f1f5f9;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #64748b;
    }

    .btn-group {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-top: 10px;
        border-top: 1px solid #f1f5f9;
        margin-top: 10px;
    }

    .btn-save {
        background: #4f46e5;
        color: white;
        padding: 14px 28px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .btn-save:hover {
        background: #4338ca;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(79, 70, 229, 0.35);
    }

    .btn-cancel {
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        padding: 14px 20px;
        border-radius: 10px;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background: #f1f5f9;
        color: #1e293b;
    }

    .btn-group {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-top: 25px; /* Memberikan ruang lebih pada divider */
        border-top: 1px solid #f1f5f9;
        margin-top: 20px;
    }

    .btn-save {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: white;
        padding: 14px 32px;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
        filter: brightness(1.1);
    }

    /* TOMBOL BATAL MERAH MEWAH */
    .btn-cancel {
        background: #fff;
        color: #dc2626; /* Warna merah primer */
        text-decoration: none;
        font-weight: 700;
        font-size: 0.95rem;
        padding: 13px 25px;
        border-radius: 12px;
        border: 2px solid #fee2e2; /* Border merah sangat muda */
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-cancel:hover {
        background: #fef2f2; /* Merah sangat transparan saat hover */
        border-color: #f87171; /* Border menebal/menggelap */
        color: #b91c1c;
        transform: translateY(-1px);
    }
</style>

<div class="form-container">
    <div class="glass-card">
        <div class="card-header-gradient">
            <h2>Ubah Artikel</h2>
            <p>Perbarui informasi konten Anda untuk memberikan wawasan terbaik bagi pembaca.</p>
        </div>

        <div class="form-body">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="input-group">
                    <label>Judul Artikel</label>
                    <input type="text" name="judul" class="input-control" 
                           placeholder="Masukkan judul yang menarik..."
                           value="<?= htmlspecialchars($data['judul']); ?>" required>
                </div>
                
                <div class="input-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="input-control" 
                           placeholder="Contoh: Teknologi, Edukasi, Bisnis..."
                           value="<?= htmlspecialchars($data['kategori']); ?>" required>
                </div>

                <div class="input-group">
                    <label>Isi Konten</label>
                    <textarea name="isi" class="input-control" 
                              placeholder="Tuliskan isi artikel Anda secara lengkap di sini..."
                              required><?= htmlspecialchars($data['isi']); ?></textarea>
                </div>

                <div class="input-group">
                    <label>Media Gambar</label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="gambar" style="cursor: pointer;">
                        <p style="margin: 10px 0 0; font-size: 0.8rem; color: #94a3b8;">Format: JPG, PNG, atau WebP (Max. 2MB)</p>
                    </div>
                    
                    <?php if(!empty($data['gambar'])): ?>
                    <div class="current-img-hint">
                        <img src="assets/img/<?= $data['gambar']; ?>" style="width: 50px; height: 35px; object-fit: cover; border-radius: 4px;">
                        <span>Gambar saat ini: <strong><?= $data['gambar']; ?></strong></span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>
                   <a href="../../artikel" class="btn-cancel">Batal & Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>