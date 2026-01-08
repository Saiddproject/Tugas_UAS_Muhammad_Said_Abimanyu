<?php
/**
 * File: module/artikel/hapus.php
 */
session_start();
require_once "../../class/Database.php";
require_once "../../class/Artikel.php";

$database = new Database();
$db = $database->getConnection();
$artikel = new Artikel($db);

$id = isset($_GET['id']) ? $_GET['id'] : die('Error: ID tidak ditemukan.');

if ($artikel->hapus($id)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location='../../index.php?page=artikel';</script>";
} else {
    echo "<script>alert('Gagal menghapus data.'); window.location='../../index.php?page=artikel';</script>";
}