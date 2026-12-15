<?php
require_once 'config/koneksi.php';

$kategoriFilter = trim($_GET['kategori'] ?? '');

$listKategori = mysqli_query(
    $conn,
    "SELECT DISTINCT kategori FROM portofolio WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori ASC"
);

$sql = "SELECT * FROM portofolio
        WHERE (? = '' OR kategori = ?)
        ORDER BY tanggal_kegiatan DESC, created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $kategoriFilter, $kategoriFilter);
mysqli_stmt_execute($stmt);
$hasilPortofolio = mysqli_stmt_get_result($stmt);
$totalPortofolio = mysqli_num_rows($hasilPortofolio);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio | CV Antara Surya Utara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex flex-column" href="index.php">
            <span class="brand-logo">ASU<span>.</span></span>
            <small class="brand-caption">CV ANTARA SURYA UTARA</small>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="katalog.php">E-Catalog</a></li>
                <li class="nav-item"><a class="nav-link active" href="portofolio.php">Portofolio</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-contact" href="kontak.php">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">OUR PORTFOLIO</span>
        <h1>Portofolio <span>Kegiatan & Proyek</span></h1>
        <p>
            Dokumentasi berbagai pekerjaan pengadaan barang, penyelenggaraan acara,
            dan penyediaan jasa yang telah kami laksanakan bersama mitra.
        </p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="catalog-heading mb-4">
            <div>
                <span class="section-label">DOKUMENTASI PEKERJAAN</span>
                <h2>Proyek yang Telah Diselesaikan</h2>
                <p>Rekam jejak kerja sama CV Antara Surya Utara.</p>
            </div>
            <div class="catalog-total">
                <?= $totalPortofolio ?> Portofolio
            </div>
        </div>

        <?php if (mysqli_num_rows($listKategori) > 0): ?>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="portofolio.php"
                   class="btn btn-sm <?= $kategoriFilter === '' ? 'btn-gold' : 'btn-outline-secondary' ?>">
                    Semua
                </a>
                <?php while ($kat = mysqli_fetch_assoc($listKategori)): ?>
                    <a href="portofolio.php?kategori=<?= urlencode($kat['kategori']) ?>"
                       class="btn btn-sm <?= $kategoriFilter === $kat['kategori'] ? 'btn-gold' : 'btn-outline-secondary' ?>">
                        <?= htmlspecialchars($kat['kategori']) ?>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if ($totalPortofolio > 0): ?>
                <?php while ($item = mysqli_fetch_assoc($hasilPortofolio)): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="portfolio-card">
                            <div class="portfolio-image">
                                <?php if (!empty($item['gambar'])): ?>
                                    <img src="uploads/portofolio/<?= htmlspecialchars($item['gambar']) ?>"
                                         alt="<?= htmlspecialchars($item['judul']) ?>">
                                <?php else: ?>
                                    <div class="product-placeholder"><span>ASU.</span></div>
                                <?php endif; ?>
                            </div>
                            <div class="product-content">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span class="product-category">
                                        <?= htmlspecialchars($item['kategori'] ?: 'Proyek') ?>
                                    </span>
                                    <?php if (!empty($item['tanggal_kegiatan'])): ?>
                                        <small class="text-muted">
                                            <?= date('d M Y', strtotime($item['tanggal_kegiatan'])) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                                <h4><?= htmlspecialchars($item['judul']) ?></h4>
                                <p class="mb-0">
                                    <?= htmlspecialchars(
                                        mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 140, '...')
                                    ) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="catalog-empty">
                        <h4>Belum Ada Data Portofolio</h4>
                        <p>Dokumentasi kegiatan dan proyek perusahaan akan segera ditampilkan di halaman ini.</p>
                        <a href="katalog.php" class="btn btn-gold">Lihat E-Catalog</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container text-center">
        <h4>CV ANTARA SURYA UTARA</h4>
        <p>Professional Services & Procurement Solutions</p>
        <hr>
        <small>&copy; <?= date('Y') ?> CV Antara Surya Utara. All Rights Reserved.</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
