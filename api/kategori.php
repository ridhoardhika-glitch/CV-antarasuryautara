<?php
require_once '../config/koneksi.php';
require_once '../config/api_config.php';

apiSendHeaders(true);
apiRequireAuth();

$method = apiResolveMethod();

if ($method === 'GET') {
    $res = mysqli_query(
        $conn,
        "SELECT k.*, COUNT(p.id_produk) AS total_produk
         FROM kategori k LEFT JOIN produk p ON k.id_kategori = p.id_kategori
         GROUP BY k.id_kategori ORDER BY k.nama_kategori ASC"
    );
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    apiJsonResponse(200, ['success' => true, 'total' => count($rows), 'data' => $rows]);
}

if ($method === 'POST') {
    $input = apiReadInput();
    $nama = trim((string)($input['nama_kategori'] ?? ''));
    $deskripsi = trim((string)($input['deskripsi'] ?? ''));

    if ($nama === '') {
        apiJsonResponse(422, ['success' => false, 'message' => 'nama_kategori wajib diisi.']);
    }

    $slugBase = apiMakeSlug($nama);
    $slug = $slugBase;
    $counter = 1;
    while (true) {
        $cek = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE slug = ?");
        mysqli_stmt_bind_param($cek, "s", $slug);
        mysqli_stmt_execute($cek);
        if (mysqli_num_rows(mysqli_stmt_get_result($cek)) === 0) {
            break;
        }
        $slug = $slugBase . '-' . (++$counter);
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO kategori (nama_kategori, slug, deskripsi) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $slug, $deskripsi);
    if (!mysqli_stmt_execute($stmt)) {
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan kategori.']);
    }

    apiJsonResponse(201, [
        'success' => true,
        'message' => 'Kategori berhasil ditambahkan.',
        'data' => ['id_kategori' => mysqli_insert_id($conn), 'slug' => $slug]
    ]);
}

if ($method === 'DELETE') {
    $input = apiReadInput();
    $id = (int)($_GET['id'] ?? $input['id_kategori'] ?? 0);
    if ($id <= 0) {
        apiJsonResponse(422, ['success' => false, 'message' => 'Parameter id / id_kategori wajib diisi.']);
    }

    $cek = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM produk WHERE id_kategori = ?");
    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);
    if ((int)mysqli_fetch_assoc(mysqli_stmt_get_result($cek))['total'] > 0) {
        apiJsonResponse(409, ['success' => false, 'message' => 'Kategori masih dipakai oleh produk.']);
    }

    $del = mysqli_prepare($conn, "DELETE FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    if (!mysqli_stmt_execute($del)) {
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menghapus kategori.']);
    }

    apiJsonResponse(200, ['success' => true, 'message' => 'Kategori berhasil dihapus.']);
}

apiJsonResponse(405, ['success' => false, 'message' => 'Method tidak didukung.']);
