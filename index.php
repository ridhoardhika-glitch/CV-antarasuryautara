<?php
require_once 'config/koneksi.php';

$totalProdukAktif = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk WHERE status = 'aktif'")
)['total'];

$totalKategori = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori")
)['total'];

$totalPortofolio = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM portofolio")
)['total'];

$produkTerbaru = mysqli_query(
    $conn,
    "SELECT p.*, k.nama_kategori, k.slug AS kategori_slug
     FROM produk p
     INNER JOIN kategori k ON p.id_kategori = k.id_kategori
     WHERE p.status = 'aktif'
     ORDER BY p.created_at DESC
     LIMIT 6"
);

$portofolioTerbaru = mysqli_query(
    $conn,
    "SELECT * FROM portofolio ORDER BY tanggal_kegiatan DESC, created_at DESC LIMIT 3"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Antara Surya Utara | E-Catalog</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="page-home" data-live-sync="home">

<?php
$currentPage = 'index.php';
require_once 'includes/navbar.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-eyebrow">
                    <i class="bi bi-building-check"></i>
                    Your Trusted Business Partner
                </span>

                <h1>
                    Solusi Pengadaan &amp; Event
                    <span>untuk Kebutuhan Bisnis Anda.</span>
                </h1>

                <p class="hero-description">
                    CV Antara Surya Utara hadir sebagai mitra terpercaya dalam penyelenggaraan acara,
                    pengadaan barang operasional, dan penyediaan jasa profesional bagi perusahaan serta instansi.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="katalog.php" class="btn btn-gold">
                        Jelajahi E-Catalog
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="kontak.php" class="btn btn-outline-light px-4 py-2 d-inline-flex align-items-center">
                        Ajukan Penawaran
                    </a>
                </div>

                <div class="hero-metrics" id="homeMetrics">
                    <div>
                        <div class="hero-metric-value"><?= $totalProdukAktif ?><span>+</span></div>
                        <div class="hero-metric-label">Produk &amp; Jasa Aktif</div>
                    </div>
                    <div>
                        <div class="hero-metric-value"><?= $totalKategori ?></div>
                        <div class="hero-metric-label">Kategori Layanan</div>
                    </div>
                    <div>
                        <div class="hero-metric-value"><?= $totalPortofolio ?></div>
                        <div class="hero-metric-label">Dokumentasi Proyek</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-panel">
                    <div class="hero-panel-header">
                        <span>Eksplorasi Bidang Layanan</span>
                        <small class="text-white-50">Pilih untuk pratinjau</small>
                    </div>

                    <div class="service-tabs">
                        <button type="button"
                                class="service-tab-btn is-active"
                                data-service-tab
                                data-title="Event Organizer &amp; Produksi Acara"
                                data-desc="Perencanaan konsep, koordinasi vendor, perlengkapan panggung, dokumentasi, hingga eksekusi lapangan untuk acara perusahaan dan instansi."
                                data-href="katalog.php?kategori=event-organizer">
                            <div class="d-flex align-items-center gap-3">
                                <span class="service-tab-num">01</span>
                                <div>
                                    <span class="service-tab-title">Event Organizer</span>
                                    <span class="service-tab-sub">Gathering, seminar, peluncuran &amp; seremonial</span>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <button type="button"
                                class="service-tab-btn"
                                data-service-tab
                                data-title="Pengadaan Barang Operasional &amp; Korporat"
                                data-desc="Penyediaan perlengkapan kantor, perangkat kerja, souvenir/merchandise perusahaan, hingga kebutuhan logistik dengan spesifikasi terukur."
                                data-href="katalog.php?kategori=pengadaan-barang">
                            <div class="d-flex align-items-center gap-3">
                                <span class="service-tab-num">02</span>
                                <div>
                                    <span class="service-tab-title">Pengadaan Barang</span>
                                    <span class="service-tab-sub">Logistik, perlengkapan kantor &amp; merchandise</span>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <button type="button"
                                class="service-tab-btn"
                                data-service-tab
                                data-title="Penyediaan Jasa Profesional Lainnya"
                                data-desc="Layanan pendukung bisnis yang dapat disesuaikan dengan ruang lingkup proyek, jadwal pelaksanaan, dan anggaran mitra."
                                data-href="katalog.php?kategori=penyediaan-jasa-lainnya">
                            <div class="d-flex align-items-center gap-3">
                                <span class="service-tab-num">03</span>
                                <div>
                                    <span class="service-tab-title">Penyediaan Jasa</span>
                                    <span class="service-tab-sub">Layanan kustom sesuai kebutuhan proyek</span>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>

                    <div class="service-preview-box">
                        <div class="fw-bold text-white mb-1" id="servicePreviewTitle">
                            Event Organizer &amp; Produksi Acara
                        </div>
                        <p id="servicePreviewDesc">
                            Perencanaan konsep, koordinasi vendor, perlengkapan panggung, dokumentasi, hingga eksekusi lapangan untuk acara perusahaan dan instansi.
                        </p>
                        <a href="katalog.php?kategori=event-organizer" id="servicePreviewLink" class="btn btn-gold btn-sm">
                            Lihat Katalog Terkait <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section class="services section-padding">
    <div class="container">
        <div class="section-heading text-center mb-5 reveal">
            <span class="section-label">OUR SERVICES</span>
            <h2>Tiga Pilar Layanan Utama</h2>
            <p class="mx-auto">
                Dirancang untuk membantu perusahaan, instansi pemerintah, maupun organisasi
                menjalankan pengadaan dan kegiatan secara tertib.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="bi bi-calendar2-event"></i>
                    </div>
                    <h4>Event Organizer</h4>
                    <p>
                        Penyelenggaraan acara perusahaan, rapat kerja, seminar, hingga kegiatan seremonial
                        dengan koordinasi menyeluruh.
                    </p>
                    <a href="katalog.php?kategori=event-organizer" class="service-card-link">
                        Lihat Layanan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h4>Pengadaan Barang</h4>
                    <p>
                        Penyediaan barang kebutuhan operasional, perlengkapan kerja, dan merchandise
                        dengan spesifikasi dan harga yang jelas.
                    </p>
                    <a href="katalog.php?kategori=pengadaan-barang" class="service-card-link">
                        Lihat Produk <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4 reveal">
                <div class="service-card">
                    <div class="service-icon-box">
                        <i class="bi bi-briefcase"></i>
                    </div>
                    <h4>Penyediaan Jasa</h4>
                    <p>
                        Berbagai layanan jasa pendukung operasional dan proyek yang fleksibel
                        mengikuti kebutuhan spesifik pelanggan.
                    </p>
                    <a href="katalog.php?kategori=penyediaan-jasa-lainnya" class="service-card-link">
                        Lihat Layanan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- PRODUK & LAYANAN TERBARU -->
<div id="homeDynamicSections">
<?php if (mysqli_num_rows($produkTerbaru) > 0): ?>
<section class="section-padding pt-0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 reveal">
            <div class="section-heading">
                <span class="section-label">FEATURED CATALOG</span>
                <h2 class="mb-0">Produk &amp; Layanan Terbaru</h2>
            </div>
            <a href="katalog.php" class="btn btn-navy">
                Lihat Semua Katalog <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php while ($produk = mysqli_fetch_assoc($produkTerbaru)): ?>
                <div class="col-md-6 col-lg-4 reveal">
                    <div class="product-card">
                        <div class="product-image">
                            <?php if (!empty($produk['gambar'])): ?>
                                <img src="uploads/produk/<?= htmlspecialchars($produk['gambar']) ?>"
                                     alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                            <?php else: ?>
                                <div class="product-placeholder"><span>ASU.</span></div>
                            <?php endif; ?>
                            <span class="product-badge-top"><?= htmlspecialchars($produk['nama_kategori']) ?></span>
                        </div>

                        <div class="product-content">
                            <h4><?= htmlspecialchars($produk['nama_produk']) ?></h4>
                            <p>
                                <?= htmlspecialchars(mb_strimwidth(strip_tags($produk['deskripsi'] ?? ''), 0, 105, '...')) ?>
                            </p>
                            <div class="product-bottom">
                                <div class="product-price">
                                    <?php if ($produk['harga'] !== null && (float)$produk['harga'] > 0): ?>
                                        Rp <?= number_format((float)$produk['harga'], 0, ',', '.') ?>
                                    <?php else: ?>
                                        Hubungi Kami
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button"
                                            class="btn btn-add-order"
                                            data-add-to-cart
                                            data-id="<?= (int)$produk['id_produk'] ?>"
                                            title="Tambah ke Daftar Pesanan">
                                        <i class="bi bi-bag-plus me-1"></i>Pesan
                                    </button>
                                    <a href="detail-produk.php?slug=<?= urlencode($produk['slug']) ?>" class="product-link">
                                        Detail <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- PORTOFOLIO TERBARU (TAMPIL JIKA ADA DATA) -->
<?php if (mysqli_num_rows($portofolioTerbaru) > 0): ?>
<section class="section-padding pt-0">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 reveal">
            <div class="section-heading">
                <span class="section-label">RECENT PROJECTS</span>
                <h2 class="mb-0">Dokumentasi Pekerjaan</h2>
            </div>
            <a href="portofolio.php" class="btn btn-outline-secondary px-4">
                Semua Portofolio <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php while ($pf = mysqli_fetch_assoc($portofolioTerbaru)): ?>
                <div class="col-md-6 col-lg-4 reveal">
                    <a href="portofolio.php" class="text-decoration-none">
                        <div class="portfolio-card">
                            <div class="portfolio-image">
                                <?php if (!empty($pf['gambar'])): ?>
                                    <img src="uploads/portofolio/<?= htmlspecialchars($pf['gambar']) ?>"
                                         alt="<?= htmlspecialchars($pf['judul']) ?>">
                                <?php else: ?>
                                    <div class="product-placeholder"><span>ASU.</span></div>
                                <?php endif; ?>
                            </div>
                            <div class="product-content">
                                <span class="product-category"><?= htmlspecialchars($pf['kategori'] ?: 'Proyek') ?></span>
                                <h4><?= htmlspecialchars($pf['judul']) ?></h4>
                                <p><?= htmlspecialchars(mb_strimwidth(strip_tags($pf['deskripsi'] ?? ''), 0, 110, '...')) ?></p>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>
</div>

<!-- CTA -->
<section class="cta-section">
    <div class="container text-center reveal">
        <h2 class="fw-bold">Butuh Penawaran Resmi untuk Pengadaan atau Event?</h2>
        <p>
            Pilih layanan di E-Catalog kami atau sampaikan spesifikasi kebutuhan Anda kepada tim kami.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="katalog.php" class="btn btn-gold">
                Buka E-Catalog
            </a>
            <a href="kontak.php" class="btn btn-outline-light px-4">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
