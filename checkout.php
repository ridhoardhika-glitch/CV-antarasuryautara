<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/koneksi.php';

if (!isset($_SESSION['keranjang_penawaran']) || !is_array($_SESSION['keranjang_penawaran'])) {
    $_SESSION['keranjang_penawaran'] = [];
}

// Sinkronkan keranjang dari DB
$cartItems = [];
$estimasiTotal = 0.0;
$totalQty = 0;

if (count($_SESSION['keranjang_penawaran']) > 0) {
    $ids = array_filter(array_map('intval', array_keys($_SESSION['keranjang_penawaran'])), fn($v) => $v > 0);
    if (count($ids) > 0) {
        $idList = implode(',', $ids);
        $res = mysqli_query(
            $conn,
            "SELECT p.*, k.nama_kategori
             FROM produk p INNER JOIN kategori k ON p.id_kategori = k.id_kategori
             WHERE p.status = 'aktif' AND p.id_produk IN ($idList)"
        );
        $produkMap = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $produkMap[(int)$row['id_produk']] = $row;
        }

        foreach ($_SESSION['keranjang_penawaran'] as $idKey => $entry) {
            $id = (int)$idKey;
            if (!isset($produkMap[$id])) {
                unset($_SESSION['keranjang_penawaran'][$idKey]);
                continue;
            }
            $p = $produkMap[$id];
            $qty = max(1, (int)($entry['jumlah'] ?? 1));
            $harga = ($p['harga'] !== null && (float)$p['harga'] > 0) ? (float)$p['harga'] : 0.0;
            $subtotal = $harga * $qty;
            $totalQty += $qty;
            $estimasiTotal += $subtotal;

            $cartItems[] = [
                'produk' => $p,
                'jumlah' => $qty,
                'catatan' => (string)($entry['catatan'] ?? ''),
                'harga' => $harga,
                'subtotal' => $subtotal,
            ];
        }
    }
}

