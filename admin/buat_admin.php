<?php
require_once '../config/koneksi.php';

$pesan = '';
$sukses = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id_admin FROM admin WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);

        if (mysqli_num_rows(mysqli_stmt_get_result($cek)) > 0) {
            $pesan = "Username sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO admin (nama, username, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash);

            if (mysqli_stmt_execute($stmt)) {
                $sukses = true;
                $pesan = "Akun admin berhasil dibuat. Silakan login.";
            } else {
                $pesan = "Gagal membuat akun admin.";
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
    <title>Buat Akun Admin | ASU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-auth-body d-flex align-items-center justify-content-center p-3">

<div class="auth-card">
    <div class="text-center mb-4">
        <div class="brand-mark-dark">ASU<span>.</span></div>
        <h4 class="mt-3 fw-bold mb-1">Buat Akun Administrator</h4>
        <p class="text-muted small mb-0">CV Antara Surya Utara</p>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="alert alert-<?= $sukses ? 'success' : 'danger' ?> small">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label fw-semibold small">Nama Admin</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold small">Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold small">Password</label>
            <input type="password" name="password" class="form-control" minlength="8" required>
            <small class="text-muted">Minimal 8 karakter.</small>
        </div>

        <button type="submit" class="btn btn-admin-gold w-100 py-2">
            Buat Akun Admin
        </button>
    </form>

    <div class="text-center mt-4 pt-3 border-top">
        <a href="login.php" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Ke Halaman Login
        </a>
    </div>
</div>

</body>
</html>
