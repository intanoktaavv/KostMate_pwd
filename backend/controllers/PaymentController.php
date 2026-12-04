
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
        echo json_encode([
            "status" => "success",
            "data" => $this->payment->getAll()
        ]);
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

        if ($this->payment->create($data)) {
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Pembayaran berhasil ditambahkan"
            ]);
        }
    }

    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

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

        if (!$this->payment->getById($id)) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Data pembayaran tidak ditemukan"
            ]);
            return;
        }

        $this->payment->update($id, $data);

        echo json_encode([
            "status" => "success",
            "message" => "Pembayaran berhasil diperbarui"
        ]);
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

        $this->payment->delete($id);

        echo json_encode([
            "status" => "success",
            "message" => "Pembayaran berhasil dihapus"
        ]);
    }
}
