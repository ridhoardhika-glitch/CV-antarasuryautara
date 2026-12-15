
<?php
require_once '../config/koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $username === '' || $password === '') {
        $pesan = "Semua kolom wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } else {

        $cek = mysqli_prepare(
            $conn,
            "SELECT id_admin FROM admin WHERE username = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);

        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasil) > 0) {
            $pesan = "Username sudah digunakan.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO admin (nama, username, password)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $nama,
                $username,
                $hash
            );

            if (mysqli_stmt_execute($stmt)) {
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
    <title>Buat Admin | ASU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow border-0 p-4">
                <h3 class="fw-bold text-center mb-2">
                    Buat Akun Administrator
                </h3>

                <p class="text-center text-muted mb-4">
                    CV Antara Surya Utara
                </p>

                <?php if ($pesan !== ''): ?>
                    <div class="alert alert-info">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nama Admin</label>
                        <input type="text" name="nama"
                            class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username"
                            class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password"
                            class="form-control"
                            minlength="8" required>
                        <small class="text-muted">
                            Minimal 8 karakter.
                        </small>
                    </div>

                    <button type="submit"
                        class="btn btn-dark w-100">
                        Buat Akun Admin
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>
