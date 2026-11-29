<?php

class User
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email)
    {
        $sql = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch();
    }

    public function create(
        string $nama,
        string $email,
        string $password,
        string $no_hp,
        string $role = 'penghuni'
    ): bool {
        $sql = "INSERT INTO users
                (nama, email, password, no_hp, role)
                VALUES
                (:nama, :email, :password, :no_hp, :role)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':nama' => $nama,
            ':email' => $email,
            ':password' => $password,
            ':no_hp' => $no_hp,
            ':role' => $role
        ]);
    }
}