<?php
declare(strict_types=1);

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function jwtSecret(): string
{
    $secret = getenv('JWT_SECRET');
    if (!$secret || strlen($secret) < 32) {
        throw new RuntimeException('JWT_SECRET belum diatur atau terlalu pendek. Isi minimal 32 karakter pada environment.');
    }
    return $secret;
}

function createToken(array $user): string
{
    $now = time();
    $payload = [
        'iss' => 'kostmate-api',
        'iat' => $now,
        'exp' => $now + 3600,
        'sub' => (int)$user['id'],
        'email' => $user['email'],
        'role' => $user['role'],
    ];
    return JWT::encode($payload, jwtSecret(), 'HS256');
}

function currentUser(): array
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/Bearer\s+(\S+)/i', $header, $matches)) {
        jsonResponse(401, ['success' => false, 'message' => 'Token Bearer diperlukan.']);
    }

    try {
        $decoded = JWT::decode($matches[1], new Key(jwtSecret(), 'HS256'));
        return [
            'id' => (int)$decoded->sub,
            'email' => (string)$decoded->email,
            'role' => (string)$decoded->role,
        ];
    } catch (Throwable $e) {
        jsonResponse(401, ['success' => false, 'message' => 'Token tidak valid atau sudah kedaluwarsa.']);
    }
}

function requireRole(array $allowedRoles): array
{
    $user = currentUser();
    if (!in_array($user['role'], $allowedRoles, true)) {
        jsonResponse(403, ['success' => false, 'message' => 'Akses ditolak untuk peran ini.']);
    }
    return $user;
}
