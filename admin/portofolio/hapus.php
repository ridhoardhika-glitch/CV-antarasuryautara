<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$idPortofolio = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($idPortofolio <= 0) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT gambar FROM portofolio WHERE id_portofolio = ?");
mysqli_stmt_bind_param($stmt, "i", $idPortofolio);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

$hapus = mysqli_prepare($conn, "DELETE FROM portofolio WHERE id_portofolio = ?");
mysqli_stmt_bind_param($hapus, "i", $idPortofolio);

if (mysqli_stmt_execute($hapus)) {
    if (!empty($row['gambar'])) {
        $path = '../../uploads/portofolio/' . $row['gambar'];
        if (is_file($path)) {
            unlink($path);
        }
    }
    header("Location: index.php?pesan=hapus");
    exit;
}

header("Location: index.php?pesan=gagal_hapus");
exit;
