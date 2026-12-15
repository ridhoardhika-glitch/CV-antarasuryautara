
<?php
require_once 'cek_login.php';
require_once '../config/koneksi.php';

$totalProduk = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk")
)['total'];

$totalKategori = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori")
)['total'];

$totalPenawaran = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM penawaran")
)['total'];

$totalPortofolio = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM portofolio")
)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin | ASU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            background: #102b46;
            min-height: 100vh;
            color: white;
            padding: 25px 18px;
        }

        .sidebar h3 {
            color: white;
            font-weight: 800;
        }

        .sidebar h3 span {
            color: #d9ae58;
        }

        .menu-link {
            display: block;
            color: #d3dce5;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 7px;
            margin-top: 8px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #244e70;
            color: white;
        }

        .main-content {
            padding: 35px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            border: 1px solid #e5eaf0;
            height: 100%;
        }

        .stat-card h2 {
            color: #102b46;
            font-weight: 800;
        }

        .stat-card p {
            color: #718096;
            margin: 0;
        }

        .welcome-card {
            background: #102b46;
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        @media(max-width:767px) {
            .sidebar {
                min-height: auto;
            }

            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-3 col-lg-2 sidebar">

            <h3>ASU<span>.</span></h3>
            <small>ADMIN PANEL</small>

            <hr>

            <a href="dashboard.php" class="menu-link active">
                Dashboard
            </a>

            <a href="produk/" class="menu-link">
                Produk & Jasa
            </a>

            <a href="kategori/" class="menu-link">
                Kategori
            </a>

            <a href="penawaran/" class="menu-link">
                Permintaan Penawaran
            </a>

            <a href="portofolio/" class="menu-link">
                Portofolio
            </a>

            <hr>

            <a href="../index.php" class="menu-link">
                Lihat Website
            </a>

            <a href="logout.php" class="menu-link">
                Logout
            </a>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-md-9 col-lg-10 main-content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold">Dashboard</h3>
                    <p class="text-muted">
                        Selamat datang, <?= htmlspecialchars($_SESSION['nama_admin']) ?>
                    </p>
                </div>
            </div>

            <div class="welcome-card">
                <h4>CV Antara Surya Utara</h4>
                <p class="mb-0">
                    Selamat datang di pusat pengelolaan E-Catalog perusahaan.
                </p>
            </div>

            <h5 class="fw-bold mb-3">Ringkasan Data</h5>

            <div class="row g-3">

                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <p>Total Produk & Jasa</p>
                        <h2><?= $totalProduk ?></h2>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <p>Total Kategori</p>
                        <h2><?= $totalKategori ?></h2>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <p>Permintaan Penawaran</p>
                        <h2><?= $totalPenawaran ?></h2>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="stat-card">
                        <p>Total Portofolio</p>
                        <h2><?= $totalPortofolio ?></h2>
                    </div>
                </div>

            </div>

        </main>
    </div>
</div>

</body>
</html>
