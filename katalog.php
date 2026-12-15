<?php
require_once 'config/koneksi.php';

$keyword = trim($_GET['cari'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');

$queryKategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
$daftarKategori = [];
while ($rowK = mysqli_fetch_assoc($queryKategori)) {
    $daftarKategori[] = $rowK;
}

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
mysqli_stmt_bind_param($stmt, "sssss", $keyword, $keyword, $keyword, $kategori, $kategori);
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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-live-sync="catalog">

<?php
$currentPage = 'katalog.php';
require_once 'includes/navbar.php';
?>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">OUR PRODUCTS &amp; SERVICES</span>
        <h1>E-Catalog <span>CV Antara Surya Utara</span></h1>
        <p>
            Telusuri daftar produk pengadaan, paket event organizer, dan layanan profesional
            yang siap disesuaikan dengan kebutuhan perusahaan Anda.
        </p>
    </div>
</section>

<section class="catalog-section">
    <div class="container">
        <div class="catalog-heading">
            <div>
                <span class="section-label">OUR CATALOG</span>
                <h2 class="fw-bold mt-1 mb-1">Jelajahi Produk &amp; Layanan</h2>
                <p class="text-muted mb-0">Filter berdasarkan kategori, urutkan harga, atau pratinjau cepat.</p>
            </div>
            <div class="catalog-total" id="catalogTotalCount">
                <?= $totalProduk ?> Produk / Layanan
            </div>
        </div>

        <!-- TOOLBAR FILTER, PENCARIAN & SORT -->
        <div class="catalog-toolbar">
            <form action="katalog.php" method="GET" class="row g-3 align-items-center">
                <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>">

                <div class="col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="catalogLiveSearch"
                            name="cari"
                            class="form-control border-start-0 ps-0"
                            placeholder="Ketik untuk mencari produk atau layanan..."
                            value="<?= htmlspecialchars($keyword) ?>"
                        >
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <select id="catalogSort" class="form-select" aria-label="Urutkan katalog">
                        <option value="terbaru">Urutkan: Terbaru</option>
                        <option value="harga-asc">Harga: Terendah ke Tertinggi</option>
                        <option value="harga-desc">Harga: Tertinggi ke Terendah</option>
                        <option value="nama-asc">Nama: A – Z</option>
                    </select>
                </div>

                <div class="col-md-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-navy w-100 py-2">
                        Cari
                    </button>
                    <?php if ($keyword !== '' || $kategori !== ''): ?>
                        <a href="katalog.php" class="btn btn-outline-secondary d-flex align-items-center" title="Reset Filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>

            <!-- KATEGORI PILLS -->
            <div class="filter-pills" id="catalogFilterPills">
                <a href="katalog.php<?= $keyword !== '' ? '?cari=' . urlencode($keyword) : '' ?>"
                   class="filter-pill <?= $kategori === '' ? 'is-active' : '' ?>">
                    <span class="pill-dot"></span>
                    Semua Kategori
                </a>
                <?php foreach ($daftarKategori as $kat): ?>
                    <?php
                    $qs = ['kategori' => $kat['slug']];
                    if ($keyword !== '') {
                        $qs['cari'] = $keyword;
                    }
                    ?>
                    <a href="katalog.php?<?= http_build_query($qs) ?>"
                       class="filter-pill <?= $kategori === $kat['slug'] ? 'is-active' : '' ?>">
                        <span class="pill-dot"></span>
                        <?= htmlspecialchars($kat['nama_kategori']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- DAFTAR PRODUK -->
        <div class="row g-4 mt-2" id="catalogGrid">
            <?php if ($totalProduk > 0): ?>
                <?php $orderIdx = 0; while ($produk = mysqli_fetch_assoc($hasilProduk)): ?>
                    <?php
                    $hargaNum = ($produk['harga'] !== null && (float)$produk['harga'] > 0) ? (float)$produk['harga'] : 0;
                    $hargaText = $hargaNum > 0
                        ? 'Rp ' . number_format($hargaNum, 0, ',', '.')
                        : 'Hubungi Kami';
                    $imgUrl = !empty($produk['gambar'])
                        ? 'uploads/produk/' . $produk['gambar']
                        : '';
                    $searchHay = $produk['nama_produk'] . ' ' . $produk['nama_kategori'] . ' ' . strip_tags($produk['deskripsi'] ?? '');
                    ?>
                    <div class="col-md-6 col-lg-4"
                         data-catalog-item
                         data-order="<?= $orderIdx++ ?>"
                         data-harga="<?= $hargaNum ?>"
                         data-nama="<?= htmlspecialchars($produk['nama_produk']) ?>"
                         data-search="<?= htmlspecialchars($searchHay) ?>">

                        <div class="product-card">
                            <div class="product-image">
                                <?php if ($imgUrl !== ''): ?>
                                    <img src="<?= htmlspecialchars($imgUrl) ?>"
                                         alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                                <?php else: ?>
                                    <div class="product-placeholder"><span>ASU.</span></div>
                                <?php endif; ?>

                                <span class="product-badge-top"><?= htmlspecialchars($produk['nama_kategori']) ?></span>

                                <button type="button"
                                        class="product-quick-btn"
                                        data-quick-view
                                        data-nama="<?= htmlspecialchars($produk['nama_produk']) ?>"
                                        data-kategori="<?= htmlspecialchars($produk['nama_kategori']) ?>"
                                        data-harga-text="<?= htmlspecialchars($hargaText . (!empty($produk['satuan']) && $hargaNum > 0 ? ' / ' . $produk['satuan'] : '')) ?>"
                                        data-deskripsi="<?= htmlspecialchars($produk['deskripsi'] ?? '') ?>"
                                        data-spesifikasi="<?= htmlspecialchars($produk['spesifikasi'] ?? '') ?>"
                                        data-gambar="<?= htmlspecialchars($imgUrl) ?>"
                                        data-url="detail-produk.php?slug=<?= urlencode($produk['slug']) ?>">
                                    <i class="bi bi-eye me-1"></i>Pratinjau
                                </button>
                            </div>

                            <div class="product-content">
                                <h4><?= htmlspecialchars($produk['nama_produk']) ?></h4>
                                <p>
                                    <?= htmlspecialchars(
                                        mb_strimwidth(strip_tags($produk['deskripsi'] ?? ''), 0, 110, '...')
                                    ) ?>
                                </p>
                                <div class="product-bottom">
                                    <div class="product-price">
                                        <?= htmlspecialchars($hargaText) ?>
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
            <?php else: ?>
                <div class="col-12">
                    <div class="catalog-empty">
                        <h4>Produk Belum Tersedia</h4>
                        <p>Belum ada produk atau layanan yang sesuai dengan pencarian Anda.</p>
                        <a href="katalog.php" class="btn btn-gold">Lihat Semua Katalog</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="catalog-empty mt-4 d-none" id="catalogClientEmpty">
            <h4>Tidak Ada Hasil Pencarian</h4>
            <p class="mb-3">Coba ubah kata kunci pencarian Anda atau reset filter.</p>
            <a href="katalog.php" class="btn btn-gold">Reset Pencarian</a>
        </div>
    </div>
</section>

<!-- MODAL QUICK VIEW -->
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:14px;overflow:hidden;">
            <div class="row g-0">
                <div class="col-md-5 bg-light d-flex align-items-center justify-content-center" style="min-height:280px;">
                    <img id="qvImg" src="" alt="" class="w-100 h-100 d-none" style="object-fit:cover;max-height:420px;">
                    <div id="qvPlaceholder" class="product-placeholder d-none" style="min-height:280px;">
                        <span>ASU.</span>
                    </div>
                </div>
                <div class="col-md-7 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="product-category" id="qvCategory"></span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <h4 class="fw-bold mb-2" id="qvTitle"></h4>
                    <div class="fw-bold fs-5 mb-3" style="color:var(--navy-800);" id="qvPrice"></div>
                    <p class="text-secondary small lh-lg mb-3" id="qvDesc"></p>
                    <div class="detail-spec-box mb-3 d-none" id="qvSpecWrap">
                        <div class="fw-bold small text-uppercase text-muted mb-1">Spesifikasi</div>
                        <div class="small text-secondary" id="qvSpec" style="white-space:pre-line;"></div>
                    </div>
                    <div class="mt-auto d-flex gap-2 pt-2">
                        <a href="#" id="qvLink" class="btn btn-gold flex-grow-1">
                            Detail &amp; Ajukan Penawaran <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
