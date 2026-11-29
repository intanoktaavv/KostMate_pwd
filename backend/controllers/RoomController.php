<?php

require_once __DIR__ . '/../models/Room.php';

class RoomController
{
    private Room $roomModel;

    public function __construct(PDO $db)
    {
        $this->roomModel = new Room($db);
    }

    // GET semua kamar
    public function index()
    {
        $rooms = $this->roomModel->getAll();

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $rooms
        ]);
    }

    // GET kamar berdasarkan ID
    public function show($id)
    {
        $room = $this->roomModel->getById($id);

        if (!$room) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Kamar tidak ditemukan"
            ]);
            return;
        }

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "data" => $room
        ]);
    }

    // POST tambah kamar
    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $required = ['nomor_kamar', 'nama_kamar', 'harga_sewa', 'fasilitas', 'status'];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Field $field wajib diisi"
                ]);
                return;
            }
        }

        $allowedStatus = ['tersedia', 'terisi', 'perbaikan'];

        if (!in_array($data['status'], $allowedStatus)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Status kamar tidak valid"
            ]);
            return;
        }

        if (!is_numeric($data['harga_sewa']) || $data['harga_sewa'] <= 0) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Harga sewa harus berupa angka lebih dari 0"
            ]);
            return;
        }

        $success = $this->roomModel->create($data);

        if ($success) {
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Kamar berhasil ditambahkan"
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal menambahkan kamar"
            ]);
        }
    }

    // PUT update kamar
    public function update($id)
    {
        $existingRoom = $this->roomModel->getById($id);

        if (!$existingRoom) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Kamar tidak ditemukan"
            ]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        $required = ['nomor_kamar', 'nama_kamar', 'harga_sewa', 'fasilitas', 'status'];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                http_response_code(400);
                echo json_encode([
                    "status" => "error",
                    "message" => "Field $field wajib diisi"
                ]);
                return;
            }
        }

        $allowedStatus = ['tersedia', 'terisi', 'perbaikan'];

        if (!in_array($data['status'], $allowedStatus)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Status kamar tidak valid"
            ]);
            return;
        }

        if (!is_numeric($data['harga_sewa']) || $data['harga_sewa'] <= 0) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Harga sewa harus berupa angka lebih dari 0"
            ]);
            return;
        }

        $success = $this->roomModel->update($id, $data);

        if ($success) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Kamar berhasil diperbarui"
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal memperbarui kamar"
            ]);
        }
    }

    // DELETE kamar
    public function destroy($id)
    {
        $existingRoom = $this->roomModel->getById($id);

        if (!$existingRoom) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Kamar tidak ditemukan"
            ]);
            return;
        }

        $success = $this->roomModel->delete($id);

        if ($success) {
            http_response_code(200);
            echo json_encode([
                "status" => "success",
                "message" => "Kamar berhasil dihapus"
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal menghapus kamar"
            ]);
        }
    }
}