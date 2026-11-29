<?php
require_once 'Buku.php';

$buku = new Buku();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = $buku->readById($id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $tahun = $_POST['tahun'];
    $stok = $_POST['stok'];

    if ($buku->update($id, $judul, $penulis, $tahun, $stok)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<p>Gagal mengubah data buku.</p>";
    }
}
?>

<h2>Edit Buku</h2>

<form method="POST" action="">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <input type="text" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required><br><br>

    <input type="text" name="penulis" value="<?= htmlspecialchars($data['penulis']) ?>" required><br><br>

    <input type="number" name="tahun" value="<?= $data['tahun'] ?>" required><br><br>

    <input type="number" name="stok" value="<?= $data['stok'] ?>" required><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

<br>

<a href="index.php">Kembali</a>