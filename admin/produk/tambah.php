
<?php
require_once '../cek_login.php';
require_once '../../config/koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama_produk'] ?? '');
    $idKategori = (int)($_POST['id_kategori'] ?? 0);
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $spesifikasi = trim($_POST['spesifikasi'] ?? '');
    $hargaInput = trim($_POST['harga'] ?? '');
    $satuan = trim($_POST['satuan'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    if ($nama === '' || $idKategori <= 0) {
        $pesan = "Nama produk dan kategori wajib diisi.";
    } elseif (!in_array($status, ['aktif', 'nonaktif'], true)) {
        $pesan = "Status tidak valid.";
    } elseif ($hargaInput !== '' &&
              (!is_numeric($hargaInput) || (float)$hargaInput < 0)) {
        $pesan = "Harga harus berupa angka positif.";
    } else {

        // Memastikan kategori tersedia
        $cekKategori = mysqli_prepare(
            $conn,
            "SELECT id_kategori FROM kategori WHERE id_kategori = ?"
        );

        mysqli_stmt_bind_param($cekKategori, "i", $idKategori);
        mysqli_stmt_execute($cekKategori);

        $kategoriAda = mysqli_stmt_get_result($cekKategori);

        if (mysqli_num_rows($kategoriAda) === 0) {
            $pesan = "Kategori tidak ditemukan.";
        } else {

            // Upload foto produk
            $namaGambar = null;
            $uploadBerhasil = true;

            if (isset($_FILES['gambar']) &&
                $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

                if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
                    $pesan = "Terjadi kesalahan saat upload gambar.";
                    $uploadBerhasil = false;
                } elseif ($_FILES['gambar']['size'] > 3 * 1024 * 1024) {
                    $pesan = "Ukuran gambar maksimal 3 MB.";
                    $uploadBerhasil = false;
                } else {

                    $mime = (new finfo(FILEINFO_MIME_TYPE))
                        ->file($_FILES['gambar']['tmp_name']);

                    $formatGambar = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (!isset($formatGambar[$mime])) {
                        $pesan = "Format gambar harus JPG, PNG, atau WEBP.";
                        $uploadBerhasil = false;
                    } else {

                        $folderUpload = '../../uploads/produk/';

                        if (!is_dir($folderUpload)) {
                            mkdir($folderUpload, 0755, true);
                        }

                        $namaGambar = bin2hex(random_bytes(16))
                            . '.' . $formatGambar[$mime];

                        if (!move_uploaded_file(
                            $_FILES['gambar']['tmp_name'],
                            $folderUpload . $namaGambar
                        )) {
                            $pesan = "Gagal menyimpan gambar.";
                            $uploadBerhasil = false;
                        }
                    }
                }
            }

            if ($uploadBerhasil) {

                $slugDasar = strtolower($nama);
                $slugDasar = preg_replace('/[^a-z0-9]+/', '-', $slugDasar);
                $slugDasar = trim($slugDasar, '-');

                $slug = $slugDasar . '-' . bin2hex(random_bytes(4));

                $harga = $hargaInput === ''
                    ? null
                    : $hargaInput;

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO produk
                    (id_kategori, nama_produk, slug, deskripsi,
                     spesifikasi, gambar, harga, satuan, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "issssssss",
                    $idKategori,
                    $nama,
                    $slug,
                    $deskripsi,
                    $spesifikasi,
                    $namaGambar,
                    $harga,
                    $satuan,
                    $status
                );

                if (mysqli_stmt_execute($stmt)) {
                    header("Location: index.php?pesan=tambah");
                    exit;
                } else {

                    if ($namaGambar !== null &&
                        file_exists('../../uploads/produk/' . $namaGambar)) {
                        unlink('../../uploads/produk/' . $namaGambar);
                    }

                    $pesan = "Gagal menyimpan produk ke database.";
                }
            }
        }
    }
}

$kategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk | ASU</title>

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
                <h3 class="fw-bold mt-2 mb-1">Tambah Produk &amp; Jasa</h3>
                <p class="text-muted small mb-0">
                    Masukkan informasi produk atau layanan perusahaan.
                </p>
            </div>

            <div class="form-card" style="max-width:920px;">

        <?php if ($pesan !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($pesan) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nama Produk / Jasa *</label>

                    <input type="text"
                           name="nama_produk"
                           class="form-control"
                           maxlength="150"
                           value="<?= htmlspecialchars($_POST['nama_produk'] ?? '') ?>"
                           placeholder="Contoh: Paket Event Organizer"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kategori *</label>

                    <select name="id_kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>

                        <?php while ($kat = mysqli_fetch_assoc($kategori)): ?>
                            <option
                                value="<?= (int)$kat['id_kategori'] ?>"
                                <?= (($_POST['id_kategori'] ?? '') == $kat['id_kategori']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi Produk / Jasa</label>

                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              placeholder="Jelaskan produk atau layanan perusahaan..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">Spesifikasi</label>

                    <textarea name="spesifikasi"
                              class="form-control"
                              rows="3"
                              placeholder="Masukkan spesifikasi atau detail layanan..."><?= htmlspecialchars($_POST['spesifikasi'] ?? '') ?></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Foto Produk</label>

                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp">

                    <small class="text-muted">
                        Format JPG, PNG, WEBP. Maksimal 3 MB.
                    </small>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Harga</label>

                    <input type="number"
                           name="harga"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="<?= htmlspecialchars($_POST['harga'] ?? '') ?>"
                           placeholder="Kosongkan jika harga penawaran">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Satuan</label>

                    <input type="text"
                           name="satuan"
                           class="form-control"
                           maxlength="50"
                           value="<?= htmlspecialchars($_POST['satuan'] ?? '') ?>"
                           placeholder="Contoh: Paket, Unit">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2 justify-content-end">

                <a href="index.php" class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-admin-gold px-4">
                    Simpan Produk
                </button>

            </div>

        </form>

    </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
