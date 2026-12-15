<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$idProduk = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($idProduk <= 0) {
    header("Location: index.php?pesan=tidak_valid");
    exit;
}

// Cek apakah produk ada
$stmt = mysqli_prepare($conn, "SELECT gambar FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $idProduk);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

// Cek apakah produk sudah digunakan di detail_penawaran
$cekRelasi = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM detail_penawaran WHERE id_produk = ?");
mysqli_stmt_bind_param($cekRelasi, "i", $idProduk);
mysqli_stmt_execute($cekRelasi);
$totalRelasi = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($cekRelasi))['total'];

if ($totalRelasi > 0) {
    header("Location: index.php?pesan=gagal_relasi");
    exit;
}

$hapus = mysqli_prepare($conn, "DELETE FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($hapus, "i", $idProduk);

if (mysqli_stmt_execute($hapus)) {
    if (!empty($produk['gambar'])) {
        $pathGambar = '../../uploads/produk/' . $produk['gambar'];
        if (is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }
    header("Location: index.php?pesan=hapus");
    exit;
}

header("Location: index.php?pesan=gagal_hapus");
exit;
