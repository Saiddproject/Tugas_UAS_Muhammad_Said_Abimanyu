<?php
/**
 * File: module/artikel/index.php
 */

// --- BLOK PENGAMAN OBJEK ---
if (!isset($artikel)) {
    require_once "class/Database.php";
    require_once "class/Artikel.php";
    $database = new Database();
    $db = $database->getConnection();
    $artikel = new Artikel($db);
}

$data_artikel = $artikel->tampilSemua();
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>

<style>
    /* Animasi & Dasar */
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .content-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        font-family: 'Segoe UI', Roboto, sans-serif;
        margin: 10px;
        animation: slideInUp 0.5s ease-out;
    }

    .card-header-flex {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .card-header-flex h2 {
        font-size: 1.2rem;
        color: #1e293b;
        margin: 0;
        font-weight: 700;
    }

    /* Tabel Modern */
    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table th {
        background: #f8fafc;
        color: #64748b;
        text-align: left;
        padding: 15px;
        font-size: 0.75rem;
        text-transform: uppercase;
        border-bottom: 2px solid #edf2f7;
    }

    .modern-table td {
        padding: 15px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .img-preview {
        width: 70px;
        height: 50px;
        object-fit: cover;
        border-radius: 6px;
    }

    /* Tombol & Badge */
    .badge-category {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 0.7rem;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 600;
    }

    .btn-read {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .btn-read:hover { 
        background: #6366f1; 
        color: #fff; 
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
    }

    /* TOMBOL AKSI - PERBAIKAN */
    .action-group {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
        border: 1px solid transparent;
        min-width: 70px;
    }

    .btn-edit {
        background: #eff6ff;
        color: #2563eb;
        border-color: #bfdbfe;
    }

    .btn-edit:hover {
        background: #2563eb;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
    }

    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(220, 38, 38, 0.2);
    }

    /* Icon untuk tombol */
    .btn-action i {
        font-size: 0.7rem;
    }

    .btn-add {
        background: #4f46e5;
        color: #fff;
        padding: 8px 15px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    .btn-add:hover {
        background: #4338ca;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* RESPONSIVE STRATEGY: Mobile View */
    @media (max-width: 768px) {
        .modern-table thead {
            display: none; /* Sembunyikan header tabel di mobile */
        }

        .modern-table tbody tr {
            display: block;
            padding: 15px;
            border-bottom: 8px solid #f8fafc; /* Pemisah antar baris */
        }

        .modern-table td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border: none;
            text-align: right;
        }

        /* Tambahkan label otomatis untuk setiap data */
        .modern-table td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.7rem;
            margin-right: 15px;
            text-align: left;
        }

        .content-text {
          max-width: 300px; /* Batas lebar teks */
         color: #64748b;
         font-size: 0.85rem;
         line-height: 1.5;
         word-wrap: break-word; /* Memotong kata yang terlalu panjang */
         overflow: visible; /* Memastikan teks tidak tersembunyi */
         white-space: normal; /* Mengizinkan teks turun ke baris baru */
        }

        .img-preview {
            width: 60px;
            height: 40px;
        }
        
        /* Responsive untuk tombol aksi */
        .action-group {
            justify-content: flex-end;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            width: 100%;
        }
        
        .btn-action {
            flex: 0 1 auto;
            min-width: 60px;
            padding: 6px 10px;
        }
        
        /* Sembunyikan teks, tampilkan hanya icon di mobile */
        .btn-action span {
            display: none;
        }
        
        .btn-action i {
            font-size: 0.8rem;
            margin-right: 0;
        }
        
        .btn-read span {
            display: inline;
        }
        
        /* Optional: Tambahkan tooltip untuk tombol di mobile */
        .btn-action[title] {
            position: relative;
        }
        
        .btn-action[title]:hover::after {
            content: attr(title);
            position: absolute;
            bottom: -25px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e293b;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.65rem;
            white-space: nowrap;
            z-index: 10;
        }
    }
</style>

<script>
function konfirmasiHapus(e, id) {
    e.preventDefault();
    
    if(confirm('Apakah Anda yakin ingin menghapus artikel ini?\nTindakan ini tidak dapat dibatalkan.')) {
        window.location.href = 'module/artikel/hapus.php?id=' + id;
    }
}
</script>

<div class="content-card">
    <div class="card-header-flex">
        <h2>Daftar Artikel</h2>
        <?php if ($isAdmin) : ?>
            <a href="artikel/tambah" class="btn-add">+ Artikel Baru</a>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="modern-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align: center;">No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Konten</th>
                    <th>Aksi</th>
                    <?php if ($isAdmin) : ?>
                        <th style="text-align: center;">Admin</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                if ($data_artikel && $data_artikel->num_rows > 0) :
                    while ($row = $data_artikel->fetch_assoc()) : 
                ?>
                <tr>
                    <td data-label="No" style="text-align: center; color: #94a3b8;"><?= $no++; ?></td>
                    <td data-label="Gambar">
                        <?php if(!empty($row['gambar'])): ?>
                            <img src="assets/img/<?= htmlspecialchars($row['gambar']); ?>" class="img-preview" alt="<?= htmlspecialchars($row['judul']); ?>">
                        <?php else: ?>
                            <div style="width:60px; height:40px; background:#f1f5f9; border-radius:6px; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-image" style="color:#cbd5e1;"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td data-label="Judul">
                        <div style="font-weight: 600; color: #1e293b; margin-bottom: 4px;"><?= htmlspecialchars($row['judul']); ?></div>
                        <span class="badge-category"><?= htmlspecialchars($row['kategori']); ?></span>
                    </td>
                    <td data-label="Konten">
                         <div class="content-text">
                             <?= mb_substr(strip_tags($row['isi']), 0, 100) . (strlen(strip_tags($row['isi'])) > 100 ? '...' : ''); ?>
                         </div>
                    </td>
                    <td data-label="Link">
                        <a href="artikel/detail/<?= $row['id']; ?>" class="btn-read">
                            <i class="fas fa-book-open"></i> <span>Baca</span>
                        </a>
                    </td>
                    
                    <?php if ($isAdmin) : ?>
                        <td data-label="Opsi">
                            <div class="action-group">
                                <a href="artikel/ubah/<?= $row['id']; ?>" 
                                   class="btn-action btn-edit"
                                   title="Edit Artikel">
                                    <i class="fas fa-edit"></i>
                                    <span>Edit</span>
                                </a>
                                <a href="javascript:void(0)" 
                                   onclick="konfirmasiHapus(event, <?= $row['id']; ?>)" 
                                   class="btn-action btn-delete"
                                   title="Hapus Artikel">
                                    <i class="fas fa-trash-alt"></i>
                                    <span>Hapus</span>
                                </a>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: #94a3b8;">
                        <div style="display: flex; flex-direction: column; align-items: center; gap: 10px;">
                            <i class="fas fa-newspaper" style="font-size: 2rem; opacity: 0.5;"></i>
                            <div>Tidak ada artikel ditemukan</div>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>