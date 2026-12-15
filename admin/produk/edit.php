
<?php
require_once "../cek_login.php";
require_once "../../config/koneksi.php";

// Ambil ID produk dari URL
$idProduk = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($idProduk <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data produk
$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id_produk = ?");
mysqli_stmt_bind_param($stmt, "i", $idProduk);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$produk = mysqli_fetch_assoc($result);

if (!$produk) {
    header("Location: index.php");
    exit;
}

$pesan = "";

// Proses ketika tombol simpan ditekan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $namaProduk = trim($_POST['nama_produk'] ?? '');
    $idKategori = (int) ($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $spesifikasi = trim($_POST['spesifikasi'] ?? '');
    $hargaInput = trim($_POST['harga'] ?? '');
    $satuan = trim($_POST['satuan'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    // Foto lama tetap digunakan jika tidak ada foto baru
    $gambar = $produk['gambar'];
    $gambarBaru = false;

    if ($namaProduk === '' || $idKategori <= 0) {
        $pesan = "Nama produk dan kategori wajib diisi.";
    } elseif (!in_array($status, ['aktif', 'nonaktif'], true)) {
        $pesan = "Status tidak valid.";
    } elseif ($hargaInput !== '' && (!is_numeric($hargaInput) || (float) $hargaInput < 0)) {
        $pesan = "Harga harus berupa angka positif.";
    } else {
        $cekKategori = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE id_kategori = ?");
        mysqli_stmt_bind_param($cekKategori, "i", $idKategori);
        mysqli_stmt_execute($cekKategori);
        if (mysqli_num_rows(mysqli_stmt_get_result($cekKategori)) === 0) {
            $pesan = "Kategori tidak ditemukan.";
        }
    }

    // Jika admin mengunggah foto baru
    if ($pesan === "" && isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
            $pesan = "Terjadi kesalahan saat mengunggah foto.";
        } elseif ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
            $pesan = "Ukuran foto maksimal 3 MB.";
        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['gambar']['tmp_name']);

            $format = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($format[$mime])) {
                $pesan = "Format foto harus JPG, PNG, atau WEBP.";
            } else {

                $folder = "../../uploads/produk/";

                if (!is_dir($folder)) {
                    mkdir($folder, 0755, true);
                }

                $namaFile = bin2hex(random_bytes(16)) . "." . $format[$mime];

                if (move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    $folder . $namaFile
                )) {
                    $gambar = $namaFile;
                    $gambarBaru = true;
                } else {
                    $pesan = "Foto gagal disimpan.";
                }
            }
        }
    }

    // Simpan perubahan jika tidak ada kesalahan
    if ($pesan === "") {

        $slug = strtolower(trim($namaProduk));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-') . '-' . $idProduk;
        $harga = $hargaInput === '' ? null : $hargaInput;

        $sql = "UPDATE produk SET
                id_kategori = ?,
                nama_produk = ?,
                slug = ?,
                deskripsi = ?,
                spesifikasi = ?,
                gambar = ?,
                harga = ?,
                satuan = ?,
                status = ?
                WHERE id_produk = ?";

        $update = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $update,
            "issssssssi",
            $idKategori,
            $namaProduk,
            $slug,
            $deskripsi,
            $spesifikasi,
            $gambar,
            $harga,
            $satuan,
            $status,
            $idProduk
        );

        if (mysqli_stmt_execute($update)) {

            // Hapus foto lama jika foto baru berhasil diunggah
            if ($gambarBaru && !empty($produk['gambar'])) {
                $fotoLama = "../../uploads/produk/" . $produk['gambar'];

                if (is_file($fotoLama)) {
                    unlink($fotoLama);
                }
            }

            header("Location: index.php?pesan=edit");
            exit;

        } else {
            $pesan = "Gagal memperbarui produk: " . mysqli_error($conn);

            // Hapus foto baru jika proses update gagal
            if ($gambarBaru && is_file("../../uploads/produk/" . $gambar)) {
                unlink("../../uploads/produk/" . $gambar);
            }
        }
    }
}

// Ambil daftar kategori
$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

// Nilai formulir
$namaProduk = $_POST['nama_produk'] ?? $produk['nama_produk'];
$idKategori = $_POST['id_kategori'] ?? $produk['id_kategori'];
$deskripsi = $_POST['deskripsi'] ?? $produk['deskripsi'];
$spesifikasi = $_POST['spesifikasi'] ?? $produk['spesifikasi'];
$harga = $_POST['harga'] ?? $produk['harga'];
$satuan = $_POST['satuan'] ?? $produk['satuan'];
$status = $_POST['status'] ?? $produk['status'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - ASU Admin</title>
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

        <main class="col-md-9 col-lg-10 admin-main">
            <div class="mb-4">
                <a href="index.php" class="text-decoration-none small">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Produk &amp; Jasa
                </a>
                <h3 class="fw-bold mt-2 mb-1">Edit Produk &amp; Jasa</h3>
                <p class="text-muted small mb-0">Perbarui informasi produk perusahaan.</p>
            </div>

            <div class="form-card" style="max-width:920px;">

            <?php if ($pesan !== ""): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control"
                        value="<?= htmlspecialchars($namaProduk) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                            <option value="<?= $kat['id_kategori'] ?>"
                                <?= $idKategori == $kat['id_kategori'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4"><?= htmlspecialchars($deskripsi ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Spesifikasi</label>
                    <textarea name="spesifikasi" class="form-control" rows="4"><?= htmlspecialchars($spesifikasi ?? '') ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="text" name="harga" class="form-control"
                        value="<?= htmlspecialchars($harga ?? '') ?>"
                        placeholder="Contoh: 150000">
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control"
                        value="<?= htmlspecialchars($satuan ?? '') ?>"
                        placeholder="Contoh: Paket, Unit, Pcs">
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Produk Saat Ini</label><br>

                    <?php if (!empty($produk['gambar'])): ?>
                        <img src="../../uploads/produk/<?= htmlspecialchars($produk['gambar']) ?>"
                            width="150" class="rounded mb-2">
                    <?php else: ?>
                        <p class="text-muted">Belum ada foto.</p>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto Produk</label>
                    <input type="file" name="gambar" class="form-control"
                        accept=".jpg,.jpeg,.png,.webp">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti foto. Maksimal 3 MB.
                    </small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="aktif" <?= $status == 'aktif' ? 'selected' : '' ?>>
                            Aktif
                        </option>
                        <option value="nonaktif" <?= $status == 'nonaktif' ? 'selected' : '' ?>>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-admin-gold px-4">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-light border">
                    Kembali
                </a>

            </form>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
