<?php

require_once __DIR__ . '/../models/Payment.php';

class PaymentController
{
    private Payment $payment;

    public function __construct(PDO $db)
    {
        $this->payment = new Payment($db);
    }

    public function index()
    {
        try {
            echo json_encode([
                "status" => "success",
                "data" => $this->payment->getAll()
            ]);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal mengambil data pembayaran"
            ]);
        }
    }

    public function getMyPayments($user)
    {
        try {
            http_response_code(200);

            echo json_encode([
                "status" => "success",
                "data" => $this->payment->getByUserId($user->user_id)
            ]);

        } catch (Throwable $e) {
            http_response_code(500);

            echo json_encode([
                "status" => "error",
                "message" => "Gagal mengambil riwayat pembayaran"
            ]);
        }
    }

    public function show($id)
    {
        $data = $this->payment->getById($id);

        if (!$data) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Data pembayaran tidak ditemukan"
            ]);
            return;
        }

        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Format JSON tidak valid"
            ]);
            return;
        }

        $required = [
            'rental_id',
            'tanggal_pembayaran',
            'jumlah',
            'metode_pembayaran'
        ];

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

        $allowedStatus = ['menunggu', 'berhasil', 'ditolak'];
        $data['status'] = $data['status'] ?? 'menunggu';

        if (!in_array($data['status'], $allowedStatus, true)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Status pembayaran tidak valid"
            ]);
            return;
        }

        try {
            if ($this->payment->create($data)) {
                http_response_code(201);
                echo json_encode([
                    "status" => "success",
                    "message" => "Pembayaran berhasil ditambahkan"
                ]);
            }
        } catch (Throwable $e) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal menambahkan pembayaran"
            ]);
        }
    }

    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!is_array($data)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Format JSON tidak valid"
            ]);
            return;
        }

        $required = [
            'rental_id',
            'tanggal_pembayaran',
            'jumlah',
            'metode_pembayaran',
            'status'
        ];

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

        $allowedStatus = ['menunggu', 'berhasil', 'ditolak'];

        if (!in_array($data['status'], $allowedStatus, true)) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Status pembayaran tidak valid"
            ]);
            return;
        }

        if (!$this->payment->getById($id)) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Data pembayaran tidak ditemukan"
            ]);
            return;
        }

        try {
            if ($this->payment->update($id, $data)) {
                echo json_encode([
                    "status" => "success",
                    "message" => "Pembayaran berhasil diperbarui"
                ]);
            }
        } catch (Throwable $e) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal memperbarui pembayaran"
            ]);
        }
    }

    public function destroy($id)
    {
        if (!$this->payment->getById($id)) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Data pembayaran tidak ditemukan"
            ]);
            return;
        }

        try {
            if ($this->payment->delete($id)) {
                echo json_encode([
                    "status" => "success",
                    "message" => "Pembayaran berhasil dihapus"
                ]);
            }
        } catch (Throwable $e) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Gagal menghapus pembayaran"
            ]);
        }
    }
}