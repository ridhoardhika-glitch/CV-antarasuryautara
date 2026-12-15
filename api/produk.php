<?php
require_once '../config/koneksi.php';
require_once '../config/api_config.php';

apiSendHeaders(true);
apiRequireAuth();

$method = apiResolveMethod();
$uploadDir = __DIR__ . '/../uploads/produk';

// Helper untuk mencari id_kategori dari id_kategori, kategori_slug, atau nama_kategori
function resolveKategoriId(mysqli $conn, array $input): int
{
    if (!empty($input['id_kategori'])) {
        $id = (int)$input['id_kategori'];
        $stmt = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE id_kategori = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0) {
            return $id;
        }
    }

    if (!empty($input['kategori_slug'])) {
        $slug = trim((string)$input['kategori_slug']);
        $stmt = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE slug = ?");
        mysqli_stmt_bind_param($stmt, "s", $slug);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($row) {
            return (int)$row['id_kategori'];
        }
    }

    if (!empty($input['nama_kategori'])) {
        $nama = trim((string)$input['nama_kategori']);
        $stmt = mysqli_prepare($conn, "SELECT id_kategori FROM kategori WHERE LOWER(nama_kategori) = LOWER(?)");
        mysqli_stmt_bind_param($stmt, "s", $nama);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($row) {
            return (int)$row['id_kategori'];
        }
    }

    return 0;
}

if ($method === 'GET') {
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = mysqli_prepare(
            $conn,
            "SELECT p.*, k.nama_kategori, k.slug AS kategori_slug
             FROM produk p INNER JOIN kategori k ON p.id_kategori = k.id_kategori
             WHERE p.id_produk = ? LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$row) {
            apiJsonResponse(404, ['success' => false, 'message' => 'Produk tidak ditemukan.']);
        }
        apiJsonResponse(200, ['success' => true, 'data' => $row]);
    }

    $res = mysqli_query(
        $conn,
        "SELECT p.*, k.nama_kategori, k.slug AS kategori_slug
         FROM produk p INNER JOIN kategori k ON p.id_kategori = k.id_kategori
         ORDER BY p.created_at DESC"
    );
    $rows = [];
    while ($r = mysqli_fetch_assoc($res)) {
        $rows[] = $r;
    }
    apiJsonResponse(200, ['success' => true, 'total' => count($rows), 'data' => $rows]);
}

if ($method === 'POST') {
    $input = apiReadInput();
    $nama = trim((string)($input['nama_produk'] ?? ''));
    $idKategori = resolveKategoriId($conn, $input);
    $deskripsi = trim((string)($input['deskripsi'] ?? ''));
    $spesifikasi = trim((string)($input['spesifikasi'] ?? ''));
    $hargaRaw = isset($input['harga']) ? trim((string)$input['harga']) : '';
    $satuan = trim((string)($input['satuan'] ?? ''));
    $status = trim((string)($input['status'] ?? 'aktif'));

    if ($nama === '' || $idKategori <= 0) {
        apiJsonResponse(422, [
            'success' => false,
            'message' => 'nama_produk dan kategori (id_kategori / kategori_slug / nama_kategori) wajib valid.'
        ]);
    }
    if (!in_array($status, ['aktif', 'nonaktif'], true)) {
        apiJsonResponse(422, ['success' => false, 'message' => 'status harus aktif atau nonaktif.']);
    }
    if ($hargaRaw !== '' && (!is_numeric($hargaRaw) || (float)$hargaRaw < 0)) {
        apiJsonResponse(422, ['success' => false, 'message' => 'harga harus berupa angka positif.']);
    }

    $namaGambar = apiSaveUploadedImage('gambar', $uploadDir);
    $slug = apiMakeSlug($nama) . '-' . bin2hex(random_bytes(4));
    $harga = $hargaRaw === '' ? null : $hargaRaw;

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO produk (id_kategori, nama_produk, slug, deskripsi, spesifikasi, gambar, harga, satuan, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "issssssss", $idKategori, $nama, $slug, $deskripsi, $spesifikasi, $namaGambar, $harga, $satuan, $status);

    if (!mysqli_stmt_execute($stmt)) {
        if ($namaGambar && is_file($uploadDir . '/' . $namaGambar)) {
            unlink($uploadDir . '/' . $namaGambar);
        }
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan produk.']);
    }

    $newId = mysqli_insert_id($conn);
    apiJsonResponse(201, [
        'success' => true,
        'message' => 'Produk berhasil ditambahkan.',
        'data' => [
            'id_produk' => $newId,
            'slug' => $slug,
            'detail_url' => 'detail-produk.php?slug=' . $slug
        ]
    ]);
}

