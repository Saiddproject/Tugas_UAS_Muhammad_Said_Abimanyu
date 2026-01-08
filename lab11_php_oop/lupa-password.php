<?php
session_start();
$config = include "config.php";
include "class/Database.php";
$db = new Database();
$message = "";

if ($_POST) {
    $email = $_POST['email'];
    $result = $db->query("SELECT * FROM users WHERE email = '$email'");

    if ($result && $result->num_rows > 0) {
        // Simulasi: Karena di localhost, kita langsung alihkan ke halaman reset
        // Dalam aplikasi nyata, Anda harus mengirim link via email di sini
        $_SESSION['reset_email'] = $email;
        header("Location: reset-password.php");
        exit;
    } else {
        $message = "<div class='error'>Email tidak ditemukan!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Kata Sandi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; background: #f4f7ff; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #6366f1; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .error { color: #ef4444; font-size: 0.85rem; margin-bottom: 10px; }
        a { text-decoration: none; color: #6366f1; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Atur Ulang Sandi</h2>
        <p style="color: #64748b; font-size: 0.9rem;">Masukkan email akun Anda untuk melanjutkan.</p>
        <?= $message ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Alamat Email" required>
            <button type="submit" class="btn">Verifikasi Email</button>
        </form>
        <p><a href="login.php">Kembali ke Login</a></p>
    </div>
</body>
</html>