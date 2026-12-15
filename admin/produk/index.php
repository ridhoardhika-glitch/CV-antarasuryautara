
<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$sql = "SELECT p.*, k.nama_kategori
        FROM produk p
        INNER JOIN kategori k ON p.id_kategori = k.id_kategori
        ORDER BY p.created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Produk | ASU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>

<body class="admin-body">

<div class="container-fluid">
    <div class="row">
        <?php
        $adminDepth = 2;
        $activeMenu = 'produk';
        require_once '../includes/sidebar.php';
        ?>

        <!-- KONTEN -->
        <main class="col-md-9 col-lg-10 admin-main">

            <div class="admin-topbar">
                <div>
                    <h3 class="fw-bold mb-1">Produk &amp; Jasa</h3>
                    <p class="text-muted small mb-0">
                        Kelola katalog produk dan layanan perusahaan.
                    </p>
                </div>

                <a href="tambah.php" class="btn btn-admin-gold">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                </a>
            </div>

            <?php
            $pesanMap = [
                'tambah' => ['success', 'Produk berhasil ditambahkan.'],
                'edit' => ['success', 'Perubahan produk berhasil disimpan.'],
                'hapus' => ['success', 'Produk berhasil dihapus.'],
                'gagal_relasi' => ['warning', 'Produk tidak dapat dihapus karena sudah tercantum dalam permintaan penawaran. Nonaktifkan status produk jika tidak ingin menampilkannya.'],
                'gagal_hapus' => ['danger', 'Gagal menghapus produk.'],
                'tidak_ditemukan' => ['warning', 'Produk tidak ditemukan.'],
                'tidak_valid' => ['danger', 'Permintaan tidak valid.'],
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
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (mysqli_num_rows($result) > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td>
                                        <?php if (!empty($row['gambar'])): ?>
                                            <img
                                                src="../../uploads/produk/<?= htmlspecialchars($row['gambar']) ?>"
                                                class="product-thumb"
                                                alt="Foto produk">
                                        <?php else: ?>
                                            <div class="product-thumb bg-light d-flex align-items-center justify-content-center">
                                                <small>ASU.</small>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <td class="fw-semibold">
                                        <?= htmlspecialchars($row['nama_produk']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($row['nama_kategori']) ?>
                                    </td>

                                    <td>
                                        <?php if ($row['harga'] !== null): ?>
                                            Rp <?= number_format((float)$row['harga'], 0, ',', '.') ?>
                                        <?php else: ?>
                                            <span class="text-muted">Hubungi Kami</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php if ($row['status'] === 'aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="edit.php?id=<?= (int)$row['id_produk'] ?>"
                                           class="btn btn-sm btn-primary">
                                            Edit
                                        </a>

                                        <form action="hapus.php" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            <input type="hidden" name="id"
                                                   value="<?= (int)$row['id_produk'] ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    Belum ada produk atau jasa.
                                    <br>
                                    Silakan tambahkan produk pertama.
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
