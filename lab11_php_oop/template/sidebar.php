<?php
// Memastikan session dimulai untuk mengambil data user
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * PERBAIKAN UTAMA:
 * Menggunakan konstanta BASE_URL yang didefinisikan di config.php.
 * Jika tidak ada, maka menggunakan folder default.
 */
$baseUrl = defined('BASE_URL') ? BASE_URL : '/lab11_php_oop';
$user_role = $_SESSION['role'] ?? 'user';
$user_name = $_SESSION['nama'] ?? 'Guest';
$showSidebar = true; 

/**
 * PERBAIKAN LOGIC ACTIVE LINK:
 * Mendapatkan path bersih untuk membandingkan menu mana yang sedang aktif.
 */
$current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Menghapus trailing slash agar pembandingan lebih konsisten
$current_path = rtrim($current_path, '/');
$baseUrlClean = rtrim($baseUrl, '/');
?>

<?php if ($showSidebar): ?>
<button class="mobile-nav-toggle" id="navToggle" aria-label="Menu">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="mainSidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="brand-text">
                <h3>Project<span>Panel</span></h3>
                <small>PHP OOP Modular</small>
            </div>
        </div>
    </div>
    
    <div class="sidebar-menu">
        <div class="sidebar-section">
            <span class="section-title">Main Dashboard</span>
            <ul>
                <li>
                    <a href="<?= $baseUrl ?>/" class="nav-link <?= ($current_path == $baseUrlClean) ? 'active' : '' ?>">
                        <i class="fas fa-home"></i>
                        <span class="sidebar-text">Home</span>
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/dashboard" class="nav-link <?= (strpos($current_path, '/dashboard') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-tachometer-alt"></i>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/profile" class="nav-link <?= (strpos($current_path, '/profile') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-user-circle"></i>
                        <span class="sidebar-text">Profile</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <span class="section-title">Manajemen Konten</span>
            <ul>
                <li>
                    <a href="<?= $baseUrl ?>/artikel" class="nav-link <?= (strpos($current_path, '/artikel') !== false && strpos($current_path, '/tambah') === false) ? 'active' : '' ?>">
                        <i class="fas fa-file-signature"></i>
                        <span class="sidebar-text">Artikel</span>
                    </a>
                </li>
                <?php if ($user_role === 'admin'): ?>
                <li>
                    <a href="<?= $baseUrl ?>/artikel/tambah" class="nav-link <?= (strpos($current_path, '/artikel/tambah') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-plus-square"></i>
                        <span class="sidebar-text">Tambah Artikel</span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>

        <?php if ($user_role === 'admin'): ?>
        <div class="sidebar-section">
            <span class="section-title">Manajemen User</span>
            <ul>
                <li>
                    <a href="<?= $baseUrl ?>/users" class="nav-link <?= (strpos($current_path, '/users') !== false && strpos($current_path, '/tambah') === false) ? 'active' : '' ?>">
                        <i class="fas fa-users-cog"></i>
                        <span class="sidebar-text">Data User</span>
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/users/tambah" class="nav-link <?= (strpos($current_path, '/users/tambah') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-user-plus"></i>
                        <span class="sidebar-text">Tambah User</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-section">
            <span class="section-title">Sistem & Pengaturan</span>
            <ul>
                <li>
                    <a href="<?= $baseUrl ?>/settings" class="nav-link <?= (strpos($current_path, '/settings') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-sliders-h"></i>
                        <span class="sidebar-text">Settings</span>
                    </a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="sidebar-footer">
        <div class="user-profile-card">
            <div class="avatar-box">
                <i class="fas <?= $user_role === 'admin' ? 'fa-user-shield' : 'fa-user' ?>"></i>
            </div>
            <div class="user-info">
                <strong><?= htmlspecialchars($user_name) ?></strong>
                <small><?= ucfirst($user_role) ?></small>
            </div>
        </div>
        <a href="<?= $baseUrl ?>/logout.php" onclick="return confirm('Apakah Anda yakin ingin keluar?')" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --sidebar-bg: #0f172a;
        --sidebar-accent: #6366f1;
        --sidebar-width: 260px;
        --text-main: #f8fafc;
        --text-dim: #94a3b8;
        --hover-bg: rgba(255, 255, 255, 0.05);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar * { box-sizing: border-box; }

    .sidebar {
        width: var(--sidebar-width);
        background: var(--sidebar-bg);
        color: var(--text-main);
        height: 100vh;
        position: fixed;
        left: 0; top: 0;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        transition: var(--transition);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .sidebar-header { padding: 30px 20px; flex-shrink: 0; }
    .sidebar-brand { display: flex; align-items: center; gap: 12px; }
    
    .brand-logo {
        width: 38px; height: 38px;
        background: linear-gradient(135deg, #6366f1, #4338ca);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
    }

    .brand-text h3 { margin: 0; font-size: 1.1rem; font-weight: 700; color: white; }
    .brand-text h3 span { color: var(--sidebar-accent); }
    .brand-text small { font-size: 0.65rem; color: var(--text-dim); text-transform: uppercase; letter-spacing: 1px; }

    .sidebar-menu {
        flex: 1;
        overflow-y: auto;
        padding: 0 15px;
        scrollbar-width: thin;
        scrollbar-color: var(--hover-bg) transparent;
    }

    .sidebar-section { margin-bottom: 25px; }
    .section-title {
        display: block; padding: 0 15px 10px;
        font-size: 0.7rem; font-weight: 700; color: var(--text-dim);
        text-transform: uppercase; letter-spacing: 1.5px;
    }

    .sidebar-section ul { list-style: none; padding: 0; margin: 0; }

    .nav-link {
        display: flex; align-items: center;
        padding: 12px 15px;
        color: var(--text-dim);
        text-decoration: none;
        border-radius: 10px;
        margin-bottom: 4px;
        transition: var(--transition);
        font-size: 0.9rem;
    }

    .nav-link i { width: 20px; font-size: 1.1rem; margin-right: 12px; text-align: center; }

    .nav-link:hover {
        background: var(--hover-bg);
        color: var(--text-main);
        padding-left: 20px;
    }

    .nav-link.active {
        background: var(--sidebar-accent);
        color: #fff;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .sidebar-footer {
        padding: 20px;
        background: rgba(0, 0, 0, 0.2);
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        flex-shrink: 0;
    }

    .user-profile-card {
        display: flex; align-items: center; gap: 12px;
        margin-bottom: 15px; padding: 10px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 12px;
    }

    .avatar-box {
        width: 35px; height: 35px;
        background: #1e293b;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        color: var(--sidebar-accent);
    }

    .user-info strong { display: block; font-size: 0.85rem; color: #fff; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 130px; }
    .user-info small { font-size: 0.75rem; color: var(--text-dim); }

    .logout-btn {
        display: flex; align-items: center; justify-content: center;
        gap: 8px; padding: 12px;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        text-decoration: none; border-radius: 10px;
        font-size: 0.9rem; font-weight: 600;
        transition: var(--transition);
    }

    .logout-btn:hover {
        background: #ef4444;
        color: #fff;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .mobile-nav-toggle {
        display: none;
        position: fixed;
        top: 15px; left: 15px;
        z-index: 1100;
        width: 45px; height: 45px;
        background: var(--sidebar-bg);
        color: white; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .sidebar-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(4px);
        z-index: 999;
    }

    @media (max-width: 1024px) {
        .sidebar { transform: translateX(-100%); }
        .sidebar.active { transform: translateX(0); box-shadow: 20px 0 40px rgba(0,0,0,0.4); }
        .mobile-nav-toggle { display: flex; align-items: center; justify-content: center; }
        .sidebar-overlay.show { display: block; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('mainSidebar');
    const navToggle = document.getElementById('navToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if(navToggle) {
        navToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        });
    }

    if(overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        });
    }
});
</script>
<?php endif; ?>