<?php
require_once '../config/koneksi.php';
require_once '../config/api_config.php';

apiSendHeaders(true);
apiRequireAuth();

$method = apiResolveMethod();
$uploadDir = __DIR__ . '/../uploads/portofolio';

if ($method === 'GET') {
    $res = mysqli_query($conn, "SELECT * FROM portofolio ORDER BY tanggal_kegiatan DESC, created_at DESC");
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    apiJsonResponse(200, ['success' => true, 'total' => count($rows), 'data' => $rows]);
}

if ($method === 'POST') {
    $input = apiReadInput();
    $judul = trim((string)($input['judul'] ?? ''));
    $kategori = trim((string)($input['kategori'] ?? ''));
    $deskripsi = trim((string)($input['deskripsi'] ?? ''));
    $tanggalRaw = trim((string)($input['tanggal_kegiatan'] ?? ''));
    $tanggal = $tanggalRaw === '' ? null : $tanggalRaw;

    if ($judul === '') {
        apiJsonResponse(422, ['success' => false, 'message' => 'judul wajib diisi.']);
    }

    $namaGambar = apiSaveUploadedImage('gambar', $uploadDir);
    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO portofolio (judul, kategori, deskripsi, gambar, tanggal_kegiatan) VALUES (?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "sssss", $judul, $kategori, $deskripsi, $namaGambar, $tanggal);
    if (!mysqli_stmt_execute($stmt)) {
        if ($namaGambar && is_file($uploadDir . '/' . $namaGambar)) {
            unlink($uploadDir . '/' . $namaGambar);
        }
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan portofolio.']);
    }

    apiJsonResponse(201, [
        'success' => true,
        'message' => 'Portofolio berhasil ditambahkan.',
        'data' => ['id_portofolio' => mysqli_insert_id($conn)]
    ]);
}

if ($method === 'DELETE') {
    $input = apiReadInput();
    $id = (int)($_GET['id'] ?? $input['id_portofolio'] ?? 0);
    if ($id <= 0) {
        apiJsonResponse(422, ['success' => false, 'message' => 'Parameter id / id_portofolio wajib diisi.']);
    }

    $cek = mysqli_prepare($conn, "SELECT gambar FROM portofolio WHERE id_portofolio = ?");
    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
    if (!$row) {
        apiJsonResponse(404, ['success' => false, 'message' => 'Portofolio tidak ditemukan.']);
    }

    $del = mysqli_prepare($conn, "DELETE FROM portofolio WHERE id_portofolio = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    if (!mysqli_stmt_execute($del)) {
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menghapus portofolio.']);
    }

    if (!empty($row['gambar']) && is_file($uploadDir . '/' . $row['gambar'])) {
        unlink($uploadDir . '/' . $row['gambar']);
    }

    apiJsonResponse(200, ['success' => true, 'message' => 'Portofolio berhasil dihapus.']);
}

apiJsonResponse(405, ['success' => false, 'message' => 'Method tidak didukung.']);
