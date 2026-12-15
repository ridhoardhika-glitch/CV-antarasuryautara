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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
$currentPage = 'tentang.php';
require_once 'includes/navbar.php';
?>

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
            <div class="col-lg-7 reveal">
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

            <div class="col-lg-5 reveal">
                <div class="info-card" style="background:var(--navy-800);color:#fff;border-color:var(--navy-800);">
                    <span class="hero-label" style="color:var(--gold-500);font-size:11.5px;letter-spacing:1.8px;font-weight:700;">VISI &amp; MISI</span>
                    <h4 class="fw-bold mt-3 text-white">Visi Kami</h4>
                    <p style="color:#d3dce5;line-height:1.75;">
                        Menjadi mitra pengadaan dan penyelenggaraan layanan profesional yang terpercaya,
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

        <!-- ALUR KERJA INTERAKTIF -->
        <div class="info-card mb-5 reveal">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="section-label">WORKFLOW</span>
                    <h3 class="fw-bold mt-1 mb-3">Alur Kerja Pengadaan &amp; Event</h3>
                    <p class="text-muted mb-4">Klik setiap tahap untuk melihat ringkasan proses kerja sama bersama kami.</p>

                    <div class="d-flex flex-column gap-2">
                        <button type="button"
                                class="process-step-btn is-active"
                                data-process-step
                                data-title="1. Konsultasi &amp; Identifikasi Kebutuhan"
                                data-desc="Anda memilih layanan dari E-Catalog atau mengirimkan kebutuhan khusus melalui formulir penawaran. Tim kami meninjau spesifikasi teknis, jumlah, serta target waktu pelaksanaan."
                                data-output="Output: Ringkasan spesifikasi &amp; jadwal kerja awal.">
                            <small class="text-muted fw-bold d-block">TAHAP 01</small>
                            <span class="fw-bold">Konsultasi &amp; Identifikasi Kebutuhan</span>
                        </button>

                        <button type="button"
                                class="process-step-btn"
                                data-process-step
                                data-title="2. Penyusunan Penawaran Resmi"
                                data-desc="Berdasarkan kebutuhan yang telah disepakati, kami menyiapkan rincian penawaran harga, jadwal pengiriman atau pelaksanaan acara, serta opsi penyesuaian anggaran."
                                data-output="Output: Dokumen penawaran resmi (quotation) &amp; rincian item.">
                            <small class="text-muted fw-bold d-block">TAHAP 02</small>
                            <span class="fw-bold">Penyusunan Penawaran Resmi</span>
                        </button>

                        <button type="button"
                                class="process-step-btn"
                                data-process-step
                                data-title="3. Eksekusi &amp; Pengawasan Kualitas"
                                data-desc="Setelah persetujuan, tim kami menjalankan proses pengadaan barang atau produksi acara dengan pemantauan kualitas secara berkala hingga siap diserahterimakan."
                                data-output="Output: Pelaksanaan acara / pengiriman barang sesuai spesifikasi.">
                            <small class="text-muted fw-bold d-block">TAHAP 03</small>
                            <span class="fw-bold">Eksekusi &amp; Pengawasan Kualitas</span>
                        </button>

                        <button type="button"
                                class="process-step-btn"
                                data-process-step
                                data-title="4. Serah Terima &amp; Dokumentasi"
                                data-desc="Seluruh hasil pekerjaan diperiksa bersama klien, dilengkapi berita acara serah terima maupun dokumentasi kegiatan untuk keperluan administrasi perusahaan atau instansi."
                                data-output="Output: Berita acara serah terima &amp; laporan kegiatan.">
                            <small class="text-muted fw-bold d-block">TAHAP 04</small>
                            <span class="fw-bold">Serah Terima &amp; Dokumentasi</span>
                        </button>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="detail-spec-box p-4" style="min-height:240px;">
                        <span class="section-label">DETAIL TAHAP</span>
                        <h4 class="fw-bold mt-2 mb-3" id="processDetailTitle">
                            1. Konsultasi &amp; Identifikasi Kebutuhan
                        </h4>
                        <p class="text-secondary lh-lg mb-4" id="processDetailDesc">
                            Anda memilih layanan dari E-Catalog atau mengirimkan kebutuhan khusus melalui formulir penawaran. Tim kami meninjau spesifikasi teknis, jumlah, serta target waktu pelaksanaan.
                        </p>
                        <div class="p-3 bg-white rounded border small fw-semibold text-dark" id="processDetailOutput">
                            Output: Ringkasan spesifikasi &amp; jadwal kerja awal.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- NILAI UTAMA -->
        <div class="section-heading text-center mb-4 reveal">
            <span class="section-label">WHY CHOOSE US</span>
            <h2>Nilai Utama Layanan Kami</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4 reveal">
                <div class="info-card">
                    <div class="value-badge"><i class="bi bi-check2-square"></i></div>
                    <h5 class="fw-bold">Profesional &amp; Terstruktur</h5>
                    <p class="text-muted lh-lg mb-0">
                        Setiap proyek dan pengadaan ditangani dengan perencanaan matang dan dokumentasi yang jelas.
                    </p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="info-card">
                    <div class="value-badge"><i class="bi bi-sliders"></i></div>
                    <h5 class="fw-bold">Solusi Fleksibel</h5>
                    <p class="text-muted lh-lg mb-0">
                        Spesifikasi barang maupun konsep acara dapat disesuaikan dengan kebutuhan dan anggaran perusahaan.
                    </p>
                </div>
            </div>
            <div class="col-md-4 reveal">
                <div class="info-card">
                    <div class="value-badge"><i class="bi bi-lightning-charge"></i></div>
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
    <div class="container text-center reveal">
        <h2 class="fw-bold">Siap Bekerja Sama dengan Kami?</h2>
        <p>Jelajahi katalog layanan kami atau hubungi tim untuk konsultasi kebutuhan Anda.</p>
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="katalog.php" class="btn btn-gold">Lihat E-Catalog</a>
            <a href="kontak.php" class="btn btn-outline-light px-4">Hubungi Kami</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
