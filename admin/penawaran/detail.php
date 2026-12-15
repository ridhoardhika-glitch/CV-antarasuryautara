<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$idPenawaran = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idPenawaran <= 0) {
    header("Location: index.php");
    exit;
}

$pesanSukses = '';
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statusBaru = $_POST['status'] ?? '';
    if (!in_array($statusBaru, ['baru', 'diproses', 'selesai'], true)) {
        $pesanError = 'Status tidak valid.';
    } else {
        $upd = mysqli_prepare($conn, "UPDATE penawaran SET status = ? WHERE id_penawaran = ?");
        mysqli_stmt_bind_param($upd, "si", $statusBaru, $idPenawaran);
        if (mysqli_stmt_execute($upd)) {
            $pesanSukses = 'Status penawaran berhasil diperbarui.';
        } else {
            $pesanError = 'Gagal memperbarui status penawaran.';
        }
    }
}

$stmt = mysqli_prepare($conn, "SELECT * FROM penawaran WHERE id_penawaran = ?");
mysqli_stmt_bind_param($stmt, "i", $idPenawaran);
mysqli_stmt_execute($stmt);
$penawaran = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$penawaran) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

$stmtDetail = mysqli_prepare(
    $conn,
    "SELECT dp.*, p.nama_produk, p.harga, p.satuan
     FROM detail_penawaran dp
     INNER JOIN produk p ON dp.id_produk = p.id_produk
     WHERE dp.id_penawaran = ?"
);
mysqli_stmt_bind_param($stmtDetail, "i", $idPenawaran);
mysqli_stmt_execute($stmtDetail);
$detailItems = mysqli_stmt_get_result($stmtDetail);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Penawaran | ASU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6f9; font-family: 'Segoe UI', sans-serif; }
        .detail-card { background: white; padding: 28px; border-radius: 12px; border: 1px solid #e5eaf0; }
        .btn-save { background: #d9ae58; color: #102b46; font-weight: 700; }
        .btn-save:hover { background: #edc878; color: #102b46; }
    </style>
</head>
<body>
<div class="container py-5" style="max-width:920px;">
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <a href="index.php" class="text-decoration-none">← Kembali ke Permintaan Penawaran</a>
            <h3 class="fw-bold mt-2 mb-0">
                Detail Penawaran <code><?= htmlspecialchars($penawaran['kode_penawaran']) ?></code>
            </h3>
        </div>
        <span class="text-muted">
            Masuk: <?= date('d M Y, H:i', strtotime($penawaran['created_at'])) ?>
        </span>
    </div>

    <?php if ($pesanSukses !== ''): ?>
        <div class="alert alert-success"><?= htmlspecialchars($pesanSukses) ?></div>
    <?php endif; ?>
    <?php if ($pesanError !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($pesanError) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="detail-card h-100">
                <h5 class="fw-bold mb-3">Informasi Pelanggan</h5>
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width:35%;">Nama</th>
                        <td><?= htmlspecialchars($penawaran['nama_pelanggan']) ?></td>
                    </tr>
                    <tr>
                        <th>Perusahaan</th>
                        <td><?= htmlspecialchars($penawaran['perusahaan'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?= htmlspecialchars($penawaran['email'] ?: '-') ?></td>
                    </tr>
                    <tr>
                        <th>Telepon / WA</th>
                        <td><?= htmlspecialchars($penawaran['telepon']) ?></td>
                    </tr>
                    <tr>
                        <th>Pesan</th>
                        <td><?= nl2br(htmlspecialchars($penawaran['pesan'] ?: '-')) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="col-md-5">
            <div class="detail-card h-100">
                <h5 class="fw-bold mb-3">Status Tindak Lanjut</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Penawaran</label>
                        <select name="status" class="form-select">
                            <option value="baru" <?= $penawaran['status'] === 'baru' ? 'selected' : '' ?>>Baru</option>
                            <option value="diproses" <?= $penawaran['status'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= $penawaran['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-save w-100">Simpan Status</button>
                </form>
            </div>
        </div>

        <div class="col-12">
            <div class="detail-card">
                <h5 class="fw-bold mb-3">Produk / Layanan yang Diminta</h5>
                <?php if (mysqli_num_rows($detailItems) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk / Jasa</th>
                                    <th>Harga Acuan</th>
                                    <th>Jumlah</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($item = mysqli_fetch_assoc($detailItems)): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($item['nama_produk']) ?></td>
                                        <td>
                                            <?php if ($item['harga'] !== null): ?>
                                                Rp <?= number_format((float)$item['harga'], 0, ',', '.') ?>
                                                <?= !empty($item['satuan']) ? '/ ' . htmlspecialchars($item['satuan']) : '' ?>
                                            <?php else: ?>
                                                Hubungi Kami
                                            <?php endif; ?>
                                        </td>
                                        <td><?= (int)$item['jumlah'] ?> <?= htmlspecialchars($item['satuan'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($item['catatan'] ?: '-') ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted mb-0">Permintaan umum tanpa item produk spesifik.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
