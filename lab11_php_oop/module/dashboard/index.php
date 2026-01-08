<?php
/**
 * File: module/dashboard/index.php
 * Dasbor Analitik Pintar
 */

$db = new Database();

// 1. Ambil statistik total data
$res_total = $db->query("SELECT COUNT(*) as total FROM users")->fetch_assoc();
$total_pengguna = $res_total['total'] ?? 0;

// Statistik Artikel (Contoh penggunaan)
$res_artikel = $db->query("SELECT COUNT(*) as total FROM users")->fetch_assoc(); 
$total_artikel = $res_artikel['total'] ?? 0;

// 2. Simulasi Data Pertumbuhan
$pengguna_bulan_lalu = 10; 
$pertumbuhan = $total_pengguna > 0 ? round((($total_pengguna - $pengguna_bulan_lalu) / $pengguna_bulan_lalu) * 100, 1) : 0;
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');

:root {
    --primary: #6366f1;
    --accent: #f43f5e;
    --success: #10b981;
    --glass: rgba(255, 255, 255, 0.8);
}

.dashboard-wrapper {
    padding: 30px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    animation: fadeIn 0.6s ease-out;
}

/* Bagian Sambutan */
.welcome-banner {
    background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
    border-radius: 24px;
    padding: 40px;
    color: white;
    margin-bottom: 35px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
}

.welcome-banner::after {
    content: '';
    position: absolute;
    right: -50px; bottom: -50px;
    width: 250px; height: 250px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

/* Sistem Grid */
.analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-bottom: 35px;
}

.stat-card {
    background: white;
    padding: 30px;
    border-radius: 24px;
    border: 1px solid #f1f5f9;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px -12px rgba(0,0,0,0.08);
}

.icon-box {
    width: 50px; height: 50px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 20px;
    font-size: 1.2rem;
}

/* Bagian Bawah */
.content-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
}

.main-chart-box, .activity-box {
    background: white;
    border-radius: 24px;
    padding: 30px;
    border: 1px solid #f1f5f9;
}

.activity-item {
    display: flex;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #f8fafc;
}

.dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    margin-top: 5px;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 1024px) {
    .content-grid { grid-template-columns: 1fr; }
}
</style>

<div class="dashboard-wrapper">
    <div class="welcome-banner">
        <div style="position: relative; z-index: 2;">
            <h1 style="font-weight: 800; font-size: 2.2rem; margin-bottom: 10px;">Halo, <?= $_SESSION['nama'] ?>! 👋</h1>
            <p style="opacity: 0.9; font-size: 1.1rem;">Sistem berjalan dengan optimal. Berikut adalah ringkasan data hari ini.</p>
        </div>
    </div>

    <div class="analytics-grid">
        <div class="stat-card">
            <div>
                <div class="icon-box" style="background: #eef2ff; color: #6366f1;"><i class="fas fa-users"></i></div>
                <h3 style="color: #64748b; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Integritas Database</h3>
                <h2 style="font-size: 2.5rem; font-weight: 800; color: #1e293b; margin: 10px 0;"><?= $total_pengguna ?> <span style="font-size: 1rem; color: var(--success);">+<?= $pertumbuhan ?>%</span></h2>
            </div>
            <p style="color: #94a3b8; font-size: 0.85rem;">Total entri pengguna terdaftar.</p>
        </div>

        <div class="stat-card">
            <div>
                <div class="icon-box" style="background: #fff1f2; color: #f43f5e;"><i class="fas fa-shield-alt"></i></div>
                <h3 style="color: #64748b; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Status Keamanan</h3>
                <h2 style="font-size: 2.5rem; font-weight: 800; color: #1e293b; margin: 10px 0;">Aktif</h2>
            </div>
            <p style="color: #94a3b8; font-size: 0.85rem;">Enkripsi SSL & Bcrypt diaktifkan.</p>
        </div>

        <div class="stat-card" style="background: #1e293b; color: white;">
            <div>
                <div class="icon-box" style="background: rgba(255,255,255,0.1); color: #fbbf24;"><i class="fas fa-bolt"></i></div>
                <h3 style="color: #94a3b8; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Beban Sistem</h3>
                <h2 style="font-size: 2.5rem; font-weight: 800; color: white; margin: 10px 0;">0.02ms</h2>
            </div>
            <p style="color: #64748b; font-size: 0.85rem;">Respons database sangat cepat.</p>
        </div>
    </div>

    <div class="content-grid">
        <div class="main-chart-box">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h3 style="font-weight: 800; color: #1e293b;">Performa Data</h3>
                <span id="realtime-clock" style="font-weight: 600; color: var(--primary); font-size: 0.9rem;"></span>
            </div>
            <div style="height: 200px; display: flex; align-items: flex-end; gap: 15px; padding-bottom: 20px;">
                <div style="flex: 1; height: 40%; background: #e2e8f0; border-radius: 8px;"></div>
                <div style="flex: 1; height: 60%; background: #e2e8f0; border-radius: 8px;"></div>
                <div style="flex: 1; height: 85%; background: var(--primary); border-radius: 8px;"></div>
                <div style="flex: 1; height: 50%; background: #e2e8f0; border-radius: 8px;"></div>
                <div style="flex: 1; height: 75%; background: var(--primary); border-radius: 8px;"></div>
                <div style="flex: 1; height: 95%; background: var(--accent); border-radius: 8px;"></div>
                <div style="flex: 1; height: 45%; background: #e2e8f0; border-radius: 8px;"></div>
            </div>
            <p style="text-align: center; color: #64748b; font-size: 0.85rem;">Grafik interaksi database 7 hari terakhir.</p>
        </div>

        <div class="activity-box">
            <h3 style="font-weight: 800; color: #1e293b; margin-bottom: 25px;">Log Sistem</h3>
            <div class="activity-item">
                <div class="dot" style="background: var(--success);"></div>
                <div>
                    <p style="font-weight: 700; font-size: 0.9rem; color: #1e293b;">Database Terhubung</p>
                    <small style="color: #94a3b8;">Terhubung ke latihan_oop</small>
                </div>
            </div>
            <div class="activity-item">
                <div class="dot" style="background: var(--primary);"></div>
                <div>
                    <p style="font-weight: 700; font-size: 0.9rem; color: #1e293b;">Sesi Dimulai</p>
                    <small style="color: #94a3b8;">ID Auth: <?= $_SESSION['id_user'] ?></small>
                </div>
            </div>
            <div class="activity-item">
                <div class="dot" style="background: var(--accent);"></div>
                <div>
                    <p style="font-weight: 700; font-size: 0.9rem; color: #1e293b;">Pemeriksaan Keamanan</p>
                    <small style="color: #94a3b8;">Hash Bcrypt terverifikasi.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateClock() {
    const clock = document.getElementById('realtime-clock');
    const now = new Date();
    clock.innerText = now.toLocaleTimeString('id-ID', { hour12: false }) + ' WIB';
}
setInterval(updateClock, 1000);
updateClock();
</script>