<?php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | CV Antara Surya Utara</title>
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
                <li class="nav-item"><a class="nav-link active" href="tentang.php">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="katalog.php">E-Catalog</a></li>
                <li class="nav-item"><a class="nav-link" href="portofolio.php">Portofolio</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-contact" href="kontak.php">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">ABOUT COMPANY</span>
        <h1>Tentang <span>CV Antara Surya Utara</span></h1>
        <p>
            Mitra bisnis profesional dalam penyelenggaraan event, pengadaan barang,
            dan penyediaan jasa terintegrasi untuk perusahaan, instansi, dan organisasi.
        </p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="row g-4 align-items-stretch mb-5">
            <div class="col-lg-7">
                <div class="info-card">
                    <span class="section-label">PROFIL PERUSAHAAN</span>
                    <h2 class="fw-bold mt-2 mb-3">Membangun Kepercayaan Melalui Kualitas Layanan</h2>
                    <p class="text-secondary lh-lg">
                        <strong>CV Antara Surya Utara (ASU)</strong> adalah perusahaan penyedia jasa dan pengadaan
                        yang berfokus pada ketepatan eksekusi, transparansi proses, dan standar kualitas tinggi.
                    </p>
                    <p class="text-secondary lh-lg mb-0">
                        Melalui platform E-Catalog ini, kami memudahkan mitra bisnis dan instansi untuk menelusuri
                        daftar produk dan layanan unggulan serta mengajukan permintaan penawaran secara cepat dan terstruktur.
                    </p>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="info-card" style="background:#102b46;color:#fff;border-color:#102b46;">
                    <span class="hero-label">VISI & MISI</span>
                    <h4 class="fw-bold mt-3 text-white">Visi Kami</h4>
                    <p style="color:#d3dce5;line-height:1.8;">
                        Menjadi mitra pengadaan dan penyelenggaraan layanan profesional yang paling terpercaya,
                        responsif, dan adaptif terhadap kebutuhan klien.
                    </p>
                    <h4 class="fw-bold mt-4 text-white">Misi Kami</h4>
                    <ul style="color:#d3dce5;line-height:1.8;" class="ps-3 mb-0">
                        <li>Menghadirkan produk dan layanan berkualitas sesuai spesifikasi klien.</li>
                        <li>Menjaga ketepatan waktu pelaksanaan dan transparansi anggaran.</li>
                        <li>Membangun hubungan kerja sama jangka panjang yang saling menguntungkan.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="section-heading text-center mb-4">
            <span>WHY CHOOSE US</span>
            <h2>Nilai Utama Layanan Kami</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="value-badge">01</div>
                    <h5 class="fw-bold">Profesional & Terstruktur</h5>
                    <p class="text-muted lh-lg mb-0">
                        Setiap proyek dan pengadaan ditangani dengan perencanaan matang dan dokumentasi yang jelas.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="value-badge">02</div>
                    <h5 class="fw-bold">Solusi Fleksibel</h5>
                    <p class="text-muted lh-lg mb-0">
                        Spesifikasi barang maupun konsep acara dapat disesuaikan dengan kebutuhan dan anggaran perusahaan.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="value-badge">03</div>
                    <h5 class="fw-bold">Respons Cepat</h5>
                    <p class="text-muted lh-lg mb-0">
                        Pengajuan penawaran melalui E-Catalog tercatat langsung sehingga tim kami dapat segera menindaklanjuti.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container text-center">
        <h2>Siap Bekerja Sama dengan Kami?</h2>
        <p>Jelajahi katalog layanan kami atau hubungi tim untuk konsultasi kebutuhan Anda.</p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="katalog.php" class="btn btn-gold">Lihat E-Catalog</a>
            <a href="kontak.php" class="btn btn-outline-light px-4">Hubungi Kami</a>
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
