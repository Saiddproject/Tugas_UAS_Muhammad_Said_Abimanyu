<?php
// Memulai session di baris paling atas
session_start();

// Pastikan file config.php mendefinisikan BASE_URL
include_once 'config.php';

// Perbaikan: Pastikan path ke folder class benar (perhatikan case-sensitive)
if (file_exists('class/Database.php')) {
    include_once 'class/Database.php';
} else {
    die("Fatal Error: File class/Database.php tidak ditemukan.");
}

$db = new Database();
$message = "";

// Cek jika user sudah login, arahkan ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: " . BASE_URL . "/dashboard");
    exit;
}

if (isset($_POST['signup'])) {
    // Proteksi input sederhana (Gunakan mysqli_real_escape_string jika class Database mendukungnya)
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['pass'], PASSWORD_BCRYPT); 
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "";
    $alamat = $_POST['alamat'];
    $role = 'user';

    // Cek duplikasi email
    $check_email = $db->query("SELECT * FROM users WHERE email = '$email'");
    if ($check_email && $check_email->num_rows > 0) {
        $message = "<div class='alert error'>Email sudah digunakan! Silakan gunakan email lain.</div>";
    } else {
        $sql = "INSERT INTO users (nama, email, pass, role, jenis_kelamin, agama, hobi, alamat) 
                VALUES ('$nama', '$email', '$pass', '$role', '$jenis_kelamin', '$agama', '$hobi', '$alamat')";
        
        if ($db->query($sql)) {
            header("Location: login.php?status=success");
            exit();
        } else {
            $message = "<div class='alert error'>Gagal mendaftar. Silakan coba lagi.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Modular</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', sans-serif; }
        :root { --primary: #6366f1; }
        
        body {
            background: linear-gradient(-45deg, #6ea8ff, #8b7cff, #c7e0f5, #6366f1);
            background-size: 400% 400%;
            animation: gradientMove 12s ease infinite;
            display: flex; justify-content: center; align-items: center;
            min-height: 100vh; margin: 0; padding: 40px 20px;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .signup-card {
            background: white; padding: 40px; border-radius: 24px;
            width: 100%; max-width: 480px; box-shadow: 0 30px 60px rgba(0,0,0,0.2);
            z-index: 1;
        }

        h2 { text-align: center; color: #1e293b; margin: 0; font-size: 1.6rem; }
        .subtitle { text-align: center; color: #64748b; margin-bottom: 30px; font-size: 0.9rem; }

        .input-group { position: relative; margin-bottom: 20px; }
        
        .input-group input, .input-group select, .input-group textarea {
            width: 100%; padding: 14px; border: 1.8px solid #e5e7eb;
            border-radius: 12px; font-size: 0.95rem; transition: all 0.3s ease;
            background: white; outline: none;
        }

        /* Label Floating */
        .input-group label.floating {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; font-size: 0.95rem; pointer-events: none;
            transition: all 0.3s ease; background: white; padding: 0 5px;
        }

        /* Khusus Textarea label positioning */
        .input-group textarea + label.floating { top: 25px; }

        /* Animasi Label Saat Fokus atau Terisi */
        .input-group input:focus + label.floating,
        .input-group input:not(:placeholder-shown) + label.floating,
        .input-group select:focus + label.floating,
        .input-group select:not([value=""]) + label.floating,
        .input-group textarea:focus + label.floating,
        .input-group textarea:not(:placeholder-shown) + label.floating {
            top: 0; font-size: 0.8rem; color: var(--primary); font-weight: 700; transform: translateY(-50%);
        }

        .input-group input:focus, .input-group select:focus, .input-group textarea:focus {
            border-color: var(--primary); box-shadow: 0 0 8px rgba(99, 102, 241, 0.2);
        }

        .static-label { display: block; font-size: 0.85rem; font-weight: 600; color: #334155; margin-bottom: 8px; text-align: left; }
        .row-group { display: flex; flex-wrap: wrap; gap: 15px; font-size: 0.85rem; margin-bottom: 20px; justify-content: flex-start; }

        .btn-signup {
            width: 100%; padding: 14px; background: var(--primary); color: white;
            border: none; border-radius: 12px; font-weight: 600; cursor: pointer;
            transition: 0.3s; margin-top: 10px;
        }
        .btn-signup:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); }

        .alert { padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; text-align: center; }
        .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        
        .footer-link { text-align: center; margin-top: 25px; font-size: 0.9rem; color: #64748b; }
        .footer-link a { color: var(--primary); text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<div class="signup-card">
    <h2>Daftar Akun</h2>
    <p class="subtitle">Silakan lengkapi data diri Anda</p>
    
    <?= $message ?>

    <form action="" method="POST">
        <div class="input-group">
            <input type="text" name="nama" id="nama" placeholder=" " required>
            <label for="nama" class="floating">Nama Lengkap</label>
        </div>

        <div class="input-group">
            <input type="email" name="email" id="email" placeholder=" " required>
            <label for="email" class="floating">Alamat Email</label>
        </div>

        <div class="input-group">
            <input type="password" name="pass" id="pass" placeholder=" " required>
            <label for="pass" class="floating">Kata Sandi</label>
        </div>

        <label class="static-label">Jenis Kelamin</label>
        <div class="row-group">
            <label style="font-weight: normal; cursor: pointer;"><input type="radio" name="jenis_kelamin" value="L" required> Laki-laki</label>
            <label style="font-weight: normal; cursor: pointer;"><input type="radio" name="jenis_kelamin" value="P"> Perempuan</label>
        </div>

        <div class="input-group">
            <select name="agama" id="agama" required>
                <option value="" selected disabled hidden></option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            </select>
            <label for="agama" class="floating">Pilih Agama</label>
        </div>

        <label class="static-label">Hobi</label>
        <div class="row-group">
            <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="hobi[]" value="Coding"> Coding</label>
            <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
            <label style="font-weight: normal; cursor: pointer;"><input type="checkbox" name="hobi[]" value="Gaming"> Gaming</label>
        </div>

        <div class="input-group">
            <textarea name="alamat" id="alamat" rows="3" placeholder=" " required></textarea>
            <label for="alamat" class="floating">Alamat Lengkap</label>
        </div>

        <button type="submit" name="signup" class="btn-signup">Daftar Sekarang</button>
    </form>

    <div class="footer-link">
        Sudah memiliki akun? <a href="login.php">Masuk sekarang</a>
    </div>
</div>

</body>
</html>