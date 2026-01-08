# Tugas_UAS_Muhammad_Said_Abimanyu

Nama  : Muhammad Said Abimanyu

Nim   : 312410145

Kelas : TI 24 A1

# 💻 Project Manajemen Artikel (PHP OOP)

Repositori ini berisi aplikasi web manajemen artikel sederhana yang dibangun menggunakan bahasa pemrograman **PHP** dengan paradigma **Object-Oriented Programming (OOP) 💻**
## 🚀 Fitur Utama
* **Autentikasi Pengguna**: Sistem Login dan Logout yang aman untuk mengakses dashboard, dan fitur - fitur modern yang terdapat pada website saya.
* **Manajemen Artikel (CRUD)**: Kemampuan untuk menambah, membaca, memperbarui, dan menghapus artikel.
* **Routing Sistem**: Menggunakan file `.htaccess` untuk manajemen URL yang bersih.
* **Database Relasional**: Mengelola data pengguna dan konten artikel secara terintegrasi.
* **Responsive Mobile**📲

## 🛠️ Teknologi yang Digunakan
* **Bahasa Pemrograman**: PHP 8.x
* **Database**: MySQL
* **Arsitektur**: Object-Oriented Programming (OOP) & Model-View-Controller (MVC) sederhana.

## 📂 Struktur Folder Proyek

Aplikasi ini menggunakan struktur modular untuk memisahkan logika bisnis, tampilan, dan aset statis:

* **`/assets`**: Menyimpan aset statis aplikasi seperti file gambar (`img`) yang digunakan dalam antarmuka pengguna.
* **`/class`**: Berisi file logika inti menggunakan paradigma OOP:
    * `Artikel.php`: Logika pengolahan data artikel.
    * `Database.php`: Mengelola koneksi dan query ke database MySQL.
    * `Form.php`: Komponen pembantu untuk penanganan input form.
* **`/module`**: Berisi fitur-fitur utama aplikasi yang dibagi secara modular:
    * `artikel/`: Fitur CRUD artikel (detail, hapus, tambah, ubah).
    * `dashboard/`: Halaman panel kontrol pengguna.
    * `home/`: Halaman utama publik.
    * `profile/`: Pengaturan profil dan data diri (edit, update).
    * `settings/`: Pengaturan sistem aplikasi.
    * `users/`: Manajemen data pengguna (edit, hapus, tambah).
* **`/template`**: Berisi potongan kode UI (partial views) untuk konsistensi tampilan:
    * `header.php`: Bagian atas halaman (navigasi).
    * `footer.php`: Bagian bawah halaman.
    * `sidebar.php`: Menu navigasi samping.
* **`.htaccess`**: Konfigurasi server Apache untuk manajemen URL rewriting (clean URL).
* **`config.php`**: Konfigurasi utama aplikasi termasuk koneksi database dan konstanta global.
* **`index.php`**: Entry point utama aplikasi yang menangani routing antar modul.
* **File Otentikasi**: Menangani alur akses pengguna:
    * `login.php`, `logout.php`, `signup.php`.
    * `lupa-password.php`, `reset-password.php`.
  
