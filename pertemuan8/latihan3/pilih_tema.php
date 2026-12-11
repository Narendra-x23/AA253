<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tema = $_POST['tema'] ?? '';

    if ($tema === 'terang' || $tema === 'gelap') {
        setcookie('tema', $tema, time() + (30 * 24 * 60 * 60), '/');

        header("Location: halaman.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pilih Tema</title>
</head>
<body>

    <h2>Pilih Tema</h2>

    <form method="post">
        <label>
            <input type="radio" name="tema" value="terang" required>
            Tema Terang
        </label>

        <br><br>

        <label>
            <input type="radio" name="tema" value="gelap">
            Tema Gelap
        </label>

        <br><br>

        <button type="submit">Simpan Tema</button>
    </form>

</body>
</html>