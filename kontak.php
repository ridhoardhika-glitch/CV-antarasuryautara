<?php
require_once 'config/koneksi.php';

$daftarProduk = mysqli_query(
    $conn,
    "SELECT p.id_produk, p.nama_produk, p.satuan, k.nama_kategori
     FROM produk p
     INNER JOIN kategori k ON p.id_kategori = k.id_kategori
     WHERE p.status = 'aktif'
     ORDER BY p.nama_produk ASC"
);

$pesanSukses = '';
$pesanError = '';
$kodePenawaranBaru = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaPelanggan = trim($_POST['nama_pelanggan'] ?? '');
    $perusahaan = trim($_POST['perusahaan'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telepon = trim($_POST['telepon'] ?? '');
    $idProdukDipilih = (int)($_POST['id_produk'] ?? 0);
    $jumlah = max(1, (int)($_POST['jumlah'] ?? 1));
    $pesan = trim($_POST['pesan'] ?? '');

    if ($namaPelanggan === '' || $telepon === '') {
        $pesanError = 'Nama lengkap dan nomor telepon / WhatsApp wajib diisi.';
    } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesanError = 'Format email tidak valid.';
    } elseif ($idProdukDipilih === 0 && $pesan === '') {
        $pesanError = 'Silakan pilih produk/layanan atau tuliskan pesan kebutuhan Anda.';
    } else {
        if ($idProdukDipilih > 0) {
            $cekP = mysqli_prepare($conn, "SELECT id_produk FROM produk WHERE id_produk = ? AND status = 'aktif'");
            mysqli_stmt_bind_param($cekP, "i", $idProdukDipilih);
            mysqli_stmt_execute($cekP);
            if (mysqli_num_rows(mysqli_stmt_get_result($cekP)) === 0) {
                $pesanError = 'Produk yang dipilih tidak tersedia.';
            }
        }

        if ($pesanError === '') {
            $kodePenawaran = 'PNW-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

            mysqli_begin_transaction($conn);
            try {
                $stmtPenawaran = mysqli_prepare(
                    $conn,
                    "INSERT INTO penawaran (kode_penawaran, nama_pelanggan, perusahaan, email, telepon, pesan, status)
                     VALUES (?, ?, ?, ?, ?, ?, 'baru')"
                );
                mysqli_stmt_bind_param(
                    $stmtPenawaran,
                    "ssssss",
                    $kodePenawaran,
                    $namaPelanggan,
                    $perusahaan,
                    $email,
                    $telepon,
                    $pesan
                );
                if (!mysqli_stmt_execute($stmtPenawaran)) {
                    throw new Exception('Gagal menyimpan penawaran.');
                }

                $idPenawaran = mysqli_insert_id($conn);

                if ($idProdukDipilih > 0) {
                    $catatan = '';
                    $stmtDetail = mysqli_prepare(
                        $conn,
                        "INSERT INTO detail_penawaran (id_penawaran, id_produk, jumlah, catatan)
                         VALUES (?, ?, ?, ?)"
                    );
                    mysqli_stmt_bind_param($stmtDetail, "iiis", $idPenawaran, $idProdukDipilih, $jumlah, $catatan);
                    if (!mysqli_stmt_execute($stmtDetail)) {
                        throw new Exception('Gagal menyimpan detail produk.');
                    }
                }

                mysqli_commit($conn);
                $kodePenawaranBaru = $kodePenawaran;
                $pesanSukses = 'Permintaan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.';
                $_POST = [];
            } catch (Throwable $e) {
                mysqli_rollback($conn);
                $pesanError = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hubungi Kami | CV Antara Surya Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php
$currentPage = 'kontak.php';
require_once 'includes/navbar.php';
?>

<section class="catalog-hero">
    <div class="container">
        <span class="hero-label">CONTACT &amp; QUOTATION</span>
        <h1>Hubungi <span>CV Antara Surya Utara</span></h1>
        <p>
            Sampaikan kebutuhan pengadaan barang, event organizer, atau jasa profesional Anda.
            Tim kami siap menyusun penawaran resmi sesuai spesifikasi.
        </p>
    </div>
</section>

<section class="page-section">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-lg-5 reveal">
                <div class="info-card">
                    <span class="section-label">INFORMASI KONTAK</span>
                    <h3 class="fw-bold mt-2 mb-3">Kantor &amp; Layanan Pelanggan</h3>
                    <p class="text-muted">
                        Silakan kirim permintaan melalui formulir di samping atau hubungi kami pada jam operasional.
                    </p>

                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="bi bi-building"></i></div>
                        <div>
                            <strong>Perusahaan</strong>
                            <div class="text-muted small">CV Antara Surya Utara</div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="bi bi-briefcase"></i></div>
                        <div>
                            <strong>Bidang Usaha</strong>
                            <div class="text-muted small">Event Organizer, Pengadaan Barang &amp; Penyediaan Jasa</div>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-icon"><i class="bi bi-clock"></i></div>
                        <div>
                            <strong>Jam Operasional</strong>
                            <div class="text-muted small">Senin – Jumat, 08.30 – 17.00 WIB</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 reveal">
                <div class="info-card">
                    <span class="section-label">KIRIM PERMINTAAN</span>
                    <h3 class="fw-bold mt-2 mb-3">Formulir Penawaran &amp; Konsultasi</h3>

                    <?php if ($pesanSukses !== ''): ?>
                        <div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <strong><?= htmlspecialchars($pesanSukses) ?></strong><br>
                                Kode Referensi: <code class="fs-6"><?= htmlspecialchars($kodePenawaranBaru) ?></code>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-success" id="copyQuoteCodeBtn"
                                    data-code="<?= htmlspecialchars($kodePenawaranBaru) ?>">
                                <i class="bi bi-clipboard me-1"></i>Salin Kode
                            </button>
                        </div>
                    <?php endif; ?>
                    <?php if ($pesanError !== ''): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($pesanError) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap *</label>
                                <input type="text" name="nama_pelanggan" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($_POST['nama_pelanggan'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Perusahaan / Instansi</label>
                                <input type="text" name="perusahaan" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($_POST['perusahaan'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. Telepon / WhatsApp *</label>
                                <input type="text" name="telepon" class="form-control" maxlength="30"
                                       value="<?= htmlspecialchars($_POST['telepon'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" maxlength="150"
                                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Produk / Layanan (Opsional)</label>
                                <select name="id_produk" class="form-select">
                                    <option value="">-- Konsultasi Umum / Lainnya --</option>
                                    <?php while ($p = mysqli_fetch_assoc($daftarProduk)): ?>
                                        <option value="<?= (int)$p['id_produk'] ?>"
                                            <?= (($_POST['id_produk'] ?? '') == $p['id_produk']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($p['nama_produk']) ?> (<?= htmlspecialchars($p['nama_kategori']) ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Jumlah</label>
                                <input type="number" name="jumlah" class="form-control" min="1"
                                       value="<?= htmlspecialchars($_POST['jumlah'] ?? '1') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Detail Kebutuhan / Pesan</label>
                                <textarea name="pesan" class="form-control" rows="4"
                                          placeholder="Tuliskan kebutuhan, estimasi jadwal, atau pertanyaan Anda..."><?= htmlspecialchars($_POST['pesan'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-gold px-4">
                                    Kirim Permintaan <i class="bi bi-send ms-1"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- FAQ INTERAKTIF -->
        <div class="info-card reveal">
            <span class="section-label">FAQ</span>
            <h4 class="fw-bold mt-1 mb-3">Pertanyaan yang Sering Diajukan</h4>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            Bagaimana cara mengajukan permintaan penawaran resmi?
                        </button>
                    </h2>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small lh-lg">
                            Anda dapat memilih produk atau jasa melalui halaman E-Catalog lalu mengisi formulir di halaman detail produk,
                            atau langsung mengisi formulir pada halaman ini. Setelah terkirim, sistem memberikan kode referensi penawaran.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Apakah spesifikasi paket atau barang bisa disesuaikan?
                        </button>
                    </h2>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small lh-lg">
                            Ya. Spesifikasi teknis, jumlah unit, maupun konsep pelaksanaan acara dapat disesuaikan dengan kebutuhan
                            dan pagu anggaran perusahaan atau instansi Anda.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            Mengapa beberapa item menampilkan keterangan "Hubungi Kami" pada harga?
                        </button>
                    </h2>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small lh-lg">
                            Item layanan atau pengadaan tertentu memiliki harga yang bergantung pada volume, lokasi kegiatan, dan
                            spesifikasi khusus, sehingga penawaran disusun secara akurat setelah konsultasi kebutuhan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
