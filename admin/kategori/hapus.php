<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$idKategori = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($idKategori <= 0) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

// Cek apakah masih ada produk dengan kategori ini
$cekProduk = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM produk WHERE id_kategori = ?");
mysqli_stmt_bind_param($cekProduk, "i", $idKategori);
mysqli_stmt_execute($cekProduk);
$totalProduk = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($cekProduk))['total'];

if ($totalProduk > 0) {
    header("Location: index.php?pesan=gagal_relasi");
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM kategori WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $idKategori);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?pesan=hapus");
    exit;
}

header("Location: index.php?pesan=gagal_hapus");
exit;
