<?php
require_once __DIR__ . '/auth.php';
requireRole(['admin', 'editor']);

require_once __DIR__ . '/class/Buku.php';

$bukuModel = new Buku();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    exit('ID buku tidak valid.');
}

$buku = $bukuModel->getById($id);

if (!$buku) {
    exit('Data buku tidak ditemukan.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $tahun = filter_input(INPUT_POST, 'tahun', FILTER_VALIDATE_INT);
    $stok = filter_input(INPUT_POST, 'stok', FILTER_VALIDATE_INT);

    if ($judul === '' || $penulis === '') {
        $error = 'Judul dan penulis tidak boleh kosong.';
    } elseif ($tahun === false || $tahun === null || $tahun < 1) {
        $error = 'Tahun harus berupa angka yang valid.';
    } elseif ($stok === false || $stok === null || $stok < 0) {
        $error = 'Stok tidak boleh negatif.';
    } else {
        $bukuModel->update($id, $judul, $penulis, $tahun, $stok);
        setFlash('success', 'Data buku berhasil diperbarui.');
        redirect('index.php');
    }
}

require_once __DIR__ . '/includes/Header.php';
?>

<h2>Edit Data Buku</h2>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Judul Buku</label><br>
    <input type="text" name="judul" value="<?= e($buku['judul']) ?>" required>
    <br><br>

    <label>Penulis</label><br>
    <input type="text" name="penulis" value="<?= e($buku['penulis']) ?>" required>
    <br><br>

    <label>Tahun</label><br>
    <input type="number" name="tahun" value="<?= e((string) $buku['tahun']) ?>" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" min="0" value="<?= e((string) $buku['stok']) ?>" required>
    <br><br>

    <button type="submit">Simpan Perubahan</button>
    <a href="index.php">Kembali</a>
</form>

</main>
</body>
</html>