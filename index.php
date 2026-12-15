
<?php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Antara Surya Utara | E-Catalog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            ASU<span>.</span>
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tentang.php">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="katalog.php">E-Catalog</a>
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

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center min-vh-100">
            <div class="col-lg-7">
                <span class="hero-label">
                    YOUR TRUSTED BUSINESS PARTNER
                </span>

                <h1>
                    Solusi Profesional
                    untuk Setiap
                    <span>Kebutuhan Bisnis Anda.</span>
                </h1>

                <p class="hero-description">
                    CV Antara Surya Utara hadir sebagai mitra terpercaya
                    dalam penyelenggaraan event, pengadaan barang,
                    dan penyediaan berbagai layanan profesional.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="katalog.php" class="btn btn-gold">
                        Jelajahi E-Catalog
                    </a>

                    <a href="tentang.php" class="btn btn-outline-light">
                        Tentang Perusahaan
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="hero-card-content">
                        <span>CV ANTARA SURYA UTARA</span>
                        <h3>Building Trust Through Quality Services.</h3>
                        <p>
                            Professional Services & Procurement Solutions
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section class="services section-padding">
    <div class="container">
        <div class="section-heading text-center">
            <span>OUR SERVICES</span>
            <h2>Layanan Unggulan Kami</h2>
            <p>
                Berbagai solusi untuk memenuhi kebutuhan perusahaan,
                instansi, maupun individu.
            </p>
        </div>

        <div class="row g-4 mt-4">

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">01</div>
                    <h4>Event Organizer</h4>
                    <p>
                        Penyelenggaraan acara, perencanaan kegiatan,
                        dan pengelolaan kebutuhan event.
                    </p>
                    <a href="katalog.php?kategori=event-organizer">Lihat Layanan →</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">02</div>
                    <h4>Pengadaan Barang</h4>
                    <p>
                        Penyediaan berbagai kebutuhan barang
                        untuk mendukung operasional bisnis.
                    </p>
                    <a href="katalog.php?kategori=pengadaan-barang">Lihat Produk →</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">03</div>
                    <h4>Penyediaan Jasa</h4>
                    <p>
                        Berbagai layanan profesional yang dapat
                        disesuaikan dengan kebutuhan pelanggan.
                    </p>
                    <a href="katalog.php?kategori=penyediaan-jasa-lainnya">Lihat Layanan →</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center">
        <h2>Butuh Solusi untuk Kebutuhan Anda?</h2>
        <p>
            Temukan produk dan layanan yang sesuai melalui E-Catalog kami.
        </p>
        <a href="katalog.php" class="btn btn-gold">
            Lihat E-Catalog
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container text-center">
        <h4>CV ANTARA SURYA UTARA</h4>
        <p>Professional Services & Procurement Solutions</p>
        <hr>
        <small>
            &copy; <?php echo date('Y'); ?>
            CV Antara Surya Utara. All Rights Reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
