<?php

class Complaint
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua keluhan
    public function getAll()
    {
        $sql = "SELECT * FROM complaints ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil keluhan berdasarkan ID
    public function getById($id)
    {
        $sql = "SELECT * FROM complaints WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Mengambil keluhan berdasarkan user
    public function getByUserId($userId)
    {
        $sql = "SELECT * FROM complaints WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':user_id' => $userId]);

        return $stmt->fetchAll();
    }

    // Menambahkan keluhan
    public function create($data)
    {
        $sql = "INSERT INTO complaints
                (user_id, rental_id, judul_keluhan, deskripsi, status)
                VALUES
                (:user_id, :rental_id, :judul_keluhan, :deskripsi, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':rental_id' => $data['rental_id'],
            ':judul_keluhan' => $data['judul_keluhan'],
            ':deskripsi' => $data['deskripsi'],
            ':status' => $data['status']
        ]);
    }

    // Mengubah keluhan
    public function update($id, $data)
    {
        $sql = "UPDATE complaints
                SET judul_keluhan = :judul_keluhan,
                    deskripsi = :deskripsi,
                    status = :status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':judul_keluhan' => $data['judul_keluhan'],
            ':deskripsi' => $data['deskripsi'],
            ':status' => $data['status'],
            ':id' => $id
        ]);
    }

    // Menghapus keluhan
    public function delete($id)
    {
        $sql = "DELETE FROM complaints WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
