<?php
/**
 * File: module/artikel/detail.php
 */

// Mengambil ID dari URL
$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    echo "<div style='padding:20px; color:red;'>Error: ID tidak ditemukan.</div>";
    return;
}

// Ambil data artikel berdasarkan ID
$row = $artikel->tampilBerdasarkanId($id);

if (!$row) {
    echo "<div style='padding:20px; color:red;'>Artikel tidak ditemukan.</div>";
    return;
}
?>

<style>
    .detail-container {
        max-width: 900px;
        margin: 20px auto;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
        animation: fadeIn 0.6s ease-out;
    }

    .detail-header {
        padding: 40px 40px 20px 40px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 20px;
        transition: color 0.3s;
    }

    .btn-back:hover { color: #6366f1; }

    .detail-category {
        display: inline-block;
        padding: 6px 14px;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 15px;
    }

    .detail-title {
        font-size: 2.2rem;
        color: #1e293b;
        line-height: 1.3;
        margin-bottom: 20px;
        font-weight: 800;
    }

    .detail-meta {
        display: flex;
        align-items: center;
        gap: 20px;
        color: #94a3b8;
        font-size: 0.9rem;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 20px;
    }

    .detail-image-wrapper {
        padding: 0 40px;
        margin-bottom: 30px;
    }

    .detail-image {
        width: 100%;
        max-height: 450px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .detail-content {
        padding: 0 40px 40px 40px;
        color: #334155;
        line-height: 1.8;
        font-size: 1.1rem;
        text-align: justify;
    }

    /* Responsive Mobile */
    @media (max-width: 768px) {
        .detail-header, .detail-image-wrapper, .detail-content {
            padding: 20px;
        }
        .detail-title { font-size: 1.6rem; }
        .detail-meta { flex-direction: column; align-items: flex-start; gap: 10px; }
    }
</style>

<div class="detail-container">
    <div class="detail-header">
        <a href="artikel" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <br>
        <span class="detail-category"><?= htmlspecialchars($row['kategori']); ?></span>
        <h1 class="detail-title"><?= htmlspecialchars($row['judul']); ?></h1>
        
        <div class="detail-meta">
            <span><i class="far fa-user"></i> Penulis: <strong><?= htmlspecialchars($row['penulis'] ?? 'Admin'); ?></strong></span>
            <span><i class="far fa-calendar-alt"></i> Terbit: <?= date('d M Y'); ?></span>
        </div>
    </div>

    <div class="detail-image-wrapper">
        <?php if(!empty($row['gambar'])): ?>
            <img src="assets/img/<?= htmlspecialchars($row['gambar']); ?>" class="detail-image" alt="Thumbnail">
        <?php else: ?>
            <div style="width:100%; height:300px; background:#f8fafc; border-radius:12px; display:flex; align-items:center; justify-content:center; color:#cbd5e1;">
                <i class="fas fa-image fa-4x"></i>
            </div>
        <?php endif; ?>
    </div>

    <div class="detail-content">
        <?= nl2br($row['isi']); ?>
    </div>
</div>