<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggalInput = trim($_POST['tanggal_kegiatan'] ?? '');
    $tanggal = $tanggalInput === '' ? null : $tanggalInput;

    if ($judul === '') {
        $pesan = 'Judul kegiatan wajib diisi.';
    } else {
        $namaGambar = null;
        $uploadBerhasil = true;

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                $pesan = 'Terjadi kesalahan saat upload foto.';
                $uploadBerhasil = false;
            } elseif ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
                $pesan = 'Ukuran foto maksimal 3 MB.';
                $uploadBerhasil = false;
            } else {
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['gambar']['tmp_name']);
                $formatGambar = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($formatGambar[$mime])) {
                    $pesan = 'Format foto harus JPG, PNG, atau WEBP.';
                    $uploadBerhasil = false;
                } else {
                    $folderUpload = '../../uploads/portofolio/';
                    if (!is_dir($folderUpload)) {
                        mkdir($folderUpload, 0755, true);
                    }
                    $namaGambar = bin2hex(random_bytes(16)) . '.' . $formatGambar[$mime];
                    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $folderUpload . $namaGambar)) {
                        $pesan = 'Gagal menyimpan foto.';
                        $uploadBerhasil = false;
                    }
                }
            }
        }

        if ($uploadBerhasil) {
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO portofolio (judul, kategori, deskripsi, gambar, tanggal_kegiatan)
                 VALUES (?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param($stmt, "sssss", $judul, $kategori, $deskripsi, $namaGambar, $tanggal);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: index.php?pesan=tambah");
                exit;
            } else {
                if ($namaGambar !== null && is_file('../../uploads/portofolio/' . $namaGambar)) {
                    unlink('../../uploads/portofolio/' . $namaGambar);
                }
                $pesan = 'Gagal menyimpan portofolio ke database.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Portofolio | ASU</title>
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
            <div class="mb-4">
                <a href="index.php" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Portofolio</a>
                <h3 class="fw-bold mt-2 mb-1">Tambah Portofolio</h3>
                <p class="text-muted small mb-0">Tambahkan dokumentasi kegiatan atau proyek yang telah diselesaikan.</p>
            </div>

            <div class="form-card" style="max-width:860px;">
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Kegiatan / Proyek *</label>
                    <input type="text" name="judul" class="form-control" maxlength="150"
                           value="<?= htmlspecialchars($_POST['judul'] ?? '') ?>"
                           placeholder="Contoh: Gathering Tahunan PT Maju Bersama" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" class="form-control"
                           value="<?= htmlspecialchars($_POST['tanggal_kegiatan'] ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori Kegiatan</label>
                    <input type="text" name="kategori" class="form-control" maxlength="100"
                           value="<?= htmlspecialchars($_POST['kategori'] ?? '') ?>"
                           placeholder="Contoh: Event Organizer / Pengadaan Barang">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Foto Dokumentasi</label>
                    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Format JPG, PNG, WEBP. Maksimal 3 MB.</small>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" class="form-control" rows="4"
                              placeholder="Jelaskan lingkup pekerjaan, klien, dan hasil kegiatan..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex gap-2 justify-content-end">
                <a href="index.php" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-admin-gold px-4">Simpan Portofolio</button>
            </div>
        </form>
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
