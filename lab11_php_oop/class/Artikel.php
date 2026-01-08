<?php
/**
 * File: class/Artikel.php
 * Deskripsi: Class manajemen artikel menggunakan MySQLi
 */

class Artikel {
    private $conn;
    private $table_name = "artikel";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Mengambil semua data artikel
    public function tampilSemua() {
        // Menggunakan try-catch sederhana atau pengecekan manual agar tidak error jika kolom created_at belum ada
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        return $this->conn->query($query);
    }

    // Mengambil satu data artikel berdasarkan ID (Alias untuk tampilSatu agar kompatibel)
    public function ambilSatu($id) {
        return $this->tampilSatu($id);
    }

    public function tampilSatu($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = '$id' LIMIT 1";
        $result = $this->conn->query($query);
        return ($result) ? $result->fetch_assoc() : null;
    }

    // Menambah artikel baru
    public function tambah($judul, $kategori, $isi, $gambar, $penulis) {
        $judul    = $this->conn->real_escape_string($judul);
        $kategori = $this->conn->real_escape_string($kategori);
        $isi      = $this->conn->real_escape_string($isi);
        $gambar   = $this->conn->real_escape_string($gambar);
        $penulis  = $this->conn->real_escape_string($penulis);

        $query = "INSERT INTO " . $this->table_name . " (judul, kategori, isi, gambar, penulis) 
                  VALUES ('$judul', '$kategori', '$isi', '$gambar', '$penulis')";
        
        return $this->conn->query($query);
    }

    /**
     * PERBAIKAN: Menambahkan parameter $penulis agar data penulis tidak hilang/error saat update
     */
    public function ubah($id, $judul, $kategori, $isi, $gambar, $penulis) {
        $id       = $this->conn->real_escape_string($id);
        $judul    = $this->conn->real_escape_string($judul);
        $kategori = $this->conn->real_escape_string($kategori);
        $isi      = $this->conn->real_escape_string($isi);
        $penulis  = $this->conn->real_escape_string($penulis);

        if ($gambar != null && $gambar != "") {
            $gambar = $this->conn->real_escape_string($gambar);
            $query  = "UPDATE " . $this->table_name . " 
                       SET judul = '$judul', kategori = '$kategori', isi = '$isi', gambar = '$gambar', penulis = '$penulis' 
                       WHERE id = '$id'";
        } else {
            $query  = "UPDATE " . $this->table_name . " 
                       SET judul = '$judul', kategori = '$kategori', isi = '$isi', penulis = '$penulis' 
                       WHERE id = '$id'";
        }
        
        return $this->conn->query($query);
    }

    // Menghapus artikel
    public function hapus($id) {
        $id    = $this->conn->real_escape_string($id);
        $query = "DELETE FROM " . $this->table_name . " WHERE id = '$id'";
        return $this->conn->query($query);
    }
}