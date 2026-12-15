<?php
require_once 'config/koneksi.php';

$slug = trim($_GET['slug'] ?? '');
$produk = null;

if ($slug !== '') {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT p.*, k.nama_kategori, k.slug AS kategori_slug
         FROM produk p
         INNER JOIN kategori k ON p.id_kategori = k.id_kategori
         WHERE p.slug = ? AND p.status = 'aktif'
         LIMIT 1"
    );
    mysqli_stmt_bind_param($stmt, "s", $slug);
    mysqli_stmt_execute($stmt);
    $produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$pesanSukses = '';
$pesanError = '';
$kodePenawaranBaru = '';

if ($produk && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $perusahaan = trim($_POST['perusahaan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
    $catatan = trim($_POST['catatan'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');

    if ($namaPelanggan === '' || $telepon === '') {
        $pesanError = 'Nama lengkap dan nomor telepon / WhatsApp wajib diisi.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanError = 'Format email tidak valid.';
    } else {
        $kodePenawaran = 'PNW-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        mysqli_begin_transaction($conn);
        try {
            $stmtPenawaran = mysqli_prepare(
                $conn,
                "INSERT INTO penawaran (kode_penawaran, nama_pelanggan, perusahaan, email, telepon, pesan, status)
                 VALUES (?, ?, ?, ?, ?, ?, 'baru')"
            );
            mysqli_stmt_bind_param(
                $stmtPenawaran,
                "ssssss",
                $kodePenawaran,
                $namaPelanggan,
                $perusahaan,
                $email,
                $telepon,
                $pesan
            );
            if (!mysqli_stmt_execute($stmtPenawaran)) {
                throw new Exception('Gagal menyimpan penawaran.');
            }

            $idPenawaran = mysqli_insert_id($conn);
            $idProduk = (int)$produk['id_produk'];

            $stmtDetail = mysqli_prepare(
                $conn,
                "INSERT INTO detail_penawaran (id_penawaran, id_produk, jumlah, catatan)
                 VALUES (?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmtDetail, "iiis", $idPenawaran, $idProduk, $jumlah, $catatan);
            if (!mysqli_stmt_execute($stmtDetail)) {
                throw new Exception('Gagal menyimpan detail penawaran.');
            }

            mysqli_commit($conn);
            $kodePenawaranBaru = $kodePenawaran;
            $pesanSukses = 'Permintaan penawaran Anda berhasil dikirim! Tim kami akan segera menindaklanjuti.';
            $_POST = [];
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $pesanError = 'Terjadi kesalahan saat mengirim permintaan penawaran. Silakan coba lagi.';
        }
    }
}

$produkTerkait = [];
if ($produk) {
    $stmtTerkait = mysqli_prepare(
        $conn,
        "SELECT p.*, k.nama_kategori
         FROM produk p
         INNER JOIN kategori k ON p.id_kategori = k.id_kategori
         WHERE p.status = 'aktif' AND p.id_produk != ? AND p.id_kategori = ?
         ORDER BY p.created_at DESC
         LIMIT 3"
    );
    $idP = (int)$produk['id_produk'];
    $idK = (int)$produk['id_kategori'];
    mysqli_stmt_bind_param($stmtTerkait, "ii", $idP, $idK);
    mysqli_stmt_execute($stmtTerkait);
    $resTerkait = mysqli_stmt_get_result($stmtTerkait);
    while ($rowT = mysqli_fetch_assoc($resTerkait)) {
        $produkTerkait[] = $rowT;
    }
}

$hargaUnit = ($produk && $produk['harga'] !== null && (float)$produk['harga'] > 0)
    ? (float)$produk['harga']
    : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk ? htmlspecialchars($produk['nama_produk']) . ' | ' : '' ?>E-Catalog | CV Antara Surya Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
$currentPage = 'detail-produk.php';
require_once 'includes/navbar.php';
?>

<section class="detail-section">
    <div class="container">
        <?php if (!$produk): ?>
            <div class="catalog-empty">
                <h4>Produk atau Layanan Tidak Ditemukan</h4>
                <p>Item yang Anda cari mungkin sudah tidak tersedia atau alamat tautan tidak sesuai.</p>
                <a href="katalog.php" class="btn btn-gold">Kembali ke E-Catalog</a>
            </div>
        <?php else: ?>
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="katalog.php" class="text-decoration-none">E-Catalog</a></li>
                    <li class="breadcrumb-item">
                        <a href="katalog.php?kategori=<?= urlencode($produk['kategori_slug']) ?>" class="text-decoration-none">
                            <?= htmlspecialchars($produk['nama_kategori']) ?>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= htmlspecialchars($produk['nama_produk']) ?>
                    </li>
                </ol>
            </nav>

            <div class="detail-card mb-5">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-5">
                        <div class="detail-image-box">
                            <?php if (!empty($produk['gambar'])): ?>
                                <img src="uploads/produk/<?= htmlspecialchars($produk['gambar']) ?>"
                                     alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                                     data-bs-toggle="modal" data-bs-target="#imageZoomModal"
                                     title="Klik untuk memperbesar gambar">
                            <?php else: ?>
                                <div class="product-placeholder" style="min-height:350px;">
                                    <span>ASU.</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($produk['gambar'])): ?>
                            <div class="text-muted small mt-2 text-center">
                                <i class="bi bi-zoom-in me-1"></i>Klik gambar untuk melihat ukuran penuh
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="col-lg-7">
                        <span class="product-category"><?= htmlspecialchars($produk['nama_kategori']) ?></span>
                        <h1 class="fw-bold mt-2 mb-3" style="font-size: clamp(24px, 3vw, 32px);">
                            <?= htmlspecialchars($produk['nama_produk']) ?>
                        </h1>

                        <div class="detail-price mb-4">
                            <?php if ($hargaUnit > 0): ?>
                                Rp <?= number_format($hargaUnit, 0, ',', '.') ?>
                                <?php if (!empty($produk['satuan'])): ?>
                                    <small class="text-muted fw-normal fs-6">/ <?= htmlspecialchars($produk['satuan']) ?></small>
                                <?php endif; ?>
                            <?php else: ?>
                                Harga Penawaran <small class="text-muted fw-normal fs-6">(Hubungi Kami)</small>
                            <?php endif; ?>
                        </div>

                        <!-- TABS DESKRIPSI & SPESIFIKASI -->
                        <ul class="nav nav-tabs detail-tabs mb-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDeskripsi" type="button" role="tab">
                                    Deskripsi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabSpesifikasi" type="button" role="tab">
                                    Spesifikasi &amp; Cakupan
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content mb-4">
                            <div class="tab-pane fade show active" id="tabDeskripsi" role="tabpanel">
                                <p class="text-secondary lh-lg mb-0">
                                    <?= !empty($produk['deskripsi'])
                                        ? nl2br(htmlspecialchars($produk['deskripsi']))
                                        : 'Belum ada deskripsi tambahan untuk layanan/produk ini.' ?>
                                </p>
                            </div>
                            <div class="tab-pane fade" id="tabSpesifikasi" role="tabpanel">
                                <div class="detail-spec-box">
                                    <?php if (!empty($produk['spesifikasi'])): ?>
                                        <div class="text-secondary lh-lg mb-0">
                                            <?= nl2br(htmlspecialchars($produk['spesifikasi'])) ?>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-muted mb-0">Spesifikasi dapat disesuaikan berdasarkan kebutuhan proyek Anda.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3">
                            <button type="button"
                                    class="btn btn-gold"
                                    data-add-to-cart
                                    data-id="<?= (int)$produk['id_produk'] ?>">
                                <i class="bi bi-bag-plus me-1"></i>Tambah ke Daftar Pesanan
                            </button>
                            <a href="#form-penawaran" class="btn btn-navy">
                                <i class="bi bi-file-earmark-text me-1"></i>Pesan Langsung di Sini
                            </a>
                            <a href="katalog.php" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM PENAWARAN -->
            <div id="form-penawaran" class="detail-card mb-5">
                <div class="row g-4">
                    <div class="col-lg-5">
                        <span class="section-label">REQUEST QUOTATION</span>
                        <h3 class="fw-bold mt-2">Ajukan Permintaan Penawaran</h3>
                        <p class="text-muted lh-lg">
                            Tertarik dengan <strong><?= htmlspecialchars($produk['nama_produk']) ?></strong>?
                            Isi formulir ini untuk mendapatkan penawaran harga resmi dari CV Antara Surya Utara.
                        </p>
                        <div class="detail-spec-box mt-3">
                            <small class="text-muted d-block">Item Dipilih:</small>
                            <strong class="d-block mt-1"><?= htmlspecialchars($produk['nama_produk']) ?></strong>
                            <?php if (!empty($produk['satuan'])): ?>
                                <div class="text-muted small mt-1">Satuan: <?= htmlspecialchars($produk['satuan']) ?></div>
                            <?php endif; ?>
                            <?php if ($hargaUnit > 0): ?>
                                <div class="fw-bold mt-2" style="color:var(--navy-800);" id="qtyEstimate">
                                    Estimasi: Rp <?= number_format($hargaUnit, 0, ',', '.') ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <?php if ($pesanSukses !== ''): ?>
                            <div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <strong><?= htmlspecialchars($pesanSukses) ?></strong><br>
                                    Kode Referensi: <code class="fs-6"><?= htmlspecialchars($kodePenawaranBaru) ?></code>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-success" id="copyQuoteCodeBtn"
                                        data-code="<?= htmlspecialchars($kodePenawaranBaru) ?>">
                                    <i class="bi bi-clipboard me-1"></i>Salin Kode
                                </button>
                            </div>
                        <?php endif; ?>
                        <?php if ($pesanError !== ''): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($pesanError) ?></div>
                        <?php endif; ?>

                        <form method="POST" action="#form-penawaran">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap *</label>
                                    <input type="text" name="nama_pelanggan" class="form-control" maxlength="150"
                                           value="<?= htmlspecialchars($_POST['nama_pelanggan'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Perusahaan / Instansi</label>
                                    <input type="text" name="perusahaan" class="form-control" maxlength="150"
                                           value="<?= htmlspecialchars($_POST['perusahaan'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">No. Telepon / WhatsApp *</label>
                                    <input type="text" name="telepon" class="form-control" maxlength="30"
                                           value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" name="email" class="form-control" maxlength="150"
                                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold d-block">Jumlah *</label>
                                    <div class="qty-stepper">
                                        <button type="button" id="qtyMinus" aria-label="Kurangi jumlah">-</button>
                                        <input type="number" name="jumlah" id="qtyInput" min="1"
                                               data-unit-price="<?= $hargaUnit ?>"
                                               value="<?= htmlspecialchars($_POST['jumlah'] ?? '1') ?>" required>
                                        <button type="button" id="qtyPlus" aria-label="Tambah jumlah">+</button>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Catatan Item (Opsional)</label>
                                    <input type="text" name="catatan" class="form-control"
                                           value="<?= htmlspecialchars($_POST['catatan'] ?? '') ?>"
                                           placeholder="Contoh: Tanggal pelaksanaan atau spesifikasi khusus">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Pesan Tambahan</label>
                                    <textarea name="pesan" class="form-control" rows="3"
                                              placeholder="Sampaikan detail kebutuhan atau jadwal proyek Anda..."><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-gold px-4">
                                        Kirim Permintaan Penawaran <i class="bi bi-send ms-1"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- PRODUK TERKAIT -->
            <?php if (count($produkTerkait) > 0): ?>
                <div class="pt-2">
                    <h4 class="fw-bold mb-4">Produk &amp; Layanan Terkait</h4>
                    <div class="row g-4">
                        <?php foreach ($produkTerkait as $item): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="product-card">
                                    <div class="product-image">
                                        <?php if (!empty($item['gambar'])): ?>
                                            <img src="uploads/produk/<?= htmlspecialchars($item['gambar']) ?>"
                                                 alt="<?= htmlspecialchars($item['nama_produk']) ?>">
                                        <?php else: ?>
                                            <div class="product-placeholder"><span>ASU.</span></div>
                                        <?php endif; ?>
                                        <span class="product-badge-top"><?= htmlspecialchars($item['nama_kategori']) ?></span>
                                    </div>
                                    <div class="product-content">
                                        <h4><?= htmlspecialchars($item['nama_produk']) ?></h4>
                                        <div class="product-bottom">
                                            <div class="product-price">
                                                <?php if ($item['harga'] !== null && (float)$item['harga'] > 0): ?>
                                                    Rp <?= number_format((float)$item['harga'], 0, ',', '.') ?>
                                                <?php else: ?>
                                                    Hubungi Kami
                                                <?php endif; ?>
                                            </div>
                                            <a href="detail-produk.php?slug=<?= urlencode($item['slug']) ?>" class="product-link">
                                                Lihat Detail <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php if ($produk && !empty($produk['gambar'])): ?>
<div class="modal fade" id="imageZoomModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="text-end mb-2">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <img src="uploads/produk/<?= htmlspecialchars($produk['gambar']) ?>"
                 alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                 class="img-fluid rounded shadow-lg">
        </div>
    </div>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
