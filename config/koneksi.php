<?php
date_default_timezone_set('Asia/Jakarta');

// Pengaturan database (lokal XAMPP).
// Saat upload ke InfinityFree, ganti 4 nilai di bawah sesuai detail MySQL dari Client Area InfinityFree.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_asu_ecatalog";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
