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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-live-sync="portfolio">

<?php
$currentPage = 'portofolio.php';
require_once 'includes/navbar.php';
?>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">OUR PORTFOLIO</span>
        <h1>Portofolio <span>Kegiatan &amp; Proyek</span></h1>
        <p>
            Dokumentasi berbagai pekerjaan pengadaan barang, penyelenggaraan acara,
            dan penyediaan jasa yang telah kami laksanakan bersama mitra.
        </p>
    </div>
</section>

<section class="page-section">
    <div class="container" id="portfolioLiveRegion">
        <div class="catalog-heading mb-4">
            <div>
                <span class="section-label">DOKUMENTASI PEKERJAAN</span>
                <h2 class="fw-bold mt-1 mb-1">Proyek yang Telah Diselesaikan</h2>
                <p class="text-muted mb-0">Klik kartu proyek untuk melihat foto dan deskripsi lengkap.</p>
            </div>
            <div class="catalog-total">
                <?= $totalPortofolio ?> Portofolio
            </div>
        </div>

        <?php if (mysqli_num_rows($listKategori) > 0): ?>
            <div class="filter-pills mb-4">
                <a href="portofolio.php"
                   class="filter-pill <?= $kategoriFilter === '' ? 'is-active' : '' ?>">
                    <span class="pill-dot"></span>
                    Semua
                </a>
                <?php while ($kat = mysqli_fetch_assoc($listKategori)): ?>
                    <a href="portofolio.php?kategori=<?= urlencode($kat['kategori']) ?>"
                       class="filter-pill <?= $kategoriFilter === $kat['kategori'] ? 'is-active' : '' ?>">
                        <span class="pill-dot"></span>
                        <?= htmlspecialchars($kat['kategori']) ?>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <?php if ($totalPortofolio > 0): ?>
                <?php while ($item = mysqli_fetch_assoc($hasilPortofolio)): ?>
                    <?php
                    $pfImg = !empty($item['gambar']) ? 'uploads/portofolio/' . $item['gambar'] : '';
                    $pfTgl = !empty($item['tanggal_kegiatan'])
                        ? date('d M Y', strtotime($item['tanggal_kegiatan']))
                        : '';
                    $pfKat = $item['kategori'] ?: 'Proyek';
                    $pfMeta = $pfTgl !== '' ? ($pfKat . ' • ' . $pfTgl) : $pfKat;
                    ?>
                    <div class="col-md-6 col-lg-4 reveal">
                        <div class="portfolio-card"
                             data-portfolio-card
                             data-judul="<?= htmlspecialchars($item['judul']) ?>"
                             data-meta="<?= htmlspecialchars($pfMeta) ?>"
                             data-deskripsi="<?= htmlspecialchars($item['deskripsi'] ?? '') ?>"
                             data-gambar="<?= htmlspecialchars($pfImg) ?>">
                            <div class="portfolio-image">
                                <?php if ($pfImg !== ''): ?>
                                    <img src="<?= htmlspecialchars($pfImg) ?>"
                                         alt="<?= htmlspecialchars($item['judul']) ?>">
                                <?php else: ?>
                                    <div class="product-placeholder"><span>ASU.</span></div>
                                <?php endif; ?>
                                <span class="product-badge-top"><?= htmlspecialchars($pfKat) ?></span>
                            </div>
                            <div class="product-content">
                                <?php if ($pfTgl !== ''): ?>
                                    <small class="text-muted mb-1">
                                        <i class="bi bi-calendar3 me-1"></i><?= htmlspecialchars($pfTgl) ?>
                                    </small>
                                <?php endif; ?>
                                <h4><?= htmlspecialchars($item['judul']) ?></h4>
                                <p>
                                    <?= htmlspecialchars(
                                        mb_strimwidth(strip_tags($item['deskripsi'] ?? ''), 0, 130, '...')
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

<!-- LIGHTBOX MODAL PORTOFOLIO -->
<div class="modal fade" id="portfolioModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:14px;overflow:hidden;">
            <div class="position-relative bg-dark">
                <img id="pfModalImg" src="" alt="" class="w-100 d-none" style="max-height:420px;object-fit:cover;">
                <div id="pfModalPlaceholder" class="product-placeholder d-none" style="min-height:240px;">
                    <span>ASU.</span>
                </div>
                <button type="button"
                        class="btn-close btn-close-white position-absolute top-0 end-0 m-3 bg-dark bg-opacity-50 p-2 rounded-circle"
                        data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="p-4">
                <div class="product-category mb-1" id="pfModalMeta"></div>
                <h4 class="fw-bold mb-3" id="pfModalTitle"></h4>
                <p class="text-secondary lh-lg mb-0" id="pfModalDesc" style="white-space:pre-line;"></p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
