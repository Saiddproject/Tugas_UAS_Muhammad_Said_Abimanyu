<?php
/**
 * Proteksi Halaman: Hanya Admin yang boleh mengakses form Tambah/Edit User
 */
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo "<script>alert('Akses Ditolak!'); window.location='/lab11_php_oop/dashboard';</script>";
    exit;
}

$db = new Database();
$id_user = isset($segments[2]) ? $segments[2] : null;
$is_edit = !empty($id_user);

// Ambil data jika mode Edit
$val = $is_edit ? $db->query("SELECT * FROM users WHERE id = '$id_user'")->fetch_assoc() : [];

$form = new Form("", $is_edit ? "Update User" : "Register New User");

if ($_POST) {
    $data = [
        'nama'          => $_POST['nama'],
        'email'         => $_POST['email'],
        'role'          => $_POST['role'], 
        'jenis_kelamin' => $_POST['jenis_kelamin'],
        'agama'         => $_POST['agama'],
        // Gabungkan array hobi menjadi string untuk disimpan di database
        'hobi'          => isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "",
        'alamat'        => $_POST['alamat']
    ];
    
    // Hash password jika diisi (untuk user baru wajib, untuk edit jika ingin ganti saja)
    if(!empty($_POST['pass'])) {
        $data['pass'] = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    }

    $res = $is_edit ? $db->update('users', $data, "id = '$id_user'") : $db->insert('users', $data);
    
    if($res) {
        echo "<script>alert('Data berhasil disimpan!'); window.location='/lab11_php_oop/users';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.');</script>";
    }
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
/* Container Utama */
.form-box { 
    background: #ffffff; 
    border-radius: 30px; 
    padding: 50px; 
    max-width: 850px; 
    margin: 40px auto; 
    box-shadow: 0 20px 70px -15px rgba(99, 102, 241, 0.15); 
    border: 1px solid rgba(241, 245, 249, 0.8);
    position: relative;
    box-sizing: border-box; 
}

.form-box::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 6px;
    background: linear-gradient(90deg, #6366f1, #a855f7);
    border-radius: 30px 30px 0 0;
}

.form-box table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 18px;
}

.form-box td:first-child {
    width: 30%;
    padding-right: 25px;
    text-align: right;
    vertical-align: middle;
    font-weight: 700;
    color: #475569;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.form-box td:last-child {
    width: 70%;
}

/* Styling Input */
input[type="text"], 
input[type="password"], 
select, 
textarea { 
    width: 100%; 
    padding: 16px 20px; 
    border: 2px solid #f1f5f9; 
    border-radius: 16px; 
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
    background: #f8fafc;
    font-size: 0.95rem;
    color: #1e293b;
    font-weight: 500;
    box-sizing: border-box;
}

input:focus, select:focus, textarea:focus { 
    border-color: #6366f1; 
    outline: none; 
    background: #ffffff; 
    box-shadow: 0 0 0 5px rgba(99, 102, 241, 0.08); 
    transform: translateY(-2px);
}

.password-container {
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
}

.toggle-password {
    position: absolute;
    right: 20px;
    cursor: pointer;
    color: #94a3b8;
    z-index: 10;
    transition: 0.3s;
}

.toggle-password:hover {
    color: #6366f1;
}

.form-box label {
    font-weight: 600;
    color: #475569;
    font-size: 0.9rem;
    margin-right: 15px;
    cursor: pointer;
    display: inline-block;
}

input[type="submit"] {
    background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); 
    color: #ffffff; 
    border: none; 
    padding: 20px; 
    border-radius: 18px; 
    font-weight: 700; 
    font-size: 1.1rem;
    width: 100%; 
    cursor: pointer; 
    margin-top: 20px; 
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 25px rgba(67, 56, 202, 0.25);
}

input[type="submit"]:hover { 
    transform: translateY(-4px) scale(1.01); 
    box-shadow: 0 15px 35px rgba(67, 56, 202, 0.35); 
}

/* RESPONSIVE MOBILE FIX */
@media (max-width: 768px) {
    .form-box {
        padding: 30px 20px;
        margin: 20px 10px;
        border-radius: 20px;
    }

    .form-box table, 
    .form-box tr, 
    .form-box td {
        display: block;
        width: 100% !important;
        text-align: left !important;
    }

    .form-box td:first-child {
        padding-right: 0;
        margin-bottom: 8px;
        font-size: 0.8rem;
    }

    .form-box label {
        display: block;
        margin-bottom: 10px;
        background: #f1f5f9;
        padding: 10px 15px;
        border-radius: 10px;
    }
}
</style>

<div class="form-box">
    <h2 style="text-align: center; margin-bottom: 10px;"><?= $is_edit ? 'Edit Profil User' : 'Tambah User Baru' ?></h2>
    <p style="text-align: center; color: #64748b; margin-bottom: 35px;">Silakan lengkapi informasi data diri di bawah ini.</p>
    
    <?php
    $form->addField("nama", "Nama Lengkap", "text", [], $is_edit ? $val['nama'] : "");
    $form->addField("email", "Email Address", "text", [], $is_edit ? $val['email'] : "");
    $form->addField("pass", $is_edit ? "Ganti Password" : "Password", "password");
    
    // Field Role (Admin/User)
    $form->addField("role", "Hak Akses", "select", [
        'user'  => 'User (Pengguna Biasa)', 
        'admin' => 'Admin (Administrator)'
    ], $is_edit ? $val['role'] : "user");

    $form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ['L' => 'Laki-laki', 'P' => 'Perempuan'], $is_edit ? $val['jenis_kelamin'] : "");
    
    $form->addField("agama", "Agama", "select", [
        'Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Budha' => 'Budha'
    ], $is_edit ? $val['agama'] : "");
    
    // Penanganan Hobi: Pecah string dari DB menjadi array agar checkbox tercentang otomatis saat edit
    $hobi_val = $is_edit && !empty($val['hobi']) ? explode(", ", $val['hobi']) : [];
    $form->addField("hobi", "Hobi", "checkbox", [
        'Membaca' => 'Membaca', 'Coding' => 'Coding', 'Traveling' => 'Traveling'
    ], $hobi_val);

    $form->addField("alamat", "Alamat Domisili", "textarea", [], $is_edit ? $val['alamat'] : "");
    $form->displayForm();
    ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const passwordField = document.querySelector('input[name="pass"]');
    
    if (passwordField) {
        // Buat pembungkus agar ikon mata berada di dalam input password
        const wrapper = document.createElement('div');
        wrapper.className = 'password-container';
        
        const eyeIcon = document.createElement('i');
        eyeIcon.className = 'fas fa-eye toggle-password';
        
        passwordField.parentNode.insertBefore(wrapper, passwordField);
        wrapper.appendChild(passwordField);
        wrapper.appendChild(eyeIcon);
        
        eyeIcon.addEventListener('click', function() {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
});
</script>