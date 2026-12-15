
<?php
session_start();
require_once '../config/koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "SELECT id_admin, nama, username, password
         FROM admin
         WHERE username = ?
         LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($hasil);

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['id_admin'] = $admin['id_admin'];
        $_SESSION['nama_admin'] = $admin['nama'];
        $_SESSION['username_admin'] = $admin['username'];

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | CV Antara Surya Utara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f2f5f8;">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">

    <div class="card border-0 shadow p-4"
        style="width:100%;max-width:430px;border-radius:14px;">

        <div class="text-center mb-4">
            <h1 style="color:#102b46;font-weight:800;">
                ASU<span style="color:#d9ae58;">.</span>
            </h1>

            <p class="text-muted mb-0">
                CV ANTARA SURYA UTARA
            </p>

            <h4 class="mt-4 fw-bold">Administrator Login</h4>
            <small class="text-muted">
                Silakan masuk ke dashboard perusahaan
            </small>
        </div>

        <?php if ($error !== ''): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username"
                    class="form-control" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control" required>
            </div>

            <button type="submit"
                class="btn w-100 text-dark fw-bold"
                style="background:#d9ae58;padding:12px;">
                Login
            </button>

        </form>

        <div class="text-center mt-4">
            <a href="../index.php"
                class="text-decoration-none text-muted">
                ← Kembali ke Website
            </a>
        </div>

    </div>

</div>

</body>
</html>
