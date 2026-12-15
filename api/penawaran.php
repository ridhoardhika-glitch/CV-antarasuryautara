<?php
require_once '../config/koneksi.php';
require_once '../config/api_config.php';

apiSendHeaders(true);
apiRequireAuth();

$method = apiResolveMethod();

if ($method === 'GET') {
    $res = mysqli_query($conn, "SELECT * FROM penawaran ORDER BY created_at DESC");
    $rows = [];
    while ($pn = mysqli_fetch_assoc($res)) {
        $idPn = (int)$pn['id_penawaran'];
        $detRes = mysqli_query(
            $conn,
            "SELECT dp.id_detail, dp.id_produk, p.nama_produk, dp.jumlah, dp.catatan
             FROM detail_penawaran dp
             INNER JOIN produk p ON dp.id_produk = p.id_produk
             WHERE dp.id_penawaran = {$idPn}"
        );
        $items = [];
        while ($d = mysqli_fetch_assoc($detRes)) {
            $items[] = $d;
        }
        $pn['items'] = $items;
        $rows[] = $pn;
    }
    apiJsonResponse(200, ['success' => true, 'total' => count($rows), 'data' => $rows]);
}

if ($method === 'PATCH' || $method === 'PUT') {
    $input = apiReadInput();
    $id = (int)($_GET['id'] ?? $input['id_penawaran'] ?? 0);
    $status = trim((string)($input['status'] ?? ''));

    if ($id <= 0 || !in_array($status, ['baru', 'diproses', 'selesai'], true)) {
        apiJsonResponse(422, ['success' => false, 'message' => 'id_penawaran dan status (baru/diproses/selesai) wajib valid.']);
    }

    $stmt = mysqli_prepare($conn, "UPDATE penawaran SET status = ? WHERE id_penawaran = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $id);
    if (!mysqli_stmt_execute($stmt)) {
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal memperbarui status penawaran.']);
    }
    if (mysqli_affected_rows($conn) === 0) {
        apiJsonResponse(404, ['success' => false, 'message' => 'Penawaran tidak ditemukan atau status sudah sama.']);
    }

    apiJsonResponse(200, ['success' => true, 'message' => 'Status penawaran berhasil diperbarui.']);
}

apiJsonResponse(405, ['success' => false, 'message' => 'Method tidak didukung.']);
