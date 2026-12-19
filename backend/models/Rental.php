<?php

class Rental
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua data penyewaan beserta nama penghuni dan kamar
    public function getAll()
    {
        $sql = "SELECT
                    rentals.*,
                    users.nama AS nama_penghuni,
                    rooms.nomor_kamar,
                    rooms.nama_kamar,
                    rooms.harga_sewa
                FROM rentals
                LEFT JOIN users ON rentals.user_id = users.id
                LEFT JOIN rooms ON rentals.room_id = rooms.id
                ORDER BY rentals.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil penyewaan berdasarkan ID
    public function getById($id)
    {
        $sql = "SELECT
                    rentals.*,
                    users.nama AS nama_penghuni,
                    rooms.nomor_kamar,
                    rooms.nama_kamar,
                    rooms.harga_sewa
                FROM rentals
                LEFT JOIN users ON rentals.user_id = users.id
                LEFT JOIN rooms ON rentals.room_id = rooms.id
                WHERE rentals.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Mengambil penyewaan berdasarkan ID penghuni
    public function getByUserId($userId)
    {
        $sql = "SELECT
                    rentals.*,
                    users.nama AS nama_penghuni,
                    rooms.nomor_kamar,
                    rooms.nama_kamar,
                    rooms.harga_sewa,
                    rooms.fasilitas
                FROM rentals
                LEFT JOIN users ON rentals.user_id = users.id
                LEFT JOIN rooms ON rentals.room_id = rooms.id
                WHERE rentals.user_id = :user_id
                ORDER BY rentals.id DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':user_id' => $userId
        ]);

        return $stmt->fetchAll();
    }

    // Mengambil daftar penghuni untuk dropdown
    public function getPenghuni()
    {
        $sql = "SELECT id, nama
                FROM users
                WHERE role = 'penghuni'
                ORDER BY nama ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

// Mengambil daftar kamar yang tersedia untuk dropdown
    public function getKamarTersedia()
    {
        $sql = "SELECT id, nomor_kamar, nama_kamar, harga_sewa
                FROM rooms
                WHERE status = 'tersedia'
                ORDER BY nomor_kamar ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Menambahkan penyewaan
    // Menambahkan penyewaan dan sinkronisasi status kamar
    public function create($data)
    {
        try {
            $this->db->beginTransaction();

            // Validasi kamar
            $sqlRoom = "SELECT * FROM rooms WHERE id = :id FOR UPDATE";
            $stmtRoom = $this->db->prepare($sqlRoom);
            $stmtRoom->execute([':id' => $data['room_id']]);
            $room = $stmtRoom->fetch();

            if (!$room) {
                throw new Exception("Kamar tidak ditemukan");
            }

            // Pastikan kamar tersedia jika penyewaan aktif
            if (($data['status'] ?? 'menunggu') === 'aktif') {
                if ($room['status'] !== 'tersedia') {
                    throw new Exception("Kamar tidak tersedia untuk disewa");
                }
            }

            // Simpan penyewaan
            $sql = "INSERT INTO rentals
                    (user_id, room_id, tanggal_mulai, tanggal_selesai, status)
                    VALUES
                    (:user_id, :room_id, :tanggal_mulai, :tanggal_selesai, :status)";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                ':user_id' => $data['user_id'],
                ':room_id' => $data['room_id'],
                ':tanggal_mulai' => $data['tanggal_mulai'],
                ':tanggal_selesai' => $data['tanggal_selesai'] ?? null,
                ':status' => $data['status'] ?? 'menunggu'
            ]);

            // Jika aktif, ubah status kamar menjadi terisi
            if (($data['status'] ?? 'menunggu') === 'aktif') {
                $updateRoom = $this->db->prepare(
                    "UPDATE rooms SET status = 'terisi' WHERE id = :id"
                );

                $updateRoom->execute([':id' => $data['room_id']]);
            }

            $this->db->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Mengupdate penyewaan

// Mengupdate penyewaan dan sinkronisasi status kamar
        public function update($id, $data)
        {
            try {
                $this->db->beginTransaction();

                // Ambil data penyewaan sebelumnya
                $oldRental = $this->getById($id);

                if (!$oldRental) {
                    throw new Exception("Data penyewaan tidak ditemukan");
                }

                $oldRoomId = (int) $oldRental['room_id'];
                $newRoomId = (int) $data['room_id'];
                $newStatus = $data['status'];

                // Kunci kamar lama dan kamar baru
                $roomIds = array_unique([$oldRoomId, $newRoomId]);
                sort($roomIds);

                foreach ($roomIds as $roomId) {
                    $stmt = $this->db->prepare(
                        "SELECT id FROM rooms WHERE id = :id FOR UPDATE"
                    );

                    $stmt->execute([':id' => $roomId]);

                    if (!$stmt->fetch()) {
                        throw new Exception("Kamar tidak ditemukan");
                    }
                }

                // Cek apakah kamar sudah digunakan penyewaan aktif lain
                if ($newStatus === 'aktif') {
                    $sql = "SELECT COUNT(*)
                            FROM rentals
                            WHERE room_id = :room_id
                            AND status = 'aktif'
                            AND id != :id";

                    $stmt = $this->db->prepare($sql);

                    $stmt->execute([
                        ':room_id' => $newRoomId,
                        ':id' => $id
                    ]);

                    if ((int) $stmt->fetchColumn() > 0) {
                        throw new Exception(
                            "Kamar sudah memiliki penyewaan aktif lain"
                        );
                    }

                    // Pastikan kamar tujuan tersedia jika pindah kamar
                    if ($oldRoomId !== $newRoomId) {
                        $stmt = $this->db->prepare(
                            "SELECT status FROM rooms WHERE id = :id"
                        );

                        $stmt->execute([':id' => $newRoomId]);
                        $newRoom = $stmt->fetch();

                        if ($newRoom['status'] !== 'tersedia') {
                            throw new Exception("Kamar tujuan tidak tersedia");
                        }
                    } elseif ($oldRental['status'] !== 'aktif') {
                        $stmt = $this->db->prepare(
                            "SELECT status FROM rooms WHERE id = :id"
                        );

                        $stmt->execute([':id' => $newRoomId]);
                        $newRoom = $stmt->fetch();

                        if ($newRoom['status'] !== 'tersedia') {
                            throw new Exception("Kamar tidak tersedia");
                        }
                    }
                }

                // Update data penyewaan
                $sql = "UPDATE rentals SET
                        user_id = :user_id,
                        room_id = :room_id,
                        tanggal_mulai = :tanggal_mulai,
                        tanggal_selesai = :tanggal_selesai,
                        status = :status
                        WHERE id = :id";

                $stmt = $this->db->prepare($sql);

                $stmt->execute([
                    ':id' => $id,
                    ':user_id' => $data['user_id'],
                    ':room_id' => $newRoomId,
                    ':tanggal_mulai' => $data['tanggal_mulai'],
                    ':tanggal_selesai' => $data['tanggal_selesai'] ?? null,
                    ':status' => $newStatus
                ]);

                // Sinkronisasi status kamar lama
                $this->syncRoomStatus($oldRoomId);

                // Sinkronisasi kamar baru jika kamar berubah
                if ($newRoomId !== $oldRoomId) {
                    $this->syncRoomStatus($newRoomId);
                }

                $this->db->commit();

                return true;

            } catch (Throwable $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }

                throw $e;
            }
        }
    
    private function syncRoomStatus($roomId)
    {
        $sql = "SELECT COUNT(*)
                FROM rentals
                WHERE room_id = :room_id
                AND status = 'aktif'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':room_id' => $roomId]);

        $activeRentals = (int) $stmt->fetchColumn();

        if ($activeRentals > 0) {
            $sql = "UPDATE rooms
                    SET status = 'terisi'
                    WHERE id = :id";
        } else {
            $sql = "UPDATE rooms
                    SET status = 'tersedia'
                    WHERE id = :id
                    AND status = 'terisi'";
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $roomId]);
    }

    // Menghapus penyewaan
    public function delete($id)
    {
        $sql = "DELETE FROM rentals WHERE id = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([':id' => $id]);
    }
}
