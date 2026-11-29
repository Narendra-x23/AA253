<?php
require_once 'config/Database.php';

class Buku extends Database {

    private $table = "buku";

    // CREATE
    public function create($judul, $penulis, $tahun, $stok) {
        $query = "INSERT INTO $this->table (judul, penulis, tahun, stok) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssii", $judul, $penulis, $tahun, $stok);
        return $stmt->execute();
    }

    // READ ALL
    public function readAll() {
        $query = "SELECT * FROM $this->table ORDER BY id DESC";
        return $this->conn->query($query);
    }

    // READ BY ID
    public function readById($id) {
        $query = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // UPDATE
    public function update($id, $judul, $penulis, $tahun, $stok) {
        $query = "UPDATE $this->table SET judul = ?, penulis = ?, tahun = ?, stok = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssiii", $judul, $penulis, $tahun, $stok, $id);
        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {
        $query = "DELETE FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // SEARCH BY TITLE
    public function searchByTitle($keyword) {
        $query = "SELECT * FROM $this->table WHERE judul LIKE ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);

        $keyword = "%" . $keyword . "%";

        $stmt->bind_param("s", $keyword);
        $stmt->execute();

        return $stmt->get_result();
    }
}
?>