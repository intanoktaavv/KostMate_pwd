<?php

require_once __DIR__ . '/../models/Rental.php';

class RentalController
{
    private Rental $rental;

    public function __construct(PDO $db)
    {
        $this->rental = new Rental($db);
    }

    // GET ALL RENTALS
    public function index()
    {
        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => $this->rental->getAll()
        ]);
    }

    // GET PENGHUNI
    public function getPenghuni()
    {
        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => $this->rental->getPenghuni()
        ]);
    }

    // GET KAMAR TERSEDIA
    public function getKamarTersedia()
    {
        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => $this->rental->getKamarTersedia()
        ]);
    }

    // GET PENYEWAAN MILIK PENGHUNI YANG LOGIN
    public function getMyRentals($user)
    {
        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => $this->rental->getByUserId($user->user_id)
        ]);
    }

    // GET RENTAL BY ID
    public function show($id)
    {
        $data = $this->rental->getById($id);

        if (!$data) {
            http_response_code(404);

            echo json_encode([
                "status" => "error",
                "message" => "Data penyewaan tidak ditemukan"
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    // CREATE RENTAL
    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            !$data ||
            !isset(
                $data['user_id'],
                $data['room_id'],
                $data['tanggal_mulai']
            )
        ) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Data penyewaan tidak lengkap"
            ]);

            return;
        }

        $allowedStatus = ['menunggu', 'aktif', 'selesai', 'ditolak'];

        $status = $data['status'] ?? 'menunggu';

        if (!in_array($status, $allowedStatus, true)) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Status penyewaan tidak valid"
            ]);

            return;
        }

        try {
            $data['status'] = $status;

            $this->rental->create($data);

            http_response_code(201);

            echo json_encode([
                "status" => "success",
                "message" => "Penyewaan berhasil ditambahkan"
            ]);

        } catch (Throwable $e) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => $e->getMessage()
            ]);
        }
    }

    // UPDATE RENTAL
    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (
            !$data ||
            !isset(
                $data['user_id'],
                $data['room_id'],
                $data['tanggal_mulai'],
                $data['status']
            )
        ) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Data update tidak lengkap"
            ]);

            return;
        }

        $allowedStatus = ['menunggu', 'aktif', 'selesai', 'ditolak'];

        if (!in_array($data['status'], $allowedStatus, true)) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "Status penyewaan tidak valid"
            ]);

            return;
        }

        try {
            $this->rental->update($id, $data);

            http_response_code(200);

            echo json_encode([
                "status" => "success",
                "message" => "Penyewaan berhasil diperbarui"
            ]);

        } catch (Throwable $e) {
            $message = $e->getMessage();

            $code = $message === "Data penyewaan tidak ditemukan"
                ? 404
                : 400;

            http_response_code($code);

            echo json_encode([
                "status" => "error",
                "message" => $message
            ]);
        }
    }

    // DELETE RENTAL
    public function destroy($id)
    {
        try {
            $this->rental->delete($id);

            http_response_code(200);

            echo json_encode([
                "status" => "success",
                "message" => "Penyewaan berhasil dihapus"
            ]);

        } catch (Throwable $e) {
            $message = $e->getMessage();

            $code = $message === "Data penyewaan tidak ditemukan"
                ? 404
                : 400;

            http_response_code($code);

            echo json_encode([
                "status" => "error",
                "message" => $message
            ]);
        }
    }
}