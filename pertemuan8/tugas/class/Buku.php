<?php

require_once __DIR__ . '/../config/Database.php';

class Buku
{
    private PDO $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getAll(string $keyword = ''): array
    {
        if ($keyword !== '') {
            $sql = "SELECT id, judul, penulis, tahun, stok
                    FROM buku
                    WHERE judul LIKE :keyword_judul
                    OR penulis LIKE :keyword_penulis
                    ORDER BY id ASC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'keyword_judul' => '%' . $keyword . '%',
                'keyword_penulis' => '%' . $keyword . '%'
            ]);
        } else {
            $stmt = $this->db->query(
                "SELECT id, judul, penulis, tahun, stok
                 FROM buku
                 ORDER BY id ASC"
            );
        }

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, judul, penulis, tahun, stok
             FROM buku
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute([
            'id' => $id
        ]);

        $buku = $stmt->fetch();

        return $buku ?: null;
    }

    public function tambah(
        string $judul,
        string $penulis,
        int $tahun,
        int $stok
    ): bool {
        $sql = "INSERT INTO buku (judul, penulis, tahun, stok)
                VALUES (:judul, :penulis, :tahun, :stok)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
            'stok' => $stok
        ]);
    }

    public function update(
        int $id,
        string $judul,
        string $penulis,
        int $tahun,
        int $stok
    ): bool {
        $sql = "UPDATE buku
                SET judul = :judul,
                    penulis = :penulis,
                    tahun = :tahun,
                    stok = :stok
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun' => $tahun,
            'stok' => $stok
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->db->prepare(
            "DELETE FROM buku WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id
        ]);
    }
}