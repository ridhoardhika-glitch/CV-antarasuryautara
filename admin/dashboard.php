<?php
require_once 'cek_login.php';
require_once '../config/koneksi.php';

$totalProduk = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk")
)['total'];

$totalKategori = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori")
)['total'];

$totalPenawaran = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM penawaran")
)['total'];

$penawaranBaru = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM penawaran WHERE status = 'baru'")
)['total'];

$totalPortofolio = (int)mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM portofolio")
)['total'];

$penawaranTerbaru = mysqli_query(
    $conn,
    "SELECT pn.*, COUNT(dp.id_detail) AS total_item
     FROM penawaran pn
     LEFT JOIN detail_penawaran dp ON pn.id_penawaran = dp.id_penawaran
     GROUP BY pn.id_penawaran
     ORDER BY pn.created_at DESC
     LIMIT 6"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | ASU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">

<div class="container-fluid">
    <div class="row">
        <?php
        $adminDepth = 1;
        $activeMenu = 'dashboard';
        require_once 'includes/sidebar.php';
        ?>

        <main class="col-md-9 col-lg-10 admin-main">
            <div class="admin-topbar">
                <div>
                    <h3 class="fw-bold mb-1">Dashboard</h3>
                    <p class="text-muted small mb-0">
                        Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['nama_admin']) ?></strong>
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="produk/tambah.php" class="btn btn-admin-gold">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </a>
                    <a href="portofolio/tambah.php" class="btn btn-admin-navy">
                        <i class="bi bi-images me-1"></i>Tambah Portofolio
                    </a>
                </div>
            </div>

            <div class="admin-welcome-banner">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <span class="text-uppercase fw-bold small" style="color:#d9ae58;letter-spacing:1.6px;">
                            Pusat Pengelolaan E-Catalog
                        </span>
                        <h4 class="fw-bold mt-1 mb-1">CV Antara Surya Utara</h4>
                        <p class="mb-0 text-white-50 small">
                            Kelola produk, kategori, portofolio proyek, dan tindak lanjuti pesanan pelanggan dari satu panel.
                        </p>
                    </div>
                    <?php if ($penawaranBaru > 0): ?>
                        <a href="penawaran/index.php?status=baru" class="btn btn-admin-gold">
                            <?= $penawaranBaru ?> Pesanan Baru Menunggu <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <a href="produk/index.php" class="text-decoration-none">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small fw-semibold">Total Produk &amp; Jasa</span>
                                <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                            </div>
                            <h2><?= $totalProduk ?></h2>
                            <small class="text-muted">Kelola katalog aktif</small>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <a href="kategori/index.php" class="text-decoration-none">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small fw-semibold">Total Kategori</span>
                                <div class="stat-icon"><i class="bi bi-tags"></i></div>
                            </div>
                            <h2><?= $totalKategori ?></h2>
                            <small class="text-muted">Pengelompokan layanan</small>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <a href="penawaran/index.php" class="text-decoration-none">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small fw-semibold">Pesanan &amp; Penawaran</span>
                                <div class="stat-icon"><i class="bi bi-inbox"></i></div>
                            </div>
                            <h2><?= $totalPenawaran ?></h2>
                            <small class="text-muted"><?= $penawaranBaru ?> berstatus baru</small>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <a href="portofolio/index.php" class="text-decoration-none">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small fw-semibold">Total Portofolio</span>
                                <div class="stat-icon"><i class="bi bi-images"></i></div>
                            </div>
                            <h2><?= $totalPortofolio ?></h2>
                            <small class="text-muted">Dokumentasi kegiatan</small>
                        </div>
                    </a>
                </div>
            </div>

            <!-- PESANAN / PENAWARAN TERBARU -->
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0">Pesanan &amp; Penawaran Terbaru</h5>
                        <small class="text-muted">Permintaan terbaru yang masuk dari website customer</small>
                    </div>
                    <a href="penawaran/index.php" class="btn btn-sm btn-outline-secondary">
                        Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pelanggan</th>
                                <th>Perusahaan</th>
                                <th>Item</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($penawaranTerbaru) > 0): ?>
                            <?php while ($pn = mysqli_fetch_assoc($penawaranTerbaru)): ?>
                                <?php
                                $badgeClass = match ($pn['status']) {
                                    'baru' => 'bg-warning text-dark',
                                    'diproses' => 'bg-primary',
                                    'selesai' => 'bg-success',
                                    default => 'bg-secondary',
                                };
                                ?>
                                <tr>
                                    <td><code><?= htmlspecialchars($pn['kode_penawaran']) ?></code></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($pn['nama_pelanggan']) ?></td>
                                    <td><?= htmlspecialchars($pn['perusahaan'] ?: '-') ?></td>
                                    <td><span class="badge bg-light text-dark border"><?= (int)$pn['total_item'] ?> item</span></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= ucfirst(htmlspecialchars($pn['status'])) ?></span></td>
                                    <td class="small text-muted"><?= date('d M Y H:i', strtotime($pn['created_at'])) ?></td>
                                    <td>
                                        <a href="penawaran/detail.php?id=<?= (int)$pn['id_penawaran'] ?>" class="btn btn-sm btn-admin-navy py-1 px-2">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada permintaan pesanan atau penawaran masuk.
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
