<?php
require_once '../config/koneksi.php';
require_once '../config/api_config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

function computeCatalogSignature(mysqli $conn): array
{
    $parts = [];

    $resProduk = mysqli_query(
        $conn,
        "SELECT id_produk, id_kategori, nama_produk, slug, deskripsi, spesifikasi, gambar, harga, satuan, status, created_at
         FROM produk
         WHERE status = 'aktif'
         ORDER BY id_produk ASC"
    );
    $aktifCount = 0;
    while ($p = mysqli_fetch_assoc($resProduk)) {
        $aktifCount++;
        $parts[] = implode('|', [
            $p['id_produk'],
            $p['id_kategori'],
            $p['nama_produk'],
            $p['slug'],
            md5((string)$p['deskripsi']),
            md5((string)$p['spesifikasi']),
            (string)$p['gambar'],
            (string)$p['harga'],
            (string)$p['satuan'],
            $p['status'],
            $p['created_at'],
        ]);
    }

    $resKat = mysqli_query($conn, "SELECT id_kategori, nama_kategori, slug FROM kategori ORDER BY id_kategori ASC");
    $katCount = 0;
    while ($k = mysqli_fetch_assoc($resKat)) {
        $katCount++;
        $parts[] = 'K:' . $k['id_kategori'] . '|' . $k['nama_kategori'] . '|' . $k['slug'];
    }

    $resPf = mysqli_query(
        $conn,
        "SELECT id_portofolio, judul, kategori, deskripsi, gambar, tanggal_kegiatan, created_at
         FROM portofolio
         ORDER BY id_portofolio ASC"
    );
    $pfCount = 0;
    while ($pf = mysqli_fetch_assoc($resPf)) {
        $pfCount++;
        $parts[] = 'P:' . implode('|', [
            $pf['id_portofolio'],
            $pf['judul'],
            (string)$pf['kategori'],
            md5((string)$pf['deskripsi']),
            (string)$pf['gambar'],
            (string)$pf['tanggal_kegiatan'],
            $pf['created_at'],
        ]);
    }

    return [
        'signature' => sha1(implode("\n", $parts)),
        'counts' => [
            'produk_aktif' => $aktifCount,
            'kategori' => $katCount,
            'portofolio' => $pfCount,
        ],
    ];
}

$state = computeCatalogSignature($conn);

apiJsonResponse(200, [
    'success' => true,
    'signature' => $state['signature'],
    'counts' => $state['counts'],
    'timestamp' => time(),
]);
