<?php
session_start();
if (!isset($_SESSION['reset_email'])) { 
    header("Location: lupa-password.php"); 
    exit; 
}

include "class/Database.php";
$db = new Database();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pass = $_POST['pass'];
    $confirm_pass = $_POST['confirm_pass'];

    if ($pass === $confirm_pass) {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];
        
        // Menggunakan method update dari class Database agar lebih aman
        $update = $db->query("UPDATE users SET pass = '$hashed_password' WHERE email = '$email'");
        
        if ($update) {
            unset($_SESSION['reset_email']);
            echo "<script>alert('Sandi berhasil diubah!'); window.location='login.php';</script>";
            exit;
        }
    } else {
        $message = "<div class='error'>Konfirmasi sandi tidak cocok!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f4f7ff; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        
        /* Container untuk input dan icon */
        .password-field { position: relative; margin: 10px 0; }
        
        input { width: 100%; padding: 12px; padding-right: 40px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-size: 14px; }
        
        /* Style untuk Icon Mata */
        .toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #94a3b8; transition: 0.3s; }
        .toggle-password:hover { color: #6366f1; }
        
        .btn { width: 100%; padding: 12px; background: #22c55e; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; margin-top: 10px; transition: 0.3s; }
        .btn:hover { background: #16a34a; }
        
        .error { color: #ef4444; font-size: 14px; margin-bottom: 10px; background: #fee2e2; padding: 10px; border-radius: 8px; }
        h2 { color: #1e293b; margin-top: 0; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Sandi Baru</h2>
        <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">Masukkan kata sandi baru Anda.</p>
        
        <?= $message ?>
        
        <form method="POST">
            <div class="password-field">
                <input type="password" name="pass" id="pass" placeholder="Kata Sandi Baru" required>
                <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('pass', this)"></i>
            </div>
            
            <div class="password-field">
                <input type="password" name="confirm_pass" id="confirm_pass" placeholder="Konfirmasi Kata Sandi" required>
                <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('confirm_pass', this)"></i>
            </div>
            
            <button type="submit" class="btn">Simpan Perubahan</button>
        </form>
    </div>

    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>
</html>