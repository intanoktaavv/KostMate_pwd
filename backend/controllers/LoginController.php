<?php

require_once __DIR__ . '/../models/Auth.php';

use Firebase\JWT\JWT;

class LoginController {
    private Auth $authModel;

    public function __construct(PDO $db) {
        $this->authModel = new Auth($db);
    }

    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);

        // Validasi input
        if (empty($data['email']) || empty($data['password'])) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Email dan password wajib diisi"
            ]);
            return;
        }

        $email = trim($data['email']);
        $password = $data['password'];

        // Cari user berdasarkan email
        $user = $this->authModel->findByEmail($email);

        // Verifikasi password
        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);
            echo json_encode([
                "status" => "error",
                "message" => "Email atau password salah"
            ]);
            return;
        }

        // Ambil secret key dari .env
        $secretKey = $_ENV['JWT_SECRET'];

        // Payload JWT
        $payload = [
            'iat' => time(),
            'exp' => time() + (60 * 60),
            'user_id' => $user['id'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        // Generate JWT Token
        $token = JWT::encode($payload, $secretKey, 'HS256');

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "Login berhasil",
            "token" => $token,
            "user" => [
                "id" => $user['id'],
                "nama" => $user['nama'],
                "email" => $user['email'],
                "role" => $user['role']
            ]
        ]);
    }
}