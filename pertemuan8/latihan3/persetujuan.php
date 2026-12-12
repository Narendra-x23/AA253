<?php
if (isset($_POST['setuju'])) {
    setcookie('consent', 'yes', time() + (365 * 24 * 60 * 60), '/');

    header("Location: persetujuan.php");
    exit();
}

$consent = $_COOKIE['consent'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Persetujuan Cookie</title>
</head>
<body>

    <h2>Halaman Persetujuan Cookie</h2>

    <?php if ($consent !== 'yes'): ?>

        <div style="background-color: #eeeeee; padding: 15px;">
            <p>Website ini menggunakan cookie. Apakah Anda setuju?</p>

            <form method="post">
                <button type="submit" name="setuju">Setuju</button>
            </form>
        </div>

    <?php else: ?>

        <p>Terima kasih, Anda telah menyetujui penggunaan cookie.</p>

    <?php endif; ?>

</body>
</html>