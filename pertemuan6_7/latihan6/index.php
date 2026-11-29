<?php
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