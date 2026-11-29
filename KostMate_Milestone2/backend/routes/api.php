<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

function dispatchApi(string $method, string $path): void
{
    $pdo = getPDO();
    $body = json_decode(file_get_contents('php://input'), true);
    if (!is_array($body)) $body = [];

    // POST /api/register — akun publik selalu dibuat sebagai penghuni.
    if ($method === 'POST' && $path === '/api/register') {
        $nama = trim((string)($body['nama'] ?? ''));
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $password = (string)($body['password'] ?? '');
        $noHp = trim((string)($body['no_hp'] ?? ''));

        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            jsonResponse(422, ['success' => false, 'message' => 'Nama wajib diisi, email harus valid, dan password minimal 8 karakter.']);
        }
        if ($noHp !== '' && !preg_match('/^[0-9+ -]{8,15}$/', $noHp)) {
            jsonResponse(422, ['success' => false, 'message' => 'Format nomor HP tidak valid.']);
        }

        try {
            $stmt = $pdo->prepare('INSERT INTO users (nama, email, password, no_hp, role) VALUES (:nama, :email, :password, :no_hp, :role)');
            $stmt->execute([
                ':nama' => $nama,
                ':email' => $email,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':no_hp' => $noHp ?: null,
                ':role' => 'penghuni',
            ]);
            jsonResponse(201, ['success' => true, 'message' => 'Registrasi berhasil.', 'data' => ['id' => (int)$pdo->lastInsertId(), 'nama' => $nama, 'email' => $email, 'role' => 'penghuni']]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') jsonResponse(409, ['success' => false, 'message' => 'Email sudah terdaftar.']);
            throw $e;
        }
    }

    // POST /api/login
    if ($method === 'POST' && $path === '/api/login') {
        $email = strtolower(trim((string)($body['email'] ?? '')));
        $password = (string)($body['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            jsonResponse(422, ['success' => false, 'message' => 'Email dan password wajib diisi dengan format yang benar.']);
        }
        $stmt = $pdo->prepare('SELECT id, nama, email, password, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password'])) {
            jsonResponse(401, ['success' => false, 'message' => 'Email atau password salah.']);
        }
        unset($user['password']);
        jsonResponse(200, ['success' => true, 'message' => 'Login berhasil.', 'token' => createToken($user), 'data' => $user]);
    }

    // Semua endpoint berikut membutuhkan JWT.
    if ($method === 'GET' && $path === '/api/me') {
        $authUser = currentUser();
        $stmt = $pdo->prepare('SELECT id, nama, email, no_hp, role FROM users WHERE id = :id');
        $stmt->execute([':id' => $authUser['id']]);
        $user = $stmt->fetch();
        if (!$user) jsonResponse(404, ['success' => false, 'message' => 'Pengguna tidak ditemukan.']);
        jsonResponse(200, ['success' => true, 'data' => $user]);
    }

    if ($path === '/api/rooms' && $method === 'GET') {
        currentUser();
        $stmt = $pdo->query('SELECT id, nomor_kamar, nama_kamar, harga_sewa, fasilitas, status FROM rooms ORDER BY id DESC');
        jsonResponse(200, ['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if (preg_match('#^/api/rooms/(\d+)$#', $path, $matches)) {
        $id = (int)$matches[1];
        if ($id < 1) jsonResponse(400, ['success' => false, 'message' => 'ID kamar tidak valid.']);

        if ($method === 'GET') {
            currentUser();
            $stmt = $pdo->prepare('SELECT id, nomor_kamar, nama_kamar, harga_sewa, fasilitas, status FROM rooms WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $room = $stmt->fetch();
            if (!$room) jsonResponse(404, ['success' => false, 'message' => 'Kamar tidak ditemukan.']);
            jsonResponse(200, ['success' => true, 'data' => $room]);
        }

        if ($method === 'PUT' || $method === 'PATCH') {
            requireRole(['admin']);
            $nomor = trim((string)($body['nomor_kamar'] ?? ''));
            $nama = trim((string)($body['nama_kamar'] ?? ''));
            $harga = $body['harga_sewa'] ?? null;
            $fasilitas = trim((string)($body['fasilitas'] ?? ''));
            $status = (string)($body['status'] ?? '');
            if ($nomor === '' || $nama === '' || !is_numeric($harga) || (float)$harga <= 0 || !in_array($status, ['tersedia', 'terisi', 'perbaikan'], true)) {
                jsonResponse(422, ['success' => false, 'message' => 'Data kamar tidak valid. Periksa nomor, nama, harga, dan status.']);
            }
            try {
                $stmt = $pdo->prepare('UPDATE rooms SET nomor_kamar = :nomor, nama_kamar = :nama, harga_sewa = :harga, fasilitas = :fasilitas, status = :status WHERE id = :id');
                $stmt->execute([':nomor' => $nomor, ':nama' => $nama, ':harga' => $harga, ':fasilitas' => $fasilitas, ':status' => $status, ':id' => $id]);
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') jsonResponse(409, ['success' => false, 'message' => 'Nomor kamar sudah digunakan.']);
                throw $e;
            }
            if ($stmt->rowCount() === 0) {
                $check = $pdo->prepare('SELECT id FROM rooms WHERE id = :id');
                $check->execute([':id' => $id]);
                if (!$check->fetch()) jsonResponse(404, ['success' => false, 'message' => 'Kamar tidak ditemukan.']);
            }
            jsonResponse(200, ['success' => true, 'message' => 'Data kamar berhasil diperbarui.']);
        }

        if ($method === 'DELETE') {
            requireRole(['admin']);
            $stmt = $pdo->prepare('DELETE FROM rooms WHERE id = :id');
            $stmt->execute([':id' => $id]);
            if ($stmt->rowCount() === 0) jsonResponse(404, ['success' => false, 'message' => 'Kamar tidak ditemukan.']);
            jsonResponse(200, ['success' => true, 'message' => 'Data kamar berhasil dihapus.']);
        }
        jsonResponse(405, ['success' => false, 'message' => 'Metode HTTP tidak diizinkan untuk endpoint ini.']);
    }

    if ($path === '/api/rooms' && $method === 'POST') {
        requireRole(['admin']);
        $nomor = trim((string)($body['nomor_kamar'] ?? ''));
        $nama = trim((string)($body['nama_kamar'] ?? ''));
        $harga = $body['harga_sewa'] ?? null;
        $fasilitas = trim((string)($body['fasilitas'] ?? ''));
        $status = (string)($body['status'] ?? 'tersedia');

        if ($nomor === '' || $nama === '' || !is_numeric($harga) || (float)$harga <= 0 || !in_array($status, ['tersedia', 'terisi', 'perbaikan'], true)) {
            jsonResponse(422, ['success' => false, 'message' => 'Nomor, nama, harga positif, dan status kamar wajib valid.']);
        }
        try {
            $stmt = $pdo->prepare('INSERT INTO rooms (nomor_kamar, nama_kamar, harga_sewa, fasilitas, status) VALUES (:nomor, :nama, :harga, :fasilitas, :status)');
            $stmt->execute([':nomor' => $nomor, ':nama' => $nama, ':harga' => $harga, ':fasilitas' => $fasilitas, ':status' => $status]);
            jsonResponse(201, ['success' => true, 'message' => 'Kamar berhasil ditambahkan.', 'data' => ['id' => (int)$pdo->lastInsertId()]]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') jsonResponse(409, ['success' => false, 'message' => 'Nomor kamar sudah digunakan.']);
            throw $e;
        }
    }

    jsonResponse(404, ['success' => false, 'message' => 'Endpoint tidak ditemukan.']);
}
