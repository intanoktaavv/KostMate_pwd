<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware
{
    public static function authenticate()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? $headers['authorization'] ?? '';

        // Cek apakah token dikirim
        if (!$authHeader || !preg_match('/Bearer\s+(\S+)/', $authHeader, $matches)) {
            http_response_code(401);
            echo json_encode([
                "status" => "error",
                "message" => "Token tidak ditemukan"
            ]);
            exit;
        }

        $token = $matches[1];

        try {
            $secretKey = $_ENV['JWT_SECRET'];

            // Verifikasi token JWT
            $decoded = JWT::decode($token, new Key($secretKey, 'HS256'));

            return $decoded;

        } catch (Throwable $e) {
            http_response_code(401);
            echo json_encode([
                "status" => "error",
                "message" => "Token tidak valid atau expired"
            ]);
            exit;
        }
    }
}