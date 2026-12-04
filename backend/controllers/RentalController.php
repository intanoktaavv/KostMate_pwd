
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
        echo json_encode([
            "status" => "success",
            "data" => $this->rental->getAll()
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
                "message" => "Data rental tidak ditemukan"
            ]);
            return;
        }

        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);
    }

    // CREATE RENTAL
    public function store()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || !isset(
            $data['user_id'],
            $data['room_id'],
            $data['tanggal_mulai']
        )) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Data rental tidak lengkap"
            ]);
            return;
        }

        if ($this->rental->create($data)) {
            http_response_code(201);
            echo json_encode([
                "status" => "success",
                "message" => "Rental berhasil ditambahkan"
            ]);
        }
    }

    // UPDATE RENTAL
    public function update($id)
    {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || !isset(
            $data['user_id'],
            $data['room_id'],
            $data['tanggal_mulai'],
            $data['status']
        )) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Data update tidak lengkap"
            ]);
            return;
        }

        if (!$this->rental->getById($id)) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Data rental tidak ditemukan"
            ]);
            return;
        }

        if ($this->rental->update($id, $data)) {
            echo json_encode([
                "status" => "success",
                "message" => "Rental berhasil diperbarui"
            ]);
        }
    }

    // DELETE RENTAL
    public function destroy($id)
    {
        if (!$this->rental->getById($id)) {
            http_response_code(404);
            echo json_encode([
                "status" => "error",
                "message" => "Data rental tidak ditemukan"
            ]);
            return;
        }

        if ($this->rental->delete($id)) {
            echo json_encode([
                "status" => "success",
                "message" => "Rental berhasil dihapus"
            ]);
        }
    }
}
