<?php

require_once __DIR__ . '/../config/Database.php';

class Pengguna
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT id, username, nama, email, role
                FROM users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        $pengguna = $stmt->fetch();

        return $pengguna ?: null;
    }

    public function getAll(): array
    {
        $sql = "SELECT id, username, nama, email, role
                FROM users
                ORDER BY id ASC";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function usernameTersedia(string $username): bool
    {
        $sql = "SELECT COUNT(*)
                FROM users
                WHERE username = :username";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'username' => $username
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }
}