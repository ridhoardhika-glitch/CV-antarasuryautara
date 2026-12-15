
<?php
require_once 'config/koneksi.php';

// Mengambil kata pencarian dan kategori
$keyword = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');

// Mengambil seluruh kategori
$queryKategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);

// Mengambil produk aktif sesuai pencarian dan kategori
$sql = "SELECT
            p.*,
            k.nama_kategori,
            k.slug AS kategori_slug
        FROM produk p
        INNER JOIN kategori k
            ON p.id_kategori = k.id_kategori
        WHERE p.status = 'aktif'
        AND (
            ? = ''
            OR p.nama_produk LIKE CONCAT('%', ?, '%')
            OR p.deskripsi LIKE CONCAT('%', ?, '%')
        )
        AND (? = '' OR k.slug = ?)
        ORDER BY p.created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $keyword,
    $keyword,
    $keyword,
    $kategori,
    $kategori
);

mysqli_stmt_execute($stmt);
$hasilProduk = mysqli_stmt_get_result($stmt);
$totalProduk = mysqli_num_rows($hasilProduk);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>E-Catalog | CV Antara Surya Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand d-flex flex-column" href="index.php">
            <span class="brand-logo">ASU<span>.</span></span>
            <small class="brand-caption">CV ANTARA SURYA UTARA</small>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="tentang.php">Tentang Kami</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="katalog.php">E-Catalog</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="portofolio.php">Portofolio</a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a class="btn btn-contact" href="kontak.php">
                        Hubungi Kami
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HEADER KATALOG -->
<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">OUR PRODUCTS & SERVICES</span>

        <h1>E-Catalog <span>CV Antara Surya Utara</span></h1>

        <p>
            Temukan berbagai produk dan layanan profesional
            yang kami sediakan untuk memenuhi kebutuhan Anda.
        </p>
    </div>
</section>

<!-- KATALOG -->
<section class="catalog-section">
    <div class="container">

        <div class="catalog-heading">
            <div>
                <span class="section-label">OUR CATALOG</span>
                <h2>Jelajahi Produk & Layanan</h2>
                <p>Pilih kategori atau cari kebutuhan Anda.</p>
            </div>

            <div class="catalog-total">
                <?= $totalProduk ?> Produk / Layanan
            </div>
        </div>

        <!-- FILTER DAN PENCARIAN -->
        <form action="katalog.php" method="GET" class="catalog-filter">

            <div class="row g-3">

                <div class="col-lg-6">
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari produk atau layanan..."
                        value="<?= htmlspecialchars($keyword) ?>"
                    >
                </div>

                <div class="col-lg-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua Kategori</option>

                        <?php while ($kat = mysqli_fetch_assoc($queryKategori)): ?>
                            <option
                                value="<?= htmlspecialchars($kat['slug']) ?>"
                                <?= $kategori === $kat['slug'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-lg-2">
                    <button type="submit" class="btn btn-catalog-search w-100">
                        Cari
                    </button>
                </div>

            </div>
        </form>

        <!-- DAFTAR PRODUK -->
        <div class="row g-4 mt-3">

            <?php if ($totalProduk > 0): ?>

                <?php while ($produk = mysqli_fetch_assoc($hasilProduk)): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="product-card">

                            <div class="product-image">

                                <?php if (!empty($produk['gambar'])): ?>

                                    <img
                                        src="uploads/produk/<?= htmlspecialchars($produk['gambar']) ?>"
                                        alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                                    >

                                <?php else: ?>

                                    <div class="product-placeholder">
                                        <span>ASU.</span>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="product-content">

                                <span class="product-category">
                                    <?= htmlspecialchars($produk['nama_kategori']) ?>
                                </span>

                                <h4>
                                    <?= htmlspecialchars($produk['nama_produk']) ?>
                                </h4>

                                <p>
                                    <?= htmlspecialchars(
                                        mb_strimwidth(
                                            strip_tags($produk['deskripsi'] ?? ''),
                                            0,
                                            110,
                                            '...'
                                        )
                                    ) ?>
                                </p>

                                <div class="product-bottom">

                                    <div class="product-price">
                                        <?php if ($produk['harga'] !== null && (float)$produk['harga'] > 0): ?>
                                            Rp <?= number_format((float)$produk['harga'], 0, ',', '.') ?>
                                        <?php else: ?>
                                            Hubungi Kami
                                        <?php endif; ?>
                                    </div>

                                    <a
                                        href="detail-produk.php?slug=<?= urlencode($produk['slug']) ?>"
                                        class="product-link"
                                    >
                                        Lihat Detail →
                                    </a>

                                </div>

                            </div>
                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="col-12">
                    <div class="catalog-empty">
                        <h4>Produk Belum Tersedia</h4>
                        <p>
                            Belum ada produk atau layanan yang sesuai
                            dengan pencarian Anda.
                        </p>
                        <a href="katalog.php" class="btn btn-gold">
                            Lihat Semua Katalog
                        </a>
                    </div>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container text-center">
        <h4>CV ANTARA SURYA UTARA</h4>
        <p>Professional Services & Procurement Solutions</p>
        <hr>
        <small>
            &copy; <?= date('Y') ?> CV Antara Surya Utara.
            All Rights Reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
