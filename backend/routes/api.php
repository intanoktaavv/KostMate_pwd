<?php

require_once __DIR__ . '/../controllers/ComplaintController.php';
require_once __DIR__ . '/../controllers/PaymentController.php';
require_once __DIR__ . '/../controllers/RentalController.php';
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
$rentalController = new RentalController($pdo);
$paymentController = new PaymentController($pdo);
$complaintController = new ComplaintController($pdo);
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

// UPLOAD FOTO KAMAR
elseif ($method === 'POST' && preg_match('/^\/api\/rooms\/(\d+)\/photo$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $roomController->uploadPhoto($matches[1]);
}

// UPDATE ROOM
elseif ($method === 'PUT' && preg_match('/^\/api\/rooms\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $roomController->update($matches[1]);
}

// GET DAFTAR PENGHUNI UNTUK DROPDOWN
elseif ($method === 'GET' && $path === '/api/penghuni') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $rentalController->getPenghuni();
}

// GET DAFTAR KAMAR TERSEDIA UNTUK DROPDOWN
elseif ($method === 'GET' && $path === '/api/kamar-tersedia') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $rentalController->getKamarTersedia();
}

// GET ALL RENTALS
elseif ($method === 'GET' && $path === '/api/rentals') {
    $rentalController->index();
}

// GET PENYEWAAN MILIK PENGHUNI YANG LOGIN
elseif ($method === 'GET' && $path === '/api/my-rentals') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['penghuni']);

    $rentalController->getMyRentals($user);
}

// GET RENTAL BY ID
elseif ($method === 'GET' && preg_match('/^\/api\/rentals\/(\d+)$/', $path, $matches)) {
    $rentalController->show($matches[1]);
}

// CREATE RENTAL
elseif ($method === 'POST' && $path === '/api/rentals') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $rentalController->store();
}

// UPDATE RENTAL
elseif ($method === 'PUT' && preg_match('/^\/api\/rentals\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $rentalController->update($matches[1]);
}

// DELETE RENTAL
elseif ($method === 'DELETE' && preg_match('/^\/api\/rentals\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $rentalController->destroy($matches[1]);
}

// GET ALL PAYMENTS
elseif ($method === 'GET' && $path === '/api/payments') {
    $paymentController->index();
}

elseif ($method === 'GET' && $path === '/api/my-payments') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['penghuni']);

    $paymentController->getMyPayments($user);
}

// GET PAYMENT BY ID
elseif ($method === 'GET' && preg_match('/^\/api\/payments\/(\d+)$/', $path, $matches)) {
    $paymentController->show($matches[1]);
}

// CREATE PAYMENT
elseif ($method === 'POST' && $path === '/api/payments') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);
    $paymentController->store();
}

// UPDATE PAYMENT
elseif ($method === 'PUT' && preg_match('/^\/api\/payments\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);
    $paymentController->update($matches[1]);
}

// DELETE PAYMENT
elseif ($method === 'DELETE' && preg_match('/^\/api\/payments\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);
    $paymentController->destroy($matches[1]);
}

// DELETE ROOM
elseif ($method === 'DELETE' && preg_match('/^\/api\/rooms\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $roomController->destroy($matches[1]);
}
// GET ALL COMPLAINTS
elseif ($method === 'GET' && $path === '/api/complaints') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin', 'penghuni']);

    $complaintController->index($user);
}

// GET COMPLAINT BY ID
elseif ($method === 'GET' && preg_match('/^\/api\/complaints\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin', 'penghuni']);

    $complaintController->show($matches[1], $user);
}

// CREATE COMPLAINT
elseif ($method === 'POST' && $path === '/api/complaints') {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['penghuni']);

    $complaintController->store($user);
}

// UPDATE COMPLAINT
elseif ($method === 'PUT' && preg_match('/^\/api\/complaints\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $complaintController->update($matches[1], $user);
}

// DELETE COMPLAINT
elseif ($method === 'DELETE' && preg_match('/^\/api\/complaints\/(\d+)$/', $path, $matches)) {
    $user = AuthMiddleware::authenticate();
    RoleMiddleware::authorize($user, ['admin']);

    $complaintController->destroy($matches[1], $user);
}
else {

    http_response_code(404);

    echo json_encode([
        "status" => "error",
        "message" => "Endpoint tidak ditemukan"
    ]);
}