~~~
.
├── assets/
│   └── img/                    # Penyimpanan aset gambar aplikasi
├── class/                      # Logika inti (OOP Classes)
│   ├── Artikel.php             # Class untuk manajemen data artikel
│   ├── Database.php            # Class koneksi database MySQL
│   └── Form.php                # Class pembantu untuk input form
├── module/                     # Fitur aplikasi (Modular)
│   ├── artikel/                # CRUD: detail, hapus, index, tambah, ubah
│   ├── dashboard/              # Panel kontrol utama
│   ├── home/                   # Halaman depan
│   ├── profile/                # Manajemen profil: edit, index, update
│   ├── settings/               # Pengaturan sistem
│   └── users/                  # Manajemen user: edit, hapus, index, tambah
├── template/                   # Potongan UI (Partials)
│   ├── footer.php              # Bagian bawah halaman
│   ├── header.php              # Bagian atas halaman
│   └── sidebar.php             # Menu navigasi samping
├── .htaccess                   # Konfigurasi URL Rewriting (Clean URL)
├── config.php                  # Konfigurasi DB dan Konstanta
├── index.php                   # Entry point utama (Routing)
├── login.php                   # Halaman masuk
├── logout.php                  # Proses keluar akun
├── lupa-password.php           # Form bantuan lupa sandi
├── reset-password.php          # Proses pembaharuan sandi
└── signup.php                  # Halaman pendaftaran user baru
~~~
## 🛠️ Teknologi yang Digunakan
- **Bahasa Pemrograman**: PHP (OOP Paradigm)
- **Database**: MySQL (MariaDB)
- **Konfigurasi Server**: Apache via `.htaccess`

## 💻 Berikut Adalah Tampilan Yang Saya Screenshot 
Ini adalah bagian dari **( Login ).**


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 210811" src="https://github.com/user-attachments/assets/9d0be35e-56a9-4425-a978-c6a7e0e8d137" />

Ini adalah bagian dari **( Form Register ).**


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 210828" src="https://github.com/user-attachments/assets/55f33da2-5cb3-4a8f-800a-94c906b9524f" />

## 👤 Bagian Admin

Ini adalah bagian dari **( Login )**, Bagian ini adalah jika login menggunakan sebagai **( Admin )**, dengan password **( admin123 ).**


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 210848" src="https://github.com/user-attachments/assets/c0ea0009-d761-4a38-bc1f-0437025e1fd4" />

Ini adalah bagian dari **Dashboard**, ini adalah hasil jika sudah login menggunakan **Admin**, disinilah terdapat banyak fitur lengkap dan terdapat waktu timer.


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 211912" src="https://github.com/user-attachments/assets/27bea7cc-a1e0-4166-8dbb-c50ae206ce3f" />

<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 211934" src="https://github.com/user-attachments/assets/291d19d4-4425-4d33-9c64-ddf97e67e8c3" />

Ini adalah bagian dari **Artikel & Tambah Artikel**, ini adalah hasil jika sudah login menggunakan **Admin**.


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 212549" src="https://github.com/user-attachments/assets/22ed25e7-7056-4a28-8603-f8c54f845b90" />

<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 212614" src="https://github.com/user-attachments/assets/42ea05e8-7a31-4759-b34c-a30924b3f9eb" />

Ini adalah bagian dari **Data User & Tambah User**, ini adalah hasil jika sudah login menggunakan **Admin**.


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 215210" src="https://github.com/user-attachments/assets/47ccefdb-c7ea-4a5b-9f57-8ac35b53f045" />

<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 212638" src="https://github.com/user-attachments/assets/17d54036-26b4-401e-b547-0a612879fb44" />

## 👥 Bagian User

Ini adalah bagian dari **( Login )**, Bagian ini adalah jika login menggunakan sebagai **( User )**, dengan password **( user123 ).**


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 214532" src="https://github.com/user-attachments/assets/a720464c-2091-4b32-851d-20c4ff229e43" />

Ini adalah bagian dari **Dashboard**, ini adalah hasil jika sudah login menggunakan **Admin**, disinilah terdapat banyak fitur lengkap dan terdapat waktu timer.


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 220004" src="https://github.com/user-attachments/assets/f8a3f952-8cd8-4c6a-989e-0b95577e0751" />

Ini adalah bagian dari **Artikel**, ini adalah hasil jika sudah login menggunakan **user**.


<img width="2240" height="1328" alt="Cuplikan layar 2026-01-08 220017" src="https://github.com/user-attachments/assets/e05f8f9e-653d-431f-95d6-b2e34ad0eb07" />

## Sekian dari web yang sudah saya buat, sekian dan terimakasih 🙏














