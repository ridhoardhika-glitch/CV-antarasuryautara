<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config/koneksi.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (!isset($_SESSION['keranjang_penawaran']) || !is_array($_SESSION['keranjang_penawaran'])) {
    $_SESSION['keranjang_penawaran'] = [];
}

function buildCartResponse(mysqli $conn): array
{
    $cart = $_SESSION['keranjang_penawaran'];
    $items = [];
    $totalQty = 0;
    $estimasiTotal = 0.0;

    if (count($cart) > 0) {
        $ids = array_map('intval', array_keys($cart));
        $ids = array_filter($ids, fn($id) => $id > 0);

        if (count($ids) > 0) {
            $idList = implode(',', $ids);
            $res = mysqli_query(
                $conn,
                "SELECT p.id_produk, p.nama_produk, p.slug, p.gambar, p.harga, p.satuan, k.nama_kategori
                 FROM produk p
                 INNER JOIN kategori k ON p.id_kategori = k.id_kategori
                 WHERE p.status = 'aktif' AND p.id_produk IN ($idList)"
            );
            $produkMap = [];
            while ($row = mysqli_fetch_assoc($res)) {
                $produkMap[(int)$row['id_produk']] = $row;
            }

            foreach ($cart as $idKey => $entry) {
                $id = (int)$idKey;
                if (!isset($produkMap[$id])) {
                    unset($_SESSION['keranjang_penawaran'][$idKey]);
                    continue;
                }
                $p = $produkMap[$id];
                $qty = max(1, (int)($entry['jumlah'] ?? 1));
                $harga = ($p['harga'] !== null && (float)$p['harga'] > 0) ? (float)$p['harga'] : 0.0;
                $subtotal = $harga * $qty;

                $totalQty += $qty;
                $estimasiTotal += $subtotal;

                $items[] = [
                    'id_produk' => $id,
                    'nama_produk' => $p['nama_produk'],
                    'slug' => $p['slug'],
                    'nama_kategori' => $p['nama_kategori'],
                    'gambar' => $p['gambar'] ? ('uploads/produk/' . $p['gambar']) : '',
                    'harga' => $harga,
                    'satuan' => $p['satuan'] ?? '',
                    'jumlah' => $qty,
                    'catatan' => (string)($entry['catatan'] ?? ''),
                    'subtotal' => $subtotal,
                ];
            }
        }
    }

    return [
        'success' => true,
        'total_jenis' => count($items),
        'total_qty' => $totalQty,
        'estimasi_total' => $estimasiTotal,
        'items' => $items,
    ];
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method === 'GET') {
    echo json_encode(buildCartResponse($conn), JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

$action = trim((string)($input['action'] ?? 'add'));
$idProduk = (int)($input['id_produk'] ?? 0);

if ($action === 'clear') {
    $_SESSION['keranjang_penawaran'] = [];
    echo json_encode(buildCartResponse($conn), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($idProduk <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Produk tidak valid.']);
    exit;
}

if ($action === 'remove') {
    unset($_SESSION['keranjang_penawaran'][$idProduk]);
    echo json_encode(buildCartResponse($conn), JSON_UNESCAPED_UNICODE);
    exit;
}

// Pastikan produk aktif ada
$stmt = mysqli_prepare($conn, "SELECT id_produk FROM produk WHERE id_produk = ? AND status = 'aktif' LIMIT 1");
mysqli_stmt_bind_param($stmt, "i", $idProduk);
mysqli_stmt_execute($stmt);
if (mysqli_num_rows(mysqli_stmt_get_result($stmt)) === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Produk tidak ditemukan atau nonaktif.']);
    exit;
}

$jumlah = max(1, (int)($input['jumlah'] ?? 1));
$catatan = trim((string)($input['catatan'] ?? ''));

if ($action === 'update') {
    $_SESSION['keranjang_penawaran'][$idProduk] = [
        'jumlah' => $jumlah,
        'catatan' => $catatan !== '' ? $catatan : ($_SESSION['keranjang_penawaran'][$idProduk]['catatan'] ?? ''),
    ];
} else {
    $existingQty = (int)($_SESSION['keranjang_penawaran'][$idProduk]['jumlah'] ?? 0);
    $existingNote = (string)($_SESSION['keranjang_penawaran'][$idProduk]['catatan'] ?? '');
    $_SESSION['keranjang_penawaran'][$idProduk] = [
        'jumlah' => $existingQty + $jumlah,
        'catatan' => $catatan !== '' ? $catatan : $existingNote,
    ];
}

echo json_encode(buildCartResponse($conn), JSON_UNESCAPED_UNICODE);
