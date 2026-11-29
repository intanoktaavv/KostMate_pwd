<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct(PDO $db)
    {
        $this->userModel = new User($db);
    }

    public function register()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            empty($data['nama']) ||
            empty($data['email']) ||
            empty($data['password'])
        ) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Nama, email, dan password wajib diisi"
            ]);

            return;
        }

        $nama = trim($data['nama']);
        $email = trim($data['email']);
        $password = $data['password'];
        $no_hp = trim($data['no_hp'] ?? '');

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Format email tidak valid"
            ]);

            return;
        }

        // Validasi password
        if (strlen($password) < 8) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Password minimal 8 karakter"
            ]);

            return;
        }

        // Cek email sudah terdaftar
        if ($this->userModel->findByEmail($email)) {
            http_response_code(409);

            echo json_encode([
                "status" => "error",
                "message" => "Email sudah terdaftar"
            ]);

            return;
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Simpan user
        $success = $this->userModel->create(
            $nama,
            $email,
            $hashedPassword,
            $no_hp,
            'penghuni'
        );

        if ($success) {
            http_response_code(201);

            echo json_encode([
                "status" => "success",
                "message" => "Registrasi berhasil"
            ]);
        } else {
            http_response_code(500);

            echo json_encode([
                "status" => "error",
                "message" => "Registrasi gagal"
            ]);
        }
    }
}