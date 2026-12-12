<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');

    if ($nama !== '') {
        setcookie('nama_pengunjung', $nama, time() + (30 * 24 * 60 * 60), '/');

        header("Location: sapaan.php");
        exit();
    }
}

$namaPengunjung = $_COOKIE['nama_pengunjung'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sapaan Pengunjung</title>
</head>
<body>

    <h2>Sapaan Pengunjung</h2>

    <?php if ($namaPengunjung !== ''): ?>

        <p>
            Selamat datang kembali,
            <?php echo htmlspecialchars($namaPengunjung, ENT_QUOTES, 'UTF-8'); ?>
        </p>

    <?php else: ?>

        <form method="post">
            <label>Masukkan nama:</label>
            <input type="text" name="nama" required>

            <button type="submit">Simpan Nama</button>
        </form>

    <?php endif; ?>

</body>
</html>