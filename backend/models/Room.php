<?php

class Room
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua data kamar
    public function getAll()
    {
        $sql = "SELECT * FROM rooms ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil kamar berdasarkan ID
    public function getById($id)
    {
        $sql = "SELECT * FROM rooms WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan kamar
    public function create($data)
    {
        $sql = "INSERT INTO rooms
                (nomor_kamar, nama_kamar, harga_sewa, fasilitas, status)
                VALUES
                (:nomor_kamar, :nama_kamar, :harga_sewa, :fasilitas, :status)";

        $stmt = $this->db->prepare($sql);

        $success = $stmt->execute([
            ':nomor_kamar' => $data['nomor_kamar'],
            ':nama_kamar' => $data['nama_kamar'],
            ':harga_sewa' => $data['harga_sewa'],
            ':fasilitas' => $data['fasilitas'],
            ':status' => $data['status']
        ]);

        if ($success) {
            return $this->db->lastInsertId();
        }

return false;
    }

    // Mengupdate kamar
    public function update($id, $data)
    {
        $sql = "UPDATE rooms SET
                nomor_kamar = :nomor_kamar,
                nama_kamar = :nama_kamar,
                harga_sewa = :harga_sewa,
                fasilitas = :fasilitas,
                status = :status
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':nomor_kamar' => $data['nomor_kamar'],
            ':nama_kamar' => $data['nama_kamar'],
            ':harga_sewa' => $data['harga_sewa'],
            ':fasilitas' => $data['fasilitas'],
            ':status' => $data['status']
        ]);
    }

    // Menghapus kamar
    public function delete($id)
    {
        $sql = "DELETE FROM rooms WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}