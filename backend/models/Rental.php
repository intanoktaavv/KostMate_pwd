
<?php

class Rental
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua data penyewaan
    public function getAll()
    {
        $sql = "SELECT * FROM rentals ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil penyewaan berdasarkan ID
    public function getById($id)
    {
        $sql = "SELECT * FROM rentals WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan penyewaan
    public function create($data)
    {
        $sql = "INSERT INTO rentals
                (user_id, room_id, tanggal_mulai, tanggal_selesai, status)
                VALUES
                (:user_id, :room_id, :tanggal_mulai, :tanggal_selesai, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':room_id' => $data['room_id'],
            ':tanggal_mulai' => $data['tanggal_mulai'],
            ':tanggal_selesai' => $data['tanggal_selesai'] ?? null,
            ':status' => $data['status'] ?? 'menunggu'
        ]);
    }

    // Mengupdate penyewaan
    public function update($id, $data)
    {
        $sql = "UPDATE rentals SET
                user_id = :user_id,
                room_id = :room_id,
                tanggal_mulai = :tanggal_mulai,
                tanggal_selesai = :tanggal_selesai,
                status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $data['user_id'],
            ':room_id' => $data['room_id'],
            ':tanggal_mulai' => $data['tanggal_mulai'],
            ':tanggal_selesai' => $data['tanggal_selesai'] ?? null,
            ':status' => $data['status']
        ]);
    }

    // Menghapus penyewaan
    public function delete($id)
    {
        $sql = "DELETE FROM rentals WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
