<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$idPortofolio = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idPortofolio <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM portofolio WHERE id_portofolio = ?");
mysqli_stmt_bind_param($stmt, "i", $idPortofolio);
mysqli_stmt_execute($stmt);
$portofolio = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$portofolio) {
    header("Location: index.php?pesan=tidak_ditemukan");
    exit;
}

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $tanggalInput = trim($_POST['tanggal_kegiatan'] ?? '');
    $tanggal = $tanggalInput === '' ? null : $tanggalInput;

    $gambar = $portofolio['gambar'];
    $gambarBaru = false;

    if ($judul === '') {
        $pesan = 'Judul kegiatan wajib diisi.';
    }

    if ($pesan === '' && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $pesan = 'Terjadi kesalahan saat mengunggah foto.';
        } elseif ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
            $pesan = 'Ukuran foto maksimal 3 MB.';
        } else {
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['gambar']['tmp_name']);
            $format = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];
            if (!isset($format[$mime])) {
                $pesan = 'Format foto harus JPG, PNG, atau WEBP.';
            } else {
                $folder = '../../uploads/portofolio/';
                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }
                $namaFile = bin2hex(random_bytes(16)) . '.' . $format[$mime];
                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $folder . $namaFile)) {
                    $gambar = $namaFile;
                    $gambarBaru = true;
                } else {
                    $pesan = 'Foto gagal disimpan.';
                }
            }
        }
    }

    if ($pesan === '') {
        $update = mysqli_prepare(
            $conn,
            "UPDATE portofolio SET judul = ?, kategori = ?, deskripsi = ?, gambar = ?, tanggal_kegiatan = ?
             WHERE id_portofolio = ?"
        );
        mysqli_stmt_bind_param($update, "sssssi", $judul, $kategori, $deskripsi, $gambar, $tanggal, $idPortofolio);

        if (mysqli_stmt_execute($update)) {
            if ($gambarBaru && !empty($portofolio['gambar'])) {
                $fotoLama = '../../uploads/portofolio/' . $portofolio['gambar'];
                if (is_file($fotoLama)) {
                    unlink($fotoLama);
                }
            }
            header("Location: index.php?pesan=edit");
            exit;
        } else {
            if ($gambarBaru && is_file('../../uploads/portofolio/' . $gambar)) {
                unlink('../../uploads/portofolio/' . $gambar);
            }
            $pesan = 'Gagal memperbarui portofolio.';
        }
    }
}

$judulVal = $_POST['judul'] ?? $portofolio['judul'];
$kategoriVal = $_POST['kategori'] ?? $portofolio['kategori'];
$deskripsiVal = $_POST['deskripsi'] ?? $portofolio['deskripsi'];
$tanggalVal = $_POST['tanggal_kegiatan'] ?? $portofolio['tanggal_kegiatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Portofolio | ASU</title>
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
<div class="container py-5" style="max-width:820px;">
    <div class="mb-4">
        <a href="index.php" class="text-decoration-none">← Kembali ke Portofolio</a>
        <h3 class="fw-bold mt-3">Edit Portofolio</h3>
        <p class="text-muted">Perbarui informasi kegiatan atau proyek perusahaan.</p>
    </div>

    <div class="form-card">
        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Kegiatan / Proyek *</label>
                    <input type="text" name="judul" class="form-control" maxlength="150"
                           value="<?= htmlspecialchars($judulVal) ?>" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date" name="tanggal_kegiatan" class="form-control"
                           value="<?= htmlspecialchars($tanggalVal ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori Kegiatan</label>
                    <input type="text" name="kategori" class="form-control" maxlength="100"
                           value="<?= htmlspecialchars($kategoriVal ?? '') ?>">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Ganti Foto Dokumentasi</label>
                    <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Maksimal 3 MB.</small>
                </div>

                <?php if (!empty($portofolio['gambar'])): ?>
                    <div class="col-12">
                        <label class="form-label">Foto Saat Ini</label><br>
                        <img src="../../uploads/portofolio/<?= htmlspecialchars($portofolio['gambar']) ?>"
                             width="180" class="rounded border" alt="Foto portofolio">
                    </div>
                <?php endif; ?>

                <div class="col-12">
                    <label class="form-label">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($deskripsiVal ?? '') ?></textarea>
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex gap-2 justify-content-end">
                <a href="index.php" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-save px-4">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
