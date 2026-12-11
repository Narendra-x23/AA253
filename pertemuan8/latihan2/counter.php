<?php
session_start();

if (!isset($_SESSION["kunjungan"])) {
    $_SESSION["kunjungan"] = 0;
}

$_SESSION["kunjungan"]++;

if (isset($_POST["reset"])) {
    $_SESSION["kunjungan"] = 0;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Counter Kunjungan</title>
</head>
<body>

    <h2>Counter Kunjungan</h2>

    <p>Jumlah Kunjungan: <?php echo $_SESSION["kunjungan"]; ?></p>

    <form method="post">
        <button type="submit" name="reset">Reset</button>
    </form>

</body>
</html>