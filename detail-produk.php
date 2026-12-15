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
            $pesanSukses = 'Permintaan penawaran Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.';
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produk ? htmlspecialchars($produk['nama_produk']) . ' | ' : '' ?>E-Catalog | CV Antara Surya Utara</title>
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
                <li class="nav-item"><a class="nav-link active" href="katalog.php">E-Catalog</a></li>
                <li class="nav-item"><a class="nav-link" href="portofolio.php">Portofolio</a></li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-contact" href="kontak.php">Hubungi Kami</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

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
                <ol class="breadcrumb">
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
                                     alt="<?= htmlspecialchars($produk['nama_produk']) ?>">
                            <?php else: ?>
                                <div class="product-placeholder" style="min-height:360px;">
                                    <span>ASU.</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <span class="product-category"><?= htmlspecialchars($produk['nama_kategori']) ?></span>
                        <h1 class="fw-bold mt-2 mb-3" style="font-size: clamp(26px, 3vw, 34px);">
                            <?= htmlspecialchars($produk['nama_produk']) ?>
                        </h1>

                        <div class="detail-price mb-4">
                            <?php if ($produk['harga'] !== null && (float)$produk['harga'] > 0): ?>
                                Rp <?= number_format((float)$produk['harga'], 0, ',', '.') ?>
                                <?php if (!empty($produk['satuan'])): ?>
                                    <small class="text-muted fw-normal fs-6">/ <?= htmlspecialchars($produk['satuan']) ?></small>
                                <?php endif; ?>
                            <?php else: ?>
                                Harga Penawaran (Hubungi Kami)
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-uppercase text-muted" style="font-size:12px;letter-spacing:1px;">
                                Deskripsi
                            </h6>
                            <p class="text-secondary lh-lg mb-0">
                                <?= !empty($produk['deskripsi'])
                                    ? nl2br(htmlspecialchars($produk['deskripsi']))
                                    : 'Belum ada deskripsi tambahan untuk layanan/produk ini.' ?>
                            </p>
                        </div>

                        <?php if (!empty($produk['spesifikasi'])): ?>
                            <div class="detail-spec-box mb-4">
                                <h6 class="fw-bold text-uppercase text-muted mb-2" style="font-size:12px;letter-spacing:1px;">
                                    Spesifikasi / Cakupan Layanan
                                </h6>
                                <div class="text-secondary lh-lg mb-0">
                                    <?= nl2br(htmlspecialchars($produk['spesifikasi'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="#form-penawaran" class="btn btn-gold">
                                Ajukan Penawaran
                            </a>
                            <a href="katalog.php" class="btn btn-outline-secondary px-4">
                                ← Kembali ke Katalog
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
                            Isi formulir di samping untuk mendapatkan penawaran harga resmi dari tim CV Antara Surya Utara.
                        </p>
                        <div class="detail-spec-box mt-3">
                            <small class="text-muted d-block">Item Dipilih:</small>
                            <strong><?= htmlspecialchars($produk['nama_produk']) ?></strong>
                            <?php if (!empty($produk['satuan'])): ?>
                                <div class="text-muted small">Satuan: <?= htmlspecialchars($produk['satuan']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <?php if ($pesanSukses !== ''): ?>
                            <div class="alert alert-success">
                                <strong><?= htmlspecialchars($pesanSukses) ?></strong><br>
                                Kode Referensi Penawaran: <code><?= htmlspecialchars($kodePenawaranBaru) ?></code>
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
                                    <label class="form-label fw-semibold">Nama Perusahaan / Instansi</label>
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
                                    <label class="form-label fw-semibold">Jumlah Kebutuhan *</label>
                                    <input type="number" name="jumlah" class="form-control" min="1"
                                           value="<?= htmlspecialchars($_POST['jumlah'] ?? '1') ?>" required>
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
                                    <button type="submit" class="btn btn-gold px-4">Kirim Permintaan Penawaran</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- PRODUK TERKAIT -->
            <?php if (count($produkTerkait) > 0): ?>
                <div class="pt-2">
                    <h4 class="fw-bold mb-4">Produk & Layanan Terkait</h4>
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
                                    </div>
                                    <div class="product-content">
                                        <span class="product-category"><?= htmlspecialchars($item['nama_kategori']) ?></span>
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
                                                Lihat Detail →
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
