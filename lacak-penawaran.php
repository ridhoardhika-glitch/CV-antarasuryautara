<?php
require_once 'config/koneksi.php';

$kodeInput = strtoupper(trim($_GET['kode'] ?? $_POST['kode'] ?? ''));
$teleponInput = trim($_GET['telepon'] ?? $_POST['telepon'] ?? '');

$hasil = null;
$items = [];
$pesanError = '';
$sudahCari = ($kodeInput !== '');

function normalizePhoneDigits(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone);
    if (str_starts_with($digits, '62')) {
        $digits = '0' . substr($digits, 2);
    }
    return $digits;
}

if ($sudahCari) {
    if ($teleponInput === '') {
        $pesanError = 'Masukkan nomor telepon / WhatsApp yang Anda gunakan saat mengajukan pesanan untuk verifikasi.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT * FROM penawaran WHERE kode_penawaran = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $kodeInput);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$row) {
            $pesanError = 'Kode pesanan tidak ditemukan. Periksa kembali kode referensi Anda.';
        } else {
            $dbPhone = normalizePhoneDigits((string)$row['telepon']);
            $userPhone = normalizePhoneDigits($teleponInput);

            if ($dbPhone === '' || $userPhone !== $dbPhone) {
                $pesanError = 'Nomor telepon tidak cocok dengan kode pesanan tersebut.';
            } else {
                $hasil = $row;
                $idPn = (int)$row['id_penawaran'];
                $stmtItems = mysqli_prepare(
                    $conn,
                    "SELECT dp.*, p.nama_produk, p.slug, p.harga, p.satuan
                     FROM detail_penawaran dp
                     INNER JOIN produk p ON dp.id_produk = p.id_produk
                     WHERE dp.id_penawaran = ?"
                );
                mysqli_stmt_bind_param($stmtItems, "i", $idPn);
                mysqli_stmt_execute($stmtItems);
                $resItems = mysqli_stmt_get_result($stmtItems);
                while ($it = mysqli_fetch_assoc($resItems)) {
                    $items[] = $it;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Status Pesanan | CV Antara Surya Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
$currentPage = 'lacak-penawaran.php';
require_once 'includes/navbar.php';
?>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">ORDER TRACKING</span>
        <h1>Lacak Status <span>Pesanan &amp; Penawaran</span></h1>
        <p>
            Pantau perkembangan pengajuan penawaran atau pemesanan Anda secara langsung
            menggunakan kode referensi dan nomor telepon terdaftar.
        </p>
    </div>
</section>

<section class="page-section">
    <div class="container" style="max-width: 920px;">
        <div class="detail-card mb-4 no-print">
            <form method="GET" action="lacak-penawaran.php" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Kode Pesanan / Penawaran *</label>
                    <input type="text" name="kode" class="form-control"
                           placeholder="Contoh: PNW-20261215-A1B2"
                           value="<?= htmlspecialchars($kodeInput) ?>" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">No. Telepon / WhatsApp *</label>
                    <input type="text" name="telepon" class="form-control"
                           placeholder="Nomor saat mengajukan pesanan"
                           value="<?= htmlspecialchars($teleponInput) ?>" required>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-gold" style="height:42px;">
                        <i class="bi bi-search me-1"></i>Lacak
                    </button>
                </div>
            </form>
        </div>

        <?php if ($pesanError !== ''): ?>
            <div class="alert alert-warning d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span><?= htmlspecialchars($pesanError) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($hasil): ?>
            <?php
            $status = $hasil['status'];
            $step1Class = $status === 'baru' ? 'is-current' : 'is-done';
            $step2Class = $status === 'diproses' ? 'is-current' : ($status === 'selesai' ? 'is-done' : '');
            $step3Class = $status === 'selesai' ? 'is-current' : '';
            ?>
            <div class="detail-card">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-3 mb-4 border-bottom">
                    <div>
                        <span class="section-label">STATUS PENGAJUAN</span>
                        <h3 class="fw-bold mt-1 mb-1">
                            Kode: <code><?= htmlspecialchars($hasil['kode_penawaran']) ?></code>
                        </h3>
                        <small class="text-muted">
                            Diajukan pada <?= date('d M Y, H:i', strtotime($hasil['created_at'])) ?> WIB
                        </small>
                    </div>
                    <div class="d-flex gap-2 no-print">
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-printer me-1"></i>Cetak Ringkasan
                        </button>
                    </div>
                </div>

                <!-- PROGRESS STEPS -->
                <div class="track-steps mb-4">
                    <div class="track-step <?= $step1Class ?>">
                        <small class="text-muted fw-bold d-block">TAHAP 01</small>
                        <div class="fw-bold mt-1">
                            <i class="bi bi-inbox me-1"></i>Baru Diterima
                        </div>
                    </div>
                    <div class="track-step <?= $step2Class ?>">
                        <small class="text-muted fw-bold d-block">TAHAP 02</small>
                        <div class="fw-bold mt-1">
                            <i class="bi bi-gear me-1"></i>Sedang Diproses
                        </div>
                    </div>
                    <div class="track-step <?= $step3Class ?>">
                        <small class="text-muted fw-bold d-block">TAHAP 03</small>
                        <div class="fw-bold mt-1">
                            <i class="bi bi-check2-circle me-1"></i>Selesai
                        </div>
                    </div>
                </div>

                <!-- INFO PEMESAN -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="detail-spec-box h-100">
                            <div class="small text-muted mb-1">Pemesan</div>
                            <div class="fw-bold"><?= htmlspecialchars($hasil['nama_pelanggan']) ?></div>
                            <div class="small text-secondary mt-1">
                                <?= htmlspecialchars($hasil['perusahaan'] ?: 'Perorangan / Umum') ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="detail-spec-box h-100">
                            <div class="small text-muted mb-1">Kontak &amp; Catatan</div>
                            <div class="fw-bold"><?= htmlspecialchars($hasil['telepon']) ?></div>
                            <div class="small text-secondary mt-1">
                                <?= htmlspecialchars($hasil['email'] ?: '-') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if (!empty($hasil['pesan'])): ?>
                    <div class="detail-spec-box mb-4">
                        <div class="small text-muted mb-1">Pesan / Kebutuhan</div>
                        <div class="small text-dark"><?= nl2br(htmlspecialchars($hasil['pesan'])) ?></div>
                    </div>
                <?php endif; ?>

                <!-- DAFTAR ITEM -->
                <h5 class="fw-bold mb-3">Rincian Item Pesanan</h5>
                <?php if (count($items) > 0): ?>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Produk / Layanan</th>
                                    <th>Harga Acuan</th>
                                    <th>Jumlah</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($items as $it): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-semibold">
                                            <a href="detail-produk.php?slug=<?= urlencode($it['slug']) ?>" class="text-decoration-none">
                                                <?= htmlspecialchars($it['nama_produk']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php if ($it['harga'] !== null && (float)$it['harga'] > 0): ?>
                                                Rp <?= number_format((float)$it['harga'], 0, ',', '.') ?>
                                                <?= !empty($it['satuan']) ? '/ ' . htmlspecialchars($it['satuan']) : '' ?>
                                            <?php else: ?>
                                                Penawaran
                                            <?php endif; ?>
                                        </td>
                                        <td><?= (int)$it['jumlah'] ?> <?= htmlspecialchars($it['satuan'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($it['catatan'] ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Permintaan konsultasi umum tanpa item produk spesifik.</p>
                <?php endif; ?>
            </div>
        <?php elseif (!$sudahCari): ?>
            <div class="catalog-empty">
                <i class="bi bi-upc-scan fs-1 text-muted d-block mb-2"></i>
                <h4>Masukkan Kode Pesanan Anda</h4>
                <p class="mb-3">
                    Setelah mengajukan pesanan atau penawaran, Anda akan mendapatkan kode referensi
                    berawalan <code>PNW-</code> untuk memantau statusnya di halaman ini.
                </p>
                <a href="katalog.php" class="btn btn-gold">Jelajahi E-Catalog</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
