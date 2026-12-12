<?php
$tema = $_COOKIE['tema'] ?? 'terang';

if ($tema === 'gelap') {
    $warnaLatar = '#222222';
    $warnaTeks = '#ffffff';
} else {
    $warnaLatar = '#ffffff';
    $warnaTeks = '#000000';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    setcookie('tema', '', time() - 3600, '/');

    header("Location: pilih_tema.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Halaman Tema</title>
</head>
<body style="background-color: <?php echo $warnaLatar; ?>; color: <?php echo $warnaTeks; ?>;">

    <h2>Halaman dengan Pilihan Tema</h2>

    <p>Tema yang sedang digunakan: <?php echo htmlspecialchars($tema); ?></p>

    <form method="post">
        <button type="submit" name="reset">Reset Tema</button>
    </form>

    <br>

    <a href="pilih_tema.php" style="color: <?php echo $warnaTeks; ?>;">
        Pilih Tema Kembali
    </a>

</body>
</html>