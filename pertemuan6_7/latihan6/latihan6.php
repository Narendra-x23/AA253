<?php

// LATIHAN 6 – MINI PROYEK PERPUSTAKAAN

// Database: perpustakaan_db


// 1. Buat class Buku (extends Database) dengan method all(), find(), create(), update(),
//    delete() memakai prepared statement.

// File: Buku.php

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


// 2. Buat form tambah buku dan tabel daftar buku (tombol Edit & Hapus).

// File: index.php

require_once 'Buku.php';

$buku = new Buku();

// Tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    if (trim($judul) === '') {
        echo "<p>Judul tidak boleh kosong!</p>";
    } elseif ($stok < 0) {
        echo "<p>Stok tidak boleh negatif!</p>";
    } elseif ($buku->create($judul, $penulis, $tahun, $stok)) {
        echo "<p>Data buku berhasil ditambahkan!</p>";
    } else {
        echo "<p>Gagal menambahkan data buku.</p>";
    }
}

// Hapus data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $buku->delete($id);

    header("Location: index.php");
    exit;
}

// Pencarian berdasarkan judul
$keyword = $_GET['cari'] ?? '';

if ($keyword !== '') {
    $data = $buku->searchByTitle($keyword);
} else {
    $data = $buku->readAll();
}
?>

<h2>Tambah Buku</h2>

<form method="POST" action="">
    <input type="text" name="judul" placeholder="Judul"><br><br>
    <input type="text" name="penulis" placeholder="Penulis"><br><br>
    <input type="number" name="tahun" placeholder="Tahun"><br><br>
    <input type="number" name="stok" placeholder="Stok"><br><br>

    <button type="submit">Simpan</button>
</form>

<hr>

<h2>Cari Buku</h2>

<form method="GET" action="">
    <input type="text" name="cari" placeholder="Cari berdasarkan judul"
           value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Cari</button>
</form>

<br>

<h2>Daftar Buku</h2>

<table border="1" cellpadding="6">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Tahun</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php
    if ($data->num_rows > 0) {
        while ($row = $data->fetch_assoc()) {
            echo "
            <tr>
                <td>{$row['id']}</td>
                <td>" . htmlspecialchars($row['judul']) . "</td>
                <td>" . htmlspecialchars($row['penulis']) . "</td>
                <td>{$row['tahun']}</td>
                <td>{$row['stok']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}'>Edit</a> |
                    <a href='?hapus={$row['id']}'>Hapus</a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='6'>Belum ada data</td></tr>";
    }
    ?>
</table>


// 3. Tampilkan data dengan htmlspecialchars().

// htmlspecialchars() digunakan saat menampilkan data judul dan penulis
// untuk mencegah karakter HTML dijalankan sebagai kode.

// Contoh yang digunakan pada index.php:
//
// <td>" . htmlspecialchars($row['judul']) . "</td>
// <td>" . htmlspecialchars($row['penulis']) . "</td>


// 4. Tangani error saat judul kosong atau stok negatif.

// Validasi dilakukan sebelum data dimasukkan ke database.

// Jika judul kosong:
if (trim($judul) === '') {
    echo "<p>Judul tidak boleh kosong!</p>";
}

// Jika stok negatif:
elseif ($stok < 0) {
    echo "<p>Stok tidak boleh negatif!</p>";
}


// Hasil pengujian:

// Judul dikosongkan:
// Judul tidak boleh kosong!

// Stok diisi -5:
// Stok tidak boleh negatif!


// Pengujian UPDATE:

// Data Pemrograman Java awalnya:
//
// ID      : 4
// Judul   : Pemrograman Java
// Penulis : Dewi
// Tahun   : 2020
// Stok    : 4

// Kemudian stok diubah menjadi 8.

// Hasil:
//
// ID      : 4
// Judul   : Pemrograman Java
// Penulis : Dewi
// Tahun   : 2020
// Stok    : 8


// Pengujian DELETE:

// Data buku yang ditambahkan untuk pengujian berhasil dihapus
// menggunakan tombol Hapus.


// 5. Bonus: fitur pencarian judul dengan LIKE + parameter.

// Method pencarian pada Buku.php:

public function searchByTitle($keyword) {
    $query = "SELECT * FROM $this->table WHERE judul LIKE ? ORDER BY id DESC";
    $stmt = $this->conn->prepare($query);

    $keyword = "%" . $keyword . "%";

    $stmt->bind_param("s", $keyword);
    $stmt->execute();

    return $stmt->get_result();
}


// Pencarian dipanggil pada index.php:

$keyword = $_GET['cari'] ?? '';

if ($keyword !== '') {
    $data = $buku->searchByTitle($keyword);
} else {
    $data = $buku->readAll();
}


// Form pencarian:

<form method="GET" action="">
    <input type="text" name="cari" placeholder="Cari berdasarkan judul"
           value="<?= htmlspecialchars($keyword) ?>">
    <button type="submit">Cari</button>
</form>


// Pengujian:

// Kata yang dicari:
// PHP

// Hasil:
// Pemrograman PHP

// Pencarian menggunakan LIKE sehingga kata PHP dapat ditemukan
// di dalam judul buku.


?>