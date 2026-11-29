<?php

require_once __DIR__ . '/../controllers/RoomController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../middleware/RoleMiddleware.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/LoginController.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$authController = new AuthController($pdo);
$loginController = new LoginController($pdo);
$roomController = new RoomController($pdo);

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

// GET ALL ROOMS
}elseif ($method === 'GET' && $path === '/api/rooms') {
    $roomController->index();
}

// GET ROOM BY ID
elseif ($method === 'GET' && preg_match('/^\/api\/rooms\/(\d+)$/', $path, $matches)) {
    $roomController->show($matches[1]);
}

// CREATE ROOM
elseif ($method === 'POST' && $path === '/api/rooms') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $roomController->store();
}

// UPDATE ROOM
elseif ($method === 'PUT' && preg_match('/^\/api\/rooms\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $roomController->update($matches[1]);
}

// DELETE ROOM
elseif ($method === 'DELETE' && preg_match('/^\/api\/rooms\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $roomController->destroy($matches[1]);
}else {

    http_response_code(404);

    echo json_encode([
        "status" => "error",
        "message" => "Endpoint tidak ditemukan"
    ]);
}