<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$statusFilter = $_GET['status'] ?? '';
$statusValid = ['baru', 'diproses', 'selesai'];
if (!in_array($statusFilter, $statusValid, true)) {
    $statusFilter = '';
}

$sql = "SELECT pn.*, COUNT(dp.id_detail) AS total_item
        FROM penawaran pn
        LEFT JOIN detail_penawaran dp ON pn.id_penawaran = dp.id_penawaran
        WHERE (? = '' OR pn.status = ?)
        GROUP BY pn.id_penawaran
        ORDER BY pn.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $statusFilter, $statusFilter);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permintaan Penawaran | ASU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #102b46; min-height: 100vh; padding: 25px 18px; }
        .sidebar h3 { color: white; font-weight: 800; }
        .sidebar h3 span { color: #d9ae58; }
        .menu-link { display: block; color: #d3dce5; text-decoration: none; padding: 13px 15px; border-radius: 7px; margin-top: 8px; }
        .menu-link:hover, .menu-link.active { background: #244e70; color: white; }
        .main-content { padding: 35px; }
        .content-card { background: white; border-radius: 10px; padding: 25px; border: 1px solid #e5eaf0; }
        @media(max-width:767px) {
            .sidebar { min-height: auto; }
            .main-content { padding: 18px; }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar">
            <h3>ASU<span>.</span></h3>
            <small class="text-light">ADMIN PANEL</small>
            <hr class="text-light">
            <a href="../dashboard.php" class="menu-link">Dashboard</a>
            <a href="../produk/" class="menu-link">Produk & Jasa</a>
            <a href="../kategori/" class="menu-link">Kategori</a>
            <a href="index.php" class="menu-link active">Permintaan Penawaran</a>
            <a href="../portofolio/" class="menu-link">Portofolio</a>
            <hr class="text-light">
            <a href="../../index.php" class="menu-link">Lihat Website</a>
            <a href="../logout.php" class="menu-link">Logout</a>
        </aside>

        <main class="col-md-9 col-lg-10 main-content">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h3 class="fw-bold">Permintaan Penawaran</h3>
                    <p class="text-muted">Pantau dan tindak lanjuti permintaan penawaran dari calon pelanggan.</p>
                </div>

                <div class="btn-group">
                    <a href="index.php" class="btn btn-sm <?= $statusFilter === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua</a>
                    <a href="index.php?status=baru" class="btn btn-sm <?= $statusFilter === 'baru' ? 'btn-dark' : 'btn-outline-secondary' ?>">Baru</a>
                    <a href="index.php?status=diproses" class="btn btn-sm <?= $statusFilter === 'diproses' ? 'btn-dark' : 'btn-outline-secondary' ?>">Diproses</a>
                    <a href="index.php?status=selesai" class="btn btn-sm <?= $statusFilter === 'selesai' ? 'btn-dark' : 'btn-outline-secondary' ?>">Selesai</a>
                </div>
            </div>

            <?php
            $pesanMap = [
                'hapus' => ['success', 'Permintaan penawaran berhasil dihapus.'],
                'gagal_hapus' => ['danger', 'Gagal menghapus permintaan penawaran.'],
                'tidak_ditemukan' => ['warning', 'Data penawaran tidak ditemukan.'],
            ];
            $kodePesan = $_GET['pesan'] ?? '';
            if (isset($pesanMap[$kodePesan])):
            ?>
                <div class="alert alert-<?= $pesanMap[$kodePesan][0] ?> alert-dismissible fade show">
                    <?= htmlspecialchars($pesanMap[$kodePesan][1]) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="content-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Perusahaan</th>
                                <th>Telepon</th>
                                <th>Item</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $badgeClass = match ($row['status']) {
                                    'baru' => 'bg-warning text-dark',
                                    'diproses' => 'bg-primary',
                                    'selesai' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><code><?= htmlspecialchars($row['kode_penawaran']) ?></code></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                    <td><?= htmlspecialchars($row['perusahaan'] ?: '-') ?></td>
                                    <td><?= htmlspecialchars($row['telepon']) ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= (int)$row['total_item'] ?> produk
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= ucfirst(htmlspecialchars($row['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                                    <td>
                                        <a href="detail.php?id=<?= (int)$row['id_penawaran'] ?>" class="btn btn-sm btn-primary">
                                            Detail
                                        </a>
                                        <form action="hapus.php" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data penawaran ini?')">
                                            <input type="hidden" name="id" value="<?= (int)$row['id_penawaran'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    Belum ada permintaan penawaran masuk.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
