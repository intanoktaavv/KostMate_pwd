<?php

require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../middleware/RoleMiddleware.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/LoginController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$authController = new AuthController($pdo);
$loginController = new LoginController($pdo);

if ($method === 'GET' && $path === '/api/health') {

    http_response_code(200);

    echo json_encode([
        "status" => "success",
        "message" => "KostMate API berhasil dijalankan"
    ]);

} elseif ($method === 'POST' && $path === '/api/register') {

    $authController->register();
    
}elseif ($method === 'POST' && $path === '/api/login') {
    $loginController->login();
}elseif ($method === 'GET' && $path === '/api/profile') {
    $user = AuthMiddleware::authenticate();

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Token valid",
        "user" => [
            "user_id" => $user->user_id,
            "email" => $user->email,
            "role" => $user->role
        ]
    ]);

}elseif ($method === 'GET' && $path === '/api/admin-test') {
    $user = AuthMiddleware::authenticate();

    RoleMiddleware::authorize($user, ['admin']);

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Akses admin berhasil"
    ]);

    }elseif ($method === 'GET' && $path === '/api/penghuni-test') {
    $user = AuthMiddleware::authenticate();

    RoleMiddleware::authorize($user, ['penghuni']);

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Akses penghuni berhasil"
    ]);

}else {

    http_response_code(404);

    echo json_encode([
        "status" => "error",
        "message" => "Endpoint tidak ditemukan"
    ]);
}