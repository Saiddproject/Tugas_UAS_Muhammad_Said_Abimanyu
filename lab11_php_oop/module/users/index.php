<?php
/**
 * Keamanan: Hanya Admin yang boleh mengakses halaman manajemen user
 */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak! Halaman ini hanya untuk Administrator.'); window.location='/lab11_php_oop/dashboard';</script>";
    exit;
}

$db = new Database();
$result = $db->query("SELECT * FROM users ORDER BY id DESC");
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .premium-wrapper { 
        animation: slideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1); 
        padding: 15px; 
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    
    .glass-panel {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        padding: 30px;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .user-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
    .user-table th { color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; padding: 15px; text-align: left; font-weight: 800; }
    
    .user-table td { background: #fff; padding: 18px 15px; border-top: 1px solid #f1f5f9; border-bottom: 1px solid #f1f5f9; transition: 0.3s; }
    .user-table td:first-child { border-left: 1px solid #f1f5f9; border-radius: 16px 0 0 16px; }
    .user-table td:last-child { border-right: 1px solid #f1f5f9; border-radius: 0 16px 16px 0; }
    
    .user-table tr:hover td { background: #f8fafc; transform: scale(1.002); }

    /* Badge Style */
    .badge-role {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 4px 10px; border-radius: 8px; font-size: 0.7rem; font-weight: 800;
        text-transform: uppercase;
    }
    .role-admin { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }
    .role-user { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }

    .badge-hobi { background: #f1f5f9; color: #475569; padding: 4px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; display: inline-block; margin-top: 8px; border: 1px solid #e2e8f0; }
    .text-alamat { color: #64748b; font-size: 0.8rem; line-height: 1.5; margin-top: 5px; display: block; max-width: 250px; }
    
    .btn-create {
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: white; padding: 14px 28px; border-radius: 14px; text-decoration: none;
        font-weight: 700; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); 
        display: inline-flex; align-items: center; gap: 10px; transition: 0.3s;
    }
    .btn-create:hover { transform: translateY(-3px); box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3); color: white; }

    .action-btn { width: 40px; height: 40px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: 0.3s; border: none; cursor: pointer; }
    .btn-edit { background: #eef2ff; color: #6366f1; }
    .btn-edit:hover { background: #6366f1; color: white; transform: rotate(-8deg); }
    .btn-delete { background: #fff1f2; color: #ef4444; }
    .btn-delete:hover { background: #ef4444; color: white; transform: rotate(8deg); }
    
    @keyframes slideIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    /* ========== RESPONSIVE MOBILE LUXURY ========== */
    @media (max-width: 768px) {
        .glass-panel { padding: 20px 15px; border-radius: 20px; }
        .header-section { flex-direction: column; align-items: stretch !important; gap: 20px; text-align: center; }
        .btn-create { width: 100%; justify-content: center; padding: 16px; }

        .user-table, .user-table thead, .user-table tbody, .user-table th, .user-table td, .user-table tr { display: block; }
        .user-table thead { display: none; } 
        
        .user-table tr {
            margin-bottom: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            background: #fff;
            padding: 15px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.04);
            position: relative;
            overflow: hidden;
        }

        .user-table tr::before {
            content: ""; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: #6366f1;
        }

        .user-table td {
            border: none !important;
            padding: 8px 10px !important;
            text-align: right;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.9rem;
        }

        .user-table td::before {
            content: attr(data-label);
            font-size: 0.65rem;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .text-alamat { max-width: 180px; text-align: right; margin-left: auto; }
        .action-btn { width: 48%; height: 50px; border-radius: 14px; }
        .user-table td:last-child { border-top: 1px solid #f1f5f9 !important; margin-top: 15px; padding-top: 15px !important; }
    }
</style>

<div class="premium-wrapper">
    <div class="glass-panel">
        <div class="header-section" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div>
                <h2 style="margin: 0; font-weight: 800; color: #0f172a; font-size: 1.75rem; letter-spacing: -0.5px;">Manajemen User</h2>
                <p style="color: #64748b; font-size: 0.95rem; margin-top: 5px;">Kelola hak akses dan informasi personal pengguna.</p>
            </div>
            <a href="/lab11_php_oop/users/tambah" class="btn-create">
                <i class="fas fa-plus-circle"></i> Tambah User Baru
            </a>
        </div>

        <table class="user-table">
            <thead>
                <tr>
                    <th>Informasi & Alamat</th>
                    <th>Kontak & Role</th>
                    <th>Atribut & Hobi</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="Nama & Alamat">
                        <div style="font-weight: 800; color: #0f172a; font-size: 1.05rem;"><?= htmlspecialchars($row['nama']); ?></div>
                        <span class="text-alamat">
                            <i class="fas fa-map-marker-alt" style="color: #6366f1; margin-right: 4px;"></i> 
                            <?= htmlspecialchars($row['alamat']); ?>
                        </span>
                    </td>
                    <td data-label="Kontak & Role">
                        <div style="color: #334155; font-weight: 600; font-size: 0.9rem;"><?= htmlspecialchars($row['email']); ?></div>
                        <div style="margin-top: 8px;">
                            <span class="badge-role <?= ($row['role'] ?? 'user') === 'admin' ? 'role-admin' : 'role-user' ?>">
                                <i class="fas <?= ($row['role'] ?? 'user') === 'admin' ? 'fa-shield-alt' : 'fa-user' ?>"></i>
                                <?= strtoupper($row['role'] ?? 'user'); ?>
                            </span>
                        </div>
                    </td>
                    <td data-label="Atribut & Hobi">
                        <div style="display: flex; gap: 6px; align-items: center;">
                            <span style="background: #f8fafc; padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; color: #475569; font-weight: 700; border: 1px solid #e2e8f0;">
                                <?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </span>
                            <span style="font-size: 0.75rem; color: #94a3b8; font-weight: 500;">• <?= htmlspecialchars($row['agama']); ?></span>
                        </div>
                        <div class="badge-hobi">
                            <i class="fas fa-shapes" style="font-size: 0.7rem; margin-right: 4px;"></i> 
                            <?= htmlspecialchars($row['hobi']); ?>
                        </div>
                    </td>
                    <td data-label="Opsi Pengelola">
                        <div style="display: flex; gap: 12px; justify-content: center;">
                            <a href="/lab11_php_oop/users/edit/<?= $row['id']; ?>" class="action-btn btn-edit" title="Edit Pengguna">
                                <i class="fas fa-pen-nib"></i>
                            </a>
                            <a href="/lab11_php_oop/users/hapus/<?= $row['id']; ?>" class="action-btn btn-delete confirm-del" title="Hapus Pengguna">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    document.querySelectorAll('.confirm-del').forEach(btn => {
        btn.onclick = (e) => { 
            if(!confirm('PERINGATAN: Hapus data pengguna ini secara permanen? Tindakan ini tidak dapat dibatalkan.')) {
                e.preventDefault(); 
            }
        };
    });
</script>