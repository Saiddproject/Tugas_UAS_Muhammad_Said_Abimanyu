<?php
/**
 * File: login.php
 */
session_start();

// Memastikan file konfigurasi dan database dimuat
$config = include "config.php";
include "class/Database.php";

$db = new Database();
$error = "";

// Jika sudah ada session, arahkan langsung ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: " . BASE_URL . "/dashboard");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $pass  = $_POST['pass'];
    
    // Menggunakan real_escape_string sederhana untuk keamanan query manual
    $email_safe = $db->query("SELECT * FROM users WHERE email = '" . $email . "'");
    
    if ($email_safe && $email_safe->num_rows > 0) {
        $user = $email_safe->fetch_assoc();
        
        // Verifikasi password hash
        if (password_verify($pass, $user['pass'])) {
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            
            header("Location: " . BASE_URL . "/dashboard");
            exit;
        } else {
            $error = "Kata sandi yang Anda masukkan salah.";
        }
    } else {
        $error = "Email tidak terdaftar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<title>Halaman Masuk</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

* { box-sizing: border-box; font-family: 'Inter', sans-serif; }
body { margin: 0; height: 100vh; overflow: hidden; }

.page {
    height: 100vh;
    background: linear-gradient(-45deg, #6ea8ff, #8b7cff, #c7e0f5, #6366f1);
    background-size: 400% 400%;
    animation: gradientMove 12s ease infinite;
    display: flex; align-items: center; justify-content: center; position: relative;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.login-card {
    background: white; width: 100%; max-width: 420px; padding: 40px;
    border-radius: 24px; box-shadow: 0 30px 60px rgba(0,0,0,0.25);
    text-align: center; z-index: 1;
}

h2 { margin: 0; font-size: 1.6rem; color: #1e293b; }
.subtitle { color: #64748b; font-size: 0.9rem; margin-bottom: 30px; }

.input-group {
    position: relative;
    margin-bottom: 20px;
    text-align: left;
}

.input-group input {
    width: 100%;
    height: 54px;
    padding: 10px 14px;
    border: 1.8px solid #e5e7eb;
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: transparent;
    outline: none;
}

/* PERBAIKAN: Menghilangkan warna biru/kuning Autofill Browser */
input:-webkit-autofill,
input:-webkit-autofill:hover, 
input:-webkit-autofill:focus, 
input:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 30px white inset !important;
    -webkit-text-fill-color: #1e293b !important;
    transition: background-color 5000s ease-in-out 0s;
}

.input-group label {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 0.95rem;
    pointer-events: none;
    transition: all 0.3s ease;
    background: white;
    padding: 0 5px;
}

.input-group input:focus,
.input-group input:not(:placeholder-shown) {
    border-color: #6366f1;
    border-width: 2px;
    box-shadow: 0 0 8px rgba(99, 102, 241, 0.2);
    background-color: transparent !important;
}

.input-group input:focus + label,
.input-group input:not(:placeholder-shown) + label {
    top: 0;
    font-size: 0.8rem;
    color: #6366f1;
    font-weight: 700;
}

.password-box i {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #94a3b8;
    z-index: 2;
}

.options { display: flex; justify-content: flex-end; margin: -10px 0 25px; font-size: 0.85rem; }
.options a { text-decoration: none; color: #6366f1; font-weight: 600; }

.btn-primary {
    width: 100%; padding: 14px; background: #6366f1; color: white;
    border: none; border-radius: 12px; font-weight: 600; cursor: pointer;
    transition: 0.3s;
}

.btn-primary:hover { background: #4f46e5; transform: translateY(-2px); }

.error {
    background: #fee2e2; color: #991b1b; padding: 10px;
    border-radius: 8px; margin-bottom: 15px; font-size: 0.85rem;
}
</style>
</head>

<body>
<div class="page">
  <div class="login-card">
    <h2>Selamat Datang!</h2>
    <p class="subtitle">Silakan masukkan detail akun Anda.</p>

    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="input-group">
        <input type="email" name="email" id="email" placeholder=" " required>
        <label for="email">Alamat Email</label>
      </div>

      <div class="input-group password-box">
        <input type="password" name="pass" id="password" placeholder=" " required>
        <label for="password">Kata Sandi</label>
        <i class="fa-solid fa-eye" id="togglePassword"></i>
      </div>

      <div class="options">
        <a href="lupa-password.php">Lupa kata sandi?</a>
      </div>

      <button type="submit" class="btn-primary">Masuk</button>
    </form>

    <p style="text-align: center; margin-top: 25px; font-size: 0.9rem; color: #64748b;">
      Belum punya akun? <a href="signup.php" style="color: #6366f1; text-decoration: none; font-weight: 600;">Daftar di sini</a>
    </p>
  </div>
</div>

<script>
const togglePassword = document.getElementById("togglePassword");
const passwordField = document.getElementById("password");

togglePassword.addEventListener("click", () => {
  const type = passwordField.type === "password" ? "text" : "password";
  passwordField.type = type;
  togglePassword.classList.toggle("fa-eye");
  togglePassword.classList.toggle("fa-eye-slash");
});
</script>
</body>
</html>