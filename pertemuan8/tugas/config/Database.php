<?php

class Database
{
    private string $host = 'localhost';
    private string $database = 'perpustakaan_db';
    private string $username = 'root';
    private string $password = '';

    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn instanceof PDO) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};dbname={$this->database};charset=utf8mb4";

            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

            return $this->conn;

        } catch (PDOException $e) {

            error_log(
                'Koneksi database gagal: ' . $e->getMessage()
            );

            throw new RuntimeException(
                'Koneksi database gagal. Periksa konfigurasi Database.php dan pastikan MySQL XAMPP berjalan.'
            );
        }
    }
}