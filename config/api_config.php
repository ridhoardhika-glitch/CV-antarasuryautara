<?php
// API Key untuk menghubungkan website admin eksternal ke e-catalog ini.
// Ganti nilai ini dengan kunci rahasia Anda sendiri sebelum dipakai di server online.
define('ASU_API_KEY', 'asu-ecatalog-2026-secret-key');

// Asal domain yang diizinkan mengakses API (CORS).
// Untuk keamanan di server online, ganti '*' menjadi domain web admin Anda, misal 'https://admin.domainanda.com'.
define('ASU_API_ALLOW_ORIGIN', '*');

function apiSendHeaders(bool $allowWriteMethods = true): void
{
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: ' . ASU_API_ALLOW_ORIGIN);
    header('Access-Control-Allow-Headers: Content-Type, X-API-Key, Authorization');
    header('Access-Control-Allow-Methods: ' . ($allowWriteMethods ? 'GET, POST, PUT, PATCH, DELETE, OPTIONS' : 'GET, OPTIONS'));

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

function apiJsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function apiRequireAuth(): void
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $providedKey = '';

    foreach ($headers as $k => $v) {
        if (strtolower($k) === 'x-api-key') {
            $providedKey = trim((string)$v);
            break;
        }
    }

    if ($providedKey === '' && isset($_SERVER['HTTP_X_API_KEY'])) {
        $providedKey = trim((string)$_SERVER['HTTP_X_API_KEY']);
    }

    if ($providedKey === '' && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        if (preg_match('/Bearer\s+(.+)/i', $_SERVER['HTTP_AUTHORIZATION'], $m)) {
            $providedKey = trim($m[1]);
        }
    }

    if ($providedKey === '' && isset($_GET['api_key'])) {
        $providedKey = trim((string)$_GET['api_key']);
    }

    if (!hash_equals(ASU_API_KEY, $providedKey)) {
        apiJsonResponse(401, [
            'success' => false,
            'message' => 'Unauthorized: API key tidak valid atau tidak disertakan (header X-API-Key).'
        ]);
    }
}

function apiReadInput(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
    return $_POST;
}

function apiResolveMethod(): string
{
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
    if ($method === 'POST') {
        $override = $_POST['_method'] ?? $_GET['_method'] ?? '';
        $override = strtoupper(trim((string)$override));
        if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
            return $override;
        }
    }
    return $method;
}

function apiMakeSlug(string $text): string
{
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug !== '' ? $slug : 'item';
}

function apiSaveUploadedImage(string $fieldName, string $targetDir): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        apiJsonResponse(400, ['success' => false, 'message' => 'Terjadi kesalahan saat mengunggah gambar.']);
    }

    if ($_FILES[$fieldName]['size'] > 3 * 1024 * 1024) {
        apiJsonResponse(400, ['success' => false, 'message' => 'Ukuran gambar maksimal 3 MB.']);
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES[$fieldName]['tmp_name']);
    $format = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($format[$mime])) {
        apiJsonResponse(400, ['success' => false, 'message' => 'Format gambar harus JPG, PNG, atau WEBP.']);
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $format[$mime];
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], rtrim($targetDir, '/') . '/' . $filename)) {
        apiJsonResponse(500, ['success' => false, 'message' => 'Gagal menyimpan file gambar.']);
    }

    return $filename;
}
