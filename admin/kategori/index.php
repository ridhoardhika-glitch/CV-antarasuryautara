<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$sql = "SELECT k.*, COUNT(p.id_produk) AS total_produk
        FROM kategori k
        LEFT JOIN produk p ON k.id_kategori = p.id_kategori
        GROUP BY k.id_kategori
        ORDER BY k.nama_kategori ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Kategori | ASU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body class="admin-body">

<div class="container-fluid">
    <div class="row">
        <?php
        $adminDepth = 2;
        $activeMenu = 'kategori';
        require_once '../includes/sidebar.php';
        ?>

        <main class="col-md-9 col-lg-10 admin-main">
            <div class="admin-topbar">
                <div>
                    <h3 class="fw-bold mb-1">Kategori Produk &amp; Jasa</h3>
                    <p class="text-muted small mb-0">Kelola pengelompokan layanan dan produk perusahaan.</p>
                </div>
                <a href="tambah.php" class="btn btn-admin-gold">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
                </a>
            </div>

            <?php
            $pesanMap = [
                'tambah' => ['success', 'Kategori berhasil ditambahkan.'],
                'edit' => ['success', 'Kategori berhasil diperbarui.'],
                'hapus' => ['success', 'Kategori berhasil dihapus.'],
                'gagal_relasi' => ['warning', 'Kategori tidak dapat dihapus karena masih digunakan oleh produk.'],
                'gagal_hapus' => ['danger', 'Gagal menghapus kategori.'],
                'tidak_ditemukan' => ['warning', 'Kategori tidak ditemukan.'],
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
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Deskripsi</th>
                                <th>Jumlah Produk</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                    <td><code><?= htmlspecialchars($row['slug']) ?></code></td>
                                    <td><?= htmlspecialchars($row['deskripsi'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= (int)$row['total_produk'] ?> item
                                        </span>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= (int)$row['id_kategori'] ?>" class="btn btn-sm btn-primary">
                                            Edit
                                        </a>
                                        <form action="hapus.php" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <input type="hidden" name="id" value="<?= (int)$row['id_kategori'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">Belum ada kategori.</td>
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
