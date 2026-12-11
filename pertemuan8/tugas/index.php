<?php
require_once __DIR__ . '/auth.php';
requireLogin();

require_once __DIR__ . '/class/Buku.php';

$bukuModel = new Buku();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    requireRole(['admin']);

    $hapusId = filter_var($_POST['hapus_id'], FILTER_VALIDATE_INT);

    if ($hapusId && $hapusId > 0) {
        $bukuModel->hapus($hapusId);
        setFlash('success', 'Data buku berhasil dihapus.');
    }

    redirect('index.php');
}

$keyword = trim($_GET['cari'] ?? '');
$dataBuku = $bukuModel->getAll($keyword);

$flash = getFlash('success');

require_once __DIR__ . '/includes/Header.php';
?>

<h2>Data Buku Perpustakaan</h2>

<?php if ($flash): ?>
    <p><?= e($flash) ?></p>
<?php endif; ?>

<form method="GET">
    <input type="text" name="cari" placeholder="Cari judul atau penulis..."
           value="<?= e($keyword) ?>">
    <button type="submit">Cari</button>
    <a href="index.php">Reset</a>
</form>

<br>

<?php if (in_array($_SESSION['role'], ['admin', 'editor'], true)): ?>
    <a href="tambah.php">Tambah Buku</a>
<?php endif; ?>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No.</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php if (empty($dataBuku)): ?>
            <tr>
                <td colspan="6">Data buku tidak ditemukan.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($dataBuku as $index => $buku): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= e($buku['judul']) ?></td>
                    <td><?= e($buku['penulis']) ?></td>
                    <td><?= e((string) $buku['tahun']) ?></td>
                    <td><?= e((string) $buku['stok']) ?></td>
                    <td>
                        <?php if (in_array($_SESSION['role'], ['admin', 'editor'], true)): ?>
                            <a href="edit.php?id=<?= (int) $buku['id'] ?>">Edit</a>
                        <?php endif; ?>

                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <form method="POST" style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                                <input type="hidden" name="hapus_id"
                                       value="<?= (int) $buku['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        <?php endif; ?>

                        <?php if ($_SESSION['role'] === 'viewer'): ?>
                            Lihat saja
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

</main>
</body>
</html>