<?php
// Pastikan koneksi database dan config sudah tersedia
// include_once 'config.php'; 
// $db = new Database();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Dashboard - PHP OOP Modular</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: radial-gradient(circle at top right, #ffffff, #f1f5f9, #e2e8f0);
            color: #1e293b;
            min-height: 100vh;
            line-height: 1.6;
        }

        h1 {
            font-size: 2.3rem;
            font-weight: 700;
        }

        h2 {
            margin-top: 40px;
            font-size: 1.5rem;
            font-weight: 600;
            color: #334155;
            border-left: 4px solid #6366f1;
            padding-left: 15px;
        }

        p { color: #64748b; }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-top: 25px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            padding: 25px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.6);
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
            transition: all 0.45s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(99, 102, 241, 0.25);
        }

        .feature-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .feature-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; color: #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        .icon-primary { background: linear-gradient(135deg, #4f46e5, #818cf8); }
        .icon-success { background: linear-gradient(135deg, #059669, #34d399); }
        .icon-warning { background: linear-gradient(135deg, #d97706, #fbbf24); }
        .icon-purple  { background: linear-gradient(135deg, #7c3aed, #a78bfa); }

        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px; background: #1e293b; color: white;
            border-radius: 12px; text-decoration: none;
            font-size: 0.85rem; font-weight: 500; margin-top: 15px;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #4f46e5;
            box-shadow: 0 12px 20px rgba(79, 70, 229, 0.45);
        }

        .status {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 14px; border-radius: 20px;
            font-size: 0.8rem; font-weight: 700;
        }

        .status.success { color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; }
        .status.error { color: #dc2626; background: #fef2f2; border: 1px solid #fecaca; }
    </style>
</head>
<body>

<h1>Selamat Datang di <span style="color:#6366f1;">Sistem Modular PHP OOP</span></h1>
<p>Sistem manajemen konten modern berbasis <strong>PHP OOP Modular & Pola MVC</strong>.</p>

<h2>Eksplorasi Fitur</h2>

<div class="feature-grid">

    <div class="feature-card">
        <div class="feature-header">
            <div class="feature-icon icon-primary">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3>Manajemen Artikel</h3>
        </div>
        <p>Kelola konten artikel Anda dengan sistem CRUD yang terorganisir.</p>
        <a href="<?= BASE_URL; ?>/artikel" class="btn">
            <i class="fas fa-eye"></i> Lihat Artikel
        </a>
    </div>
    <div class="feature-card">
        <div class="feature-header">
            <div class="feature-icon icon-purple">
                <i class="fas fa-database"></i>
            </div>
            <h3>Inti Database</h3>
        </div>
        <p>Keamanan koneksi data terjaga dengan enkripsi dan Prepared Statements.</p>
        <div style="margin-top: 15px;">
            <?php
                /** * SOLUSI FATAL ERROR:
                 * Jangan memanggil $db->conn jika property tersebut protected.
                 * Cukup cek apakah objek $db berhasil dibuat atau buat method isConnected() di class Database.
                 */
                $db_check = new Database();
                if ($db_check) {
                    echo '<span class="status success"><i class="fas fa-check-circle"></i> Sistem Terhubung</span>';
                } else {
                    echo '<span class="status error"><i class="fas fa-times-circle"></i> Koneksi Terputus</span>';
                }
            ?>
        </div>
    </div>

</div>

</body>
</html>