$pesanError = '';
$pesananBerhasil = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $perusahaan = trim($_POST['perusahaan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $pesan = trim($_POST['pesan'] ?? '');
    $catatanInput = $_POST['catatan_item'] ?? [];

    if (count($cartItems) === 0) {
        $pesanError = 'Daftar pesanan masih kosong. Silakan pilih produk atau layanan terlebih dahulu.';
    } elseif ($namaPelanggan === '' || $telepon === '') {
        $pesanError = 'Nama lengkap dan nomor telepon / WhatsApp wajib diisi.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanError = 'Format email tidak valid.';
    } else {
        $kodePenawaran = 'PNW-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        mysqli_begin_transaction($conn);
        try {
            $stmtPn = mysqli_prepare(
                $conn,
                "INSERT INTO penawaran (kode_penawaran, nama_pelanggan, perusahaan, email, telepon, pesan, status)
                 VALUES (?, ?, ?, ?, ?, ?, 'baru')"
            );
            mysqli_stmt_bind_param($stmtPn, "ssssss", $kodePenawaran, $namaPelanggan, $perusahaan, $email, $telepon, $pesan);
            if (!mysqli_stmt_execute($stmtPn)) {
                throw new Exception('Gagal membuat pesanan.');
            }
            $idPenawaran = mysqli_insert_id($conn);

            $stmtDet = mysqli_prepare(
                $conn,
                "INSERT INTO detail_penawaran (id_penawaran, id_produk, jumlah, catatan) VALUES (?, ?, ?, ?)"
            );

            $ringkasanWa = [];
            foreach ($cartItems as $ci) {
                $idP = (int)$ci['produk']['id_produk'];
                $qty = (int)$ci['jumlah'];
                $cat = trim((string)($catatanInput[$idP] ?? $ci['catatan'] ?? ''));

                mysqli_stmt_bind_param($stmtDet, "iiis", $idPenawaran, $idP, $qty, $cat);
                if (!mysqli_stmt_execute($stmtDet)) {
                    throw new Exception('Gagal menyimpan detail pesanan.');
                }

                $ringkasanWa[] = '- ' . $ci['produk']['nama_produk'] . ' (' . $qty . ' ' . ($ci['produk']['satuan'] ?: 'unit') . ')';
            }

            mysqli_commit($conn);

            $pesananBerhasil = [
                'kode' => $kodePenawaran,
                'nama' => $namaPelanggan,
                'perusahaan' => $perusahaan,
                'telepon' => $telepon,
                'email' => $email,
                'pesan' => $pesan,
                'items' => $cartItems,
                'estimasi' => $estimasiTotal,
                'wa_text' => "Halo CV Antara Surya Utara,\nSaya telah mengajukan pesanan melalui E-Catalog:\nKode: {$kodePenawaran}\nNama: {$namaPelanggan}\nPerusahaan: " . ($perusahaan ?: '-') . "\nDaftar Item:\n" . implode("\n", $ringkasanWa),
            ];

            $_SESSION['keranjang_penawaran'] = [];
            $cartItems = [];
        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $pesanError = 'Terjadi kesalahan saat menyimpan pesanan. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan | CV Antara Surya Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
$currentPage = 'checkout.php';
require_once 'includes/navbar.php';
?>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">ORDER CHECKOUT</span>
        <h1>Checkout <span>Daftar Pesanan</span></h1>
        <p>Tinjau item yang Anda pilih dan lengkapi data pemesan untuk mendapatkan penawaran resmi.</p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <?php if ($pesananBerhasil): ?>
            <div class="detail-card mx-auto" style="max-width: 820px;">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 pb-3 mb-4 border-bottom">
                    <div>
                        <span class="badge bg-success mb-2">Pesanan Tercatat</span>
                        <h3 class="fw-bold mb-1">Terima kasih, <?= htmlspecialchars($pesananBerhasil['nama']) ?>!</h3>
                        <p class="text-muted mb-0">
                            Kode Referensi Anda: <code class="fs-6"><?= htmlspecialchars($pesananBerhasil['kode']) ?></code>
                        </p>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success no-print" id="copyQuoteCodeBtn"
                            data-code="<?= htmlspecialchars($pesananBerhasil['kode']) ?>">
                        <i class="bi bi-clipboard me-1"></i>Salin Kode
                    </button>
                </div>

                <h6 class="fw-bold mb-3">Ringkasan Item Pesanan</h6>
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk / Layanan</th>
                                <th>Jumlah</th>
                                <th class="text-end">Subtotal Acuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pesananBerhasil['items'] as $item): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($item['produk']['nama_produk']) ?></td>
                                    <td><?= (int)$item['jumlah'] ?> <?= htmlspecialchars($item['produk']['satuan'] ?? '') ?></td>
                                    <td class="text-end">
                                        <?= $item['subtotal'] > 0 ? ('Rp ' . number_format($item['subtotal'], 0, ',', '.')) : 'Penawaran' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <?php if ($pesananBerhasil['estimasi'] > 0): ?>
                            <tfoot>
                                <tr>
                                    <th colspan="2">Estimasi Total</th>
                                    <th class="text-end">Rp <?= number_format($pesananBerhasil['estimasi'], 0, ',', '.') ?></th>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2 no-print">
                    <a href="lacak-penawaran.php?kode=<?= urlencode($pesananBerhasil['kode']) ?>&telepon=<?= urlencode($pesananBerhasil['telepon']) ?>"
                       class="btn btn-gold">
                        <i class="bi bi-search me-1"></i>Lacak Status Pesanan
                    </a>
                    <button type="button" onclick="window.print()" class="btn btn-navy">
                        <i class="bi bi-printer me-1"></i>Cetak Ringkasan
                    </button>
                    <a href="https://wa.me/?text=<?= rawurlencode($pesananBerhasil['wa_text']) ?>"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-outline-success">
                        <i class="bi bi-whatsapp me-1"></i>Kirim via WhatsApp
                    </a>
                    <a href="katalog.php" class="btn btn-outline-secondary ms-auto">
                        Kembali ke E-Catalog
                    </a>
                </div>
            </div>

        <?php elseif (count($cartItems) === 0): ?>
            <div class="catalog-empty mx-auto" style="max-width: 680px;">
                <i class="bi bi-bag fs-1 text-muted d-block mb-2"></i>
                <h4>Daftar Pesanan Masih Kosong</h4>
                <p>Pilih satu atau beberapa produk/layanan di E-Catalog untuk mulai mengajukan pesanan.</p>
                <a href="katalog.php" class="btn btn-gold">Jelajahi E-Catalog</a>
            </div>

        <?php else: ?>
            <?php if ($pesanError !== ''): ?>
                <div class="alert alert-danger mb-4"><?= htmlspecialchars($pesanError) ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="detail-card h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Item Pesanan (<?= $totalQty ?> unit)</h4>
                                <a href="katalog.php" class="small fw-semibold text-decoration-none">+ Tambah Item Lain</a>
                            </div>

                            <?php foreach ($cartItems as $ci): ?>
                                <?php $p = $ci['produk']; ?>
                                <div class="cart-drawer-item mb-3">
                                    <div class="d-flex justify-content-between align-items-start gap-3">
                                        <div>
                                            <span class="product-category"><?= htmlspecialchars($p['nama_kategori']) ?></span>
                                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($p['nama_produk']) ?></h6>
                                            <div class="small text-muted">
                                                <?= $ci['harga'] > 0
                                                    ? ('Rp ' . number_format($ci['harga'], 0, ',', '.') . (!empty($p['satuan']) ? ' / ' . htmlspecialchars($p['satuan']) : ''))
                                                    : 'Harga Penawaran' ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark border">
                                                <?= (int)$ci['jumlah'] ?> <?= htmlspecialchars($p['satuan'] ?? 'unit') ?>
                                            </span>
                                            <?php if ($ci['subtotal'] > 0): ?>
                                                <div class="fw-bold small mt-1" style="color:var(--navy-800);">
                                                    Rp <?= number_format($ci['subtotal'], 0, ',', '.') ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <input type="text"
                                               name="catatan_item[<?= (int)$p['id_produk'] ?>]"
                                               class="form-control form-control-sm"
                                               value="<?= htmlspecialchars($ci['catatan']) ?>"
                                               placeholder="Catatan khusus untuk item ini (opsional)">
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php if ($estimasiTotal > 0): ?>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <span class="text-muted fw-semibold">Estimasi Total Sementara</span>
                                    <strong class="fs-5" style="color:var(--navy-800);">
                                        Rp <?= number_format($estimasiTotal, 0, ',', '.') ?>
                                    </strong>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="detail-card h-100">
                            <span class="section-label">DATA PEMESAN</span>
                            <h4 class="fw-bold mt-1 mb-3">Lengkapi Informasi Kontak</h4>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Lengkap *</label>
                                <input type="text" name="nama_pelanggan" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($_POST['nama_pelanggan'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Perusahaan / Instansi</label>
                                <input type="text" name="perusahaan" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($_POST['perusahaan'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">No. Telepon / WhatsApp *</label>
                                <input type="text" name="telepon" class="form-control" maxlength="30"
                                       value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Jadwal / Pesan Tambahan</label>
                                <textarea name="pesan" class="form-control" rows="3"
                                          placeholder="Contoh: Rencana acara bulan depan atau alamat pengiriman..."><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                            </div>

                            <button type="submit" class="btn btn-gold w-100">
                                Kirim Pesanan &amp; Dapatkan Kode <i class="bi bi-check2-circle ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
