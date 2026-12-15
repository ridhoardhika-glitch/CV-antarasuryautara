<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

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
            $slugDasar = 'kategori-' . bin2hex(random_bytes(3));
        }

        // Pastikan slug unik
        $slug = $slugDasar;
        $counter = 1;
        while (true) {
            $cek = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE slug = ?");
            mysqli_stmt_bind_param($cek, "s", $slug);
            mysqli_stmt_execute($cek);
            if (mysqli_num_rows(mysqli_stmt_get_result($cek)) === 0) {
                break;
            }
            $slug = $slugDasar . '-' . (++$counter);
        }

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO kategori (nama_kategori, slug, deskripsi) VALUES (?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "sss", $nama, $slug, $deskripsi);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php?pesan=tambah");
            exit;
        } else {
            $pesan = 'Gagal menyimpan kategori.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Kategori | ASU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6f9; font-family: 'Segoe UI', sans-serif; }
        .form-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #e5eaf0; }
        .form-label { font-weight: 600; }
        .btn-save { background: #d9ae58; color: #102b46; font-weight: 700; }
        .btn-save:hover { background: #edc878; color: #102b46; }
    </style>
</head>
<body>
<div class="container py-5" style="max-width:720px;">
    <div class="mb-4">
        <a href="index.php" class="text-decoration-none">← Kembali ke Kategori</a>
        <h3 class="fw-bold mt-3">Tambah Kategori</h3>
        <p class="text-muted">Buat kategori baru untuk produk atau layanan.</p>
    </div>

    <div class="form-card">
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Kategori *</label>
                <input type="text" name="nama_kategori" class="form-control" maxlength="100"
                       value="<?= htmlspecialchars($_POST['nama_kategori'] ?? '') ?>"
                       placeholder="Contoh: Konsultasi Bisnis" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"
                          placeholder="Deskripsi singkat kategori..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="index.php" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-save px-4">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
