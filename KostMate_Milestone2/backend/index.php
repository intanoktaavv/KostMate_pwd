<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

function jsonResponse(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/vendor/autoload.php';
\Dotenv\Dotenv::createUnsafeImmutable(__DIR__)->safeLoad();
require_once __DIR__ . '/routes/api.php';

$uriPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($uriPath, $scriptDir)) {
    $uriPath = substr($uriPath, strlen($scriptDir));
}
$path = '/' . trim($uriPath, '/');
if ($path === '//') $path = '/';

try {
    dispatchApi($_SERVER['REQUEST_METHOD'], $path);
} catch (Throwable $e) {
    error_log((string)$e);
    jsonResponse(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server. Periksa konfigurasi atau log backend.']);
}
