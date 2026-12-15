<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$sql = "SELECT * FROM portofolio ORDER BY tanggal_kegiatan DESC, created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Portofolio | ASU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body class="admin-body">

<div class="container-fluid">
    <div class="row">
        <?php
        $adminDepth = 2;
        $activeMenu = 'portofolio';
        require_once '../includes/sidebar.php';
        ?>

        <main class="col-md-9 col-lg-10 admin-main">
            <div class="admin-topbar">
                <div>
                    <h3 class="fw-bold mb-1">Portofolio Kegiatan</h3>
                    <p class="text-muted small mb-0">Kelola dokumentasi proyek, pengadaan, dan event yang telah dilaksanakan.</p>
                </div>
                <a href="tambah.php" class="btn btn-admin-gold">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Portofolio
                </a>
            </div>

            <?php
            $pesanMap = [
                'tambah' => ['success', 'Portofolio berhasil ditambahkan.'],
                'edit' => ['success', 'Portofolio berhasil diperbarui.'],
                'hapus' => ['success', 'Portofolio berhasil dihapus.'],
                'gagal_hapus' => ['danger', 'Gagal menghapus portofolio.'],
                'tidak_ditemukan' => ['warning', 'Portofolio tidak ditemukan.'],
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
                                <th>Foto</th>
                                <th>Judul Kegiatan</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?php if (!empty($row['gambar'])): ?>
                                            <img src="../../uploads/portofolio/<?= htmlspecialchars($row['gambar']) ?>"
                                                 class="portfolio-thumb" alt="Foto portofolio">
                                        <?php else: ?>
                                            <div class="portfolio-thumb bg-light d-flex align-items-center justify-content-center">
                                                <small>ASU.</small>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['judul']) ?></td>
                                    <td><?= htmlspecialchars($row['kategori'] ?: '-') ?></td>
                                    <td>
                                        <?= !empty($row['tanggal_kegiatan'])
                                            ? date('d M Y', strtotime($row['tanggal_kegiatan']))
                                            : '-' ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= (int)$row['id_portofolio'] ?>" class="btn btn-sm btn-primary">
                                            Edit
                                        </a>
                                        <form action="hapus.php" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus portofolio ini?')">
                                            <input type="hidden" name="id" value="<?= (int)$row['id_portofolio'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    Belum ada portofolio. Silakan tambahkan dokumentasi kegiatan pertama.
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
