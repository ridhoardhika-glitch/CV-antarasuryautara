# API Integrasi E-Catalog (CV Antara Surya Utara)

Folder ini menyediakan REST API JSON untuk menghubungkan **website admin terpisah** ke e-catalog ini, serta endpoint `live-sync.php` agar halaman publik (`index.php`, `katalog.php`, `portofolio.php`) otomatis memperbarui tampilan tanpa perlu tekan `F5`.

## Autentikasi

Semua endpoint tulis/admin (`produk.php`, `kategori.php`, `portofolio.php`, `penawaran.php`) membutuhkan header:

```
X-API-Key: asu-ecatalog-2026-secret-key
```

> Ubah nilai `ASU_API_KEY` dan `ASU_API_ALLOW_ORIGIN` di `config/api_config.php` sebelum dipakai di server produksi.

---

## Endpoint yang Tersedia

| Endpoint | Method | Fungsi |
|---|---|---|
| `api/produk.php` | `GET` | Daftar semua produk (atau `?id=...`) |
| `api/produk.php` | `POST` | Tambah produk baru (JSON atau `multipart/form-data` untuk upload `gambar`) |
| `api/produk.php?id={id}` | `PUT` / `PATCH` | Edit produk (atau `POST` dengan `_method=PUT`) |
| `api/produk.php?id={id}` | `DELETE` | Hapus produk (atau `POST` dengan `_method=DELETE`) |
| `api/kategori.php` | `GET`, `POST`, `DELETE` | Kelola kategori |
| `api/portofolio.php` | `GET`, `POST`, `DELETE` | Kelola portofolio |
| `api/penawaran.php` | `GET`, `PATCH` | Baca permintaan penawaran & ubah status (`baru`/`diproses`/`selesai`) |
| `api/live-sync.php` | `GET` | Cek signature perubahan database (dipanggil otomatis oleh tab web publik) |

---

## Contoh Mengirim Produk Baru dari Website Admin Lain (PHP cURL)

```php
<?php
$ch = curl_init('http://localhost/asu_e_ecatalog/api/produk.php');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'X-API-Key: asu-ecatalog-2026-secret-key',
    ],
    CURLOPT_POSTFIELDS => [
        'nama_produk'   => 'Paket Sound System',
        'kategori_slug' => 'event-organizer', // atau id_kategori / nama_kategori
        'deskripsi'     => 'Paket audio lengkap untuk acara perusahaan.',
        'spesifikasi'   => 'Mixer 16ch, 2x Speaker Aktif, 4x Mic Wireless',
        'harga'         => '3500000',
        'satuan'        => 'Paket',
        'status'        => 'aktif',
        // Jika ada upload gambar:
        // 'gambar' => new CURLFile($_FILES['gambar']['tmp_name'], $_FILES['gambar']['type'], $_FILES['gambar']['name']),
    ],
]);
$response = curl_exec($ch);
curl_close($ch);
```

## Menghubungkan Langsung via Database Bersama (Alternatif Tanpa API)

Jika website admin terpisah Anda berada di server yang sama dan langsung menulis ke database `db_asu_ecatalog` (tabel `produk`, `kategori`, `portofolio`), tab website publik yang sedang terbuka **tetap akan otomatis ter-refresh** dalam beberapa detik karena `api/live-sync.php` membaca perubahan langsung dari MySQL.
