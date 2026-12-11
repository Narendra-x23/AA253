<?php
require_once __DIR__ . '/auth.php';
requireRole(['admin', 'editor']);

require_once __DIR__ . '/class/Buku.php';

$bukuModel = new Buku();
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
        $bukuModel->tambah($judul, $penulis, $tahun, $stok);
        setFlash('success', 'Data buku berhasil ditambahkan.');
        redirect('index.php');
    }
}

require_once __DIR__ . '/includes/Header.php';
?>

<h2>Tambah Data Buku</h2>

<?php if ($error !== ''): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Judul Buku</label><br>
    <input type="text" name="judul" required>
    <br><br>

    <label>Penulis</label><br>
    <input type="text" name="penulis" required>
    <br><br>

    <label>Tahun</label><br>
    <input type="number" name="tahun" min="1" required>
    <br><br>

    <label>Stok</label><br>
    <input type="number" name="stok" min="0" required>
    <br><br>

    <button type="submit">Simpan Buku</button>
    <a href="index.php">Kembali</a>
</form>

</main>
</body>
</html>