if ($method === 'PUT' || $method === 'PATCH') {
    $input = apiReadInput();
    $id = (int)($_GET['id'] ?? $input['id_produk'] ?? 0);
    if ($id <= 0) {
        apiJsonResponse(422, ['success' => false, 'message' => 'Parameter id_produk wajib diisi.']);
    }

    $cek = mysqli_prepare($conn, "SELECT * FROM produk WHERE id_produk = ? LIMIT 1");
    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
    if (!$existing) {
        apiJsonResponse(404, ['success' => false, 'message' => 'Produk tidak ditemukan.']);
    }

    $nama = array_key_exists('nama_produk', $input) ? trim((string)$input['nama_produk']) : $existing['nama_produk'];
    $idKategori = (isset($input['id_kategori']) || isset($input['kategori_slug']) || isset($input['nama_kategori']))
        ? resolveKategoriId($conn, $input)
        : (int)$existing['id_kategori'];
    $deskripsi = array_key_exists('deskripsi', $input) ? trim((string)$input['deskripsi']) : (string)$existing['deskripsi'];
    $spesifikasi = array_key_exists('spesifikasi', $input) ? trim((string)$input['spesifikasi']) : (string)$existing['spesifikasi'];
    $satuan = array_key_exists('satuan', $input) ? trim((string)$input['satuan']) : (string)$existing['satuan'];
    $status = array_key_exists('status', $input) ? trim((string)$input['status']) : $existing['status'];

    if (array_key_exists('harga', $input)) {
        $hargaRaw = trim((string)$input['harga']);
        if ($hargaRaw !== '' && (!is_numeric($hargaRaw) || (float)$hargaRaw < 0)) {
            apiJsonResponse(422, ['success' => false, 'message' => 'harga harus berupa angka positif.']);
        }
        $harga = $hargaRaw === '' ? null : $hargaRaw;
    } else {
        $harga = $existing['harga'];
    }

    if ($nama === '' || $idKategori <= 0 || !in_array($status, ['aktif', 'nonaktif'], true)) {
        apiJsonResponse(422, ['success' => false, 'message' => 'Data pembaruan tidak valid.']);
    }

    $gambarBaru = apiSaveUploadedImage('gambar', $uploadDir);
    $gambar = $gambarBaru ?? $existing['gambar'];
    $slug = apiMakeSlug($nama) . '-' . $id;

    $upd = mysqli_prepare(
        $conn,
        "UPDATE produk SET id_kategori = ?, nama_produk = ?, slug = ?, deskripsi = ?, spesifikasi = ?, gambar = ?, harga = ?, satuan = ?, status = ?
         WHERE id_produk = ?"
    );
    mysqli_stmt_bind_param($upd, "issssssssi", $idKategori, $nama, $slug, $deskripsi, $spesifikasi, $gambar, $harga, $satuan, $status, $id);

    if (!mysqli_stmt_execute($upd)) {
        if ($gambarBaru && is_file($uploadDir . '/' . $gambarBaru)) {
            unlink($uploadDir . '/' . $gambarBaru);
        }
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal memperbarui produk.']);
    }

    if ($gambarBaru && !empty($existing['gambar']) && is_file($uploadDir . '/' . $existing['gambar'])) {
        unlink($uploadDir . '/' . $existing['gambar']);
    }

    apiJsonResponse(200, ['success' => true, 'message' => 'Produk berhasil diperbarui.', 'slug' => $slug]);
}

if ($method === 'DELETE') {
    $input = apiReadInput();
    $id = (int)($_GET['id'] ?? $input['id_produk'] ?? 0);
    if ($id <= 0) {
        apiJsonResponse(422, ['success' => false, 'message' => 'Parameter id / id_produk wajib diisi.']);
    }

    $cek = mysqli_prepare($conn, "SELECT gambar FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($cek, "i", $id);
    mysqli_stmt_execute($cek);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($cek));
    if (!$row) {
        apiJsonResponse(404, ['success' => false, 'message' => 'Produk tidak ditemukan.']);
    }

    $rel = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM detail_penawaran WHERE id_produk = ?");
    mysqli_stmt_bind_param($rel, "i", $id);
    mysqli_stmt_execute($rel);
    if ((int)mysqli_fetch_assoc(mysqli_stmt_get_result($rel))['total'] > 0) {
        apiJsonResponse(409, [
            'success' => false,
            'message' => 'Produk terhubung ke permintaan penawaran. Ubah status menjadi nonaktif.'
        ]);
    }

    $del = mysqli_prepare($conn, "DELETE FROM produk WHERE id_produk = ?");
    mysqli_stmt_bind_param($del, "i", $id);
    if (!mysqli_stmt_execute($del)) {
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menghapus produk.']);
    }

    if (!empty($row['gambar']) && is_file($uploadDir . '/' . $row['gambar'])) {
        unlink($uploadDir . '/' . $row['gambar']);
    }

    apiJsonResponse(200, ['success' => true, 'message' => 'Produk berhasil dihapus.']);
}

apiJsonResponse(405, ['success' => false, 'message' => 'Method tidak didukung.']);
