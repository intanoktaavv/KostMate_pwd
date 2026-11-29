<?php

$method = $_SERVER['REQUEST_METHOD'];

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && $path === '/api/health') {

    http_response_code(200);

    echo json_encode([
        "status" => "success",
        "message" => "KostMate API berhasil dijalankan"
    ]);

} else {

    http_response_code(404);

    echo json_encode([
        "status" => "error",
        "message" => "Endpoint tidak ditemukan"
    ]);
}