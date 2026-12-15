<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$idKategori = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idKategori <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM kategori WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $idKategori);
mysqli_stmt_execute($stmt);
$kategori = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$kategori) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');

    if ($nama === '') {
        $pesan = 'Nama kategori wajib diisi.';
    } else {
        $slugDasar = strtolower($nama);
        $slugDasar = preg_replace('/[^a-z0-9]+/', '-', $slugDasar);
        $slugDasar = trim($slugDasar, '-');
        if ($slugDasar === '') {
            $slugDasar = 'kategori-' . $idKategori;
        }

        $slug = $slugDasar;
        $counter = 1;
        while (true) {
            $cek = mysqli_prepare(
                $conn,
                "SELECT id_kategori FROM kategori WHERE slug = ? AND id_kategori != ?"
            );
            mysqli_stmt_bind_param($cek, "si", $slug, $idKategori);
            mysqli_stmt_execute($cek);
            if (mysqli_num_rows(mysqli_stmt_get_result($cek)) === 0) {
                break;
            }
            $slug = $slugDasar . '-' . (++$counter);
        }

        $update = mysqli_prepare(
            $conn,
            "UPDATE kategori SET nama_kategori = ?, slug = ?, deskripsi = ? WHERE id_kategori = ?"
        );
        mysqli_stmt_bind_param($update, "sssi", $nama, $slug, $deskripsi, $idKategori);

        if (mysqli_stmt_execute($update)) {
            header("Location: index.php?pesan=edit");
            exit;
        } else {
            $pesan = 'Gagal memperbarui kategori.';
        }
    }
}

$namaVal = $_POST['nama_kategori'] ?? $kategori['nama_kategori'];
$deskripsiVal = $_POST['deskripsi'] ?? $kategori['deskripsi'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kategori | ASU</title>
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
            <div class="mb-4">
                <a href="index.php" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Kategori</a>
                <h3 class="fw-bold mt-2 mb-1">Edit Kategori</h3>
                <p class="text-muted small mb-0">Perbarui informasi kategori produk atau layanan.</p>
            </div>

            <div class="form-card" style="max-width:720px;">
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Kategori *</label>
                <input type="text" name="nama_kategori" class="form-control" maxlength="100"
                       value="<?= htmlspecialchars($namaVal) ?>" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($deskripsiVal ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="index.php" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-admin-gold px-4">Simpan Perubahan</button>
            </div>
        </form>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
