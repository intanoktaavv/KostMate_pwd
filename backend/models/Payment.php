
<?php

class Payment
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM payments ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByUserId($userId)
    {
        $sql = "SELECT
                    payments.*,
                    rentals.user_id,
                    rooms.nomor_kamar,
                    rooms.nama_kamar
                FROM payments
                INNER JOIN rentals ON payments.rental_id = rentals.id
                LEFT JOIN rooms ON rentals.room_id = rooms.id
                WHERE rentals.user_id = :user_id
                ORDER BY payments.id DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM payments WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO payments
                (rental_id, tanggal_pembayaran, jumlah, metode_pembayaran, bukti_pembayaran, status)
                VALUES
                (:rental_id, :tanggal_pembayaran, :jumlah, :metode_pembayaran, :bukti_pembayaran, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':rental_id' => $data['rental_id'],
            ':tanggal_pembayaran' => $data['tanggal_pembayaran'],
            ':jumlah' => $data['jumlah'],
            ':metode_pembayaran' => $data['metode_pembayaran'],
            ':bukti_pembayaran' => $data['bukti_pembayaran'] ?? null,
            ':status' => $data['status'] ?? 'menunggu'
        ]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE payments SET
                rental_id = :rental_id,
                tanggal_pembayaran = :tanggal_pembayaran,
                jumlah = :jumlah,
                metode_pembayaran = :metode_pembayaran,
                bukti_pembayaran = :bukti_pembayaran,
                status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':rental_id' => $data['rental_id'],
            ':tanggal_pembayaran' => $data['tanggal_pembayaran'],
            ':jumlah' => $data['jumlah'],
            ':metode_pembayaran' => $data['metode_pembayaran'],
            ':bukti_pembayaran' => $data['bukti_pembayaran'] ?? null,
            ':status' => $data['status']
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM payments WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
