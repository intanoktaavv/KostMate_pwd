<?php

require_once __DIR__ . '/../models/Complaint.php';

class ComplaintController
{
    private Complaint $complaint;

    public function __construct(PDO $db)
    {
        $this->complaint = new Complaint($db);
    }

    // GET: Menampilkan semua keluhan
    public function index($user)
    {
        if ($user->role === 'admin') {
            $data = $this->complaint->getAll();
        } else {
            $data = $this->complaint->getByUserId($user->user_id);
        }

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    // GET: Menampilkan detail keluhan
    public function show($id, $user)
    {
        $data = $this->complaint->getById($id);

        if (!$data) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Keluhan tidak ditemukan"
            ]);
            return;
        }

        if ($user->role !== 'admin' && $data['user_id'] != $user->user_id) {
            http_response_code(403);
            echo json_encode([
                "status" => "error",
                "message" => "Anda tidak memiliki akses ke keluhan ini"
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    // POST: Membuat keluhan
    public function store($user)
    {
        $input = json_decode(file_get_contents("php://input"), true);

        if (
            empty($input['rental_id']) ||
            empty($input['judul_keluhan']) ||
            empty($input['deskripsi'])
        ) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Rental ID, judul keluhan, dan deskripsi wajib diisi"
            ]);
            return;
        }

        $data = [
            'user_id' => $user->user_id,
            'rental_id' => $input['rental_id'],
            'judul_keluhan' => $input['judul_keluhan'],
            'deskripsi' => $input['deskripsi'],
            'status' => 'baru'
        ];

        $result = $this->complaint->create($data);

        if ($result) {
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Keluhan berhasil dibuat"
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal membuat keluhan"
            ]);
        }
    }

    // PUT: Mengubah keluhan
    public function update($id, $user)
    {
        $existing = $this->complaint->getById($id);

        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Keluhan tidak ditemukan"
            ]);
            return;
        }

        // Hanya admin yang boleh mengubah status dan data keluhan
        if ($user->role !== 'admin') {
            http_response_code(403);
            echo json_encode([
                "status" => "error",
                "message" => "Hanya admin yang dapat mengubah keluhan"
            ]);
            return;
        }

        $input = json_decode(file_get_contents("php://input"), true);

        $allowedStatus = ['baru', 'diproses', 'selesai'];

        if (
            empty($input['judul_keluhan']) ||
            empty($input['deskripsi']) ||
            !isset($input['status']) ||
            !in_array($input['status'], $allowedStatus)
        ) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Data keluhan tidak valid"
            ]);
            return;
        }

        $result = $this->complaint->update($id, $input);

        http_response_code($result ? 200 : 500);
        echo json_encode([
            "status" => $result ? "success" : "error",
            "message" => $result ? "Keluhan berhasil diperbarui" : "Gagal memperbarui keluhan"
        ]);
    }

    // DELETE: Menghapus keluhan
    public function destroy($id, $user)
    {
        $existing = $this->complaint->getById($id);

        if (!$existing) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Keluhan tidak ditemukan"
            ]);
            return;
        }

        // Hanya admin yang boleh menghapus keluhan
        if ($user->role !== 'admin') {
            http_response_code(403);
            echo json_encode([
                "status" => "error",
                "message" => "Hanya admin yang dapat menghapus keluhan"
            ]);
            return;
        }

        $result = $this->complaint->delete($id);

        http_response_code($result ? 200 : 500);
        echo json_encode([
            "status" => $result ? "success" : "error",
            "message" => $result ? "Keluhan berhasil dihapus" : "Gagal menghapus keluhan"
        ]);
    }
}
