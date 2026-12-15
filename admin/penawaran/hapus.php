<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$idPenawaran = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($idPenawaran <= 0) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM penawaran WHERE id_penawaran = ?");
mysqli_stmt_bind_param($stmt, "i", $idPenawaran);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php?pesan=hapus");
    exit;
}

header("Location: index.php?pesan=gagal_hapus");
exit;
