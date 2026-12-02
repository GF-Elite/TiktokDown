<?php
declare(strict_types=1);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
require_once __DIR__ . '/../config/config.php';

header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function jsonResponse(int $status, array $data): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

function apiUrl(string $path): string
{
    return rtrim(API_BASE_URL, '/') . $path;
}

function apiRequest(string $path, array $payload): array
{
    if (!function_exists('curl_init')) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Ekstensi PHP cURL belum aktif.'
        ]);
    }

    $ch = curl_init(apiUrl($path));

    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Bearer ' . API_KEY
        ],
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 300,
        CURLOPT_FOLLOWLOCATION => false
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false) {
        jsonResponse(502, [
            'success' => false,
            'message' => 'Tidak dapat terhubung ke server API.',
            'detail' => $error
        ]);
    }

    $decoded = json_decode($response, true);

    if (!is_array($decoded)) {
        jsonResponse(502, [
            'success' => false,
            'message' => 'Respons API tidak valid.'
        ]);
    }

    jsonResponse(
        $status >= 100 && $status <= 599 ? $status : 502,
        $decoded
    );
}

function validTikTokUrl(string $url): bool
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $host = strtolower(
        (string) parse_url($url, PHP_URL_HOST)
    );

    $allowedHosts = [
        'tiktok.com',
        'www.tiktok.com',
        'm.tiktok.com',
        'vm.tiktok.com',
        'vt.tiktok.com'
    ];

    return in_array($host, $allowedHosts, true);
}

function downloadFileFromApi(string $filename): never
{
    if (!function_exists('curl_init')) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Ekstensi PHP cURL belum aktif.'
        ]);
    }

    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $filename)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Nama file tidak valid.'
        ]);
    }

    if (
        $filename === '.' ||
        $filename === '..' ||
        basename($filename) !== $filename
    ) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Nama file tidak diizinkan.'
        ]);
    }

    $temp = tmpfile();

    if ($temp === false) {
        jsonResponse(500, [
            'success' => false,
            'message' => 'Tidak dapat membuat file sementara.'
        ]);
    }

    $ch = curl_init(
        apiUrl('/api/file') . '?name=' . rawurlencode($filename)
    );

    curl_setopt_array($ch, [
        CURLOPT_HTTPGET => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . API_KEY
        ],
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 300,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_WRITEFUNCTION => function ($curl, string $chunk) use ($temp): int {
            $written = fwrite($temp, $chunk);
            return $written === false ? 0 : $written;
        }
    ]);

    $result = curl_exec($ch);

    $status = (int) curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    $contentType = (string) curl_getinfo(
        $ch,
        CURLINFO_CONTENT_TYPE
    );

    $error = curl_error($ch);

    curl_close($ch);

    if ($result === false) {
        fclose($temp);

        jsonResponse(502, [
            'success' => false,
            'message' => 'Gagal mengambil file dari server API.',
            'detail' => $error
        ]);
    }

    if ($status !== 200) {
        fclose($temp);

        jsonResponse(
            $status >= 400 && $status <= 599 ? $status : 502,
            [
                'success' => false,
                'message' => 'File tidak ditemukan atau gagal diunduh dari API.'
            ]
        );
    }

    $allowedTypes = [
        'video/mp4',
        'video/webm',
        'audio/mpeg',
        'audio/mp3',
        'application/octet-stream'
    ];

    $contentType = strtolower(trim(explode(';', $contentType)[0]));

    if (!in_array($contentType, $allowedTypes, true)) {
        $contentType = 'application/octet-stream';
    }

    $safeFilename = preg_replace(
        '/[^a-zA-Z0-9._-]/',
        '_',
        $filename
    );

    rewind($temp);

    header_remove('Content-Type');
    header('Content-Type: ' . $contentType);
    header(
        'Content-Disposition: attachment; filename="' .
        $safeFilename . '"'
    );

    while (!feof($temp)) {
        $chunk = fread($temp, 8192);

        if ($chunk === false) {
            break;
        }

        echo $chunk;

        if (ob_get_level() > 0) {
            ob_flush();
        }

        flush();
    }

    fclose($temp);
    exit;
}

// Hanya menerima POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, [
        'success' => false,
        'message' => 'Method tidak diizinkan. Gunakan POST.'
    ]);
}

// Ambil JSON dari browser.
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput ?: '', true);

if (!is_array($data)) {
    jsonResponse(400, [
        'success' => false,
        'message' => 'Format JSON tidak valid.'
    ]);
}

$action = $data['action'] ?? '';

if (!is_string($action)) {
    jsonResponse(400, [
        'success' => false,
        'message' => 'Action tidak valid.'
    ]);
}

// ACTION INFO
if ($action === 'info') {
    $url = $data['url'] ?? '';

    if (!is_string($url) || !validTikTokUrl($url)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'URL TikTok tidak valid.'
        ]);
    }

    apiRequest('/api/info', [
        'url' => $url
    ]);
}

// ACTION DOWNLOAD
if ($action === 'download') {
    $url = $data['url'] ?? '';
    $type = $data['type'] ?? 'video';

    if (!is_string($url) || !validTikTokUrl($url)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'URL TikTok tidak valid.'
        ]);
    }

    if (!is_string($type) || !in_array($type, ['video', 'audio'], true)) {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Tipe download harus video atau audio.'
        ]);
    }

    apiRequest('/api/download', [
        'url' => $url,
        'type' => $type
    ]);
}

// ACTION FILE
if ($action === 'file') {
    $filename = $data['filename'] ?? '';

    if (!is_string($filename) || $filename === '') {
        jsonResponse(400, [
            'success' => false,
            'message' => 'Nama file wajib diisi.'
        ]);
    }

    downloadFileFromApi($filename);
}

// ACTION TIDAK DIKENAL
jsonResponse(400, [
    'success' => false,
    'message' => 'Action tidak dikenal.'
]);
