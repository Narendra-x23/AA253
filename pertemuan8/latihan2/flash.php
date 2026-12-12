<?php
session_start();

// Simulasi login gagal
if (isset($_POST["login"])) {
    $_SESSION["flash"] = "Login gagal! Username atau password salah.";

    header("Location: flash.php");
    exit;
}

// Mengambil pesan flash
$pesan = $_SESSION["flash"] ?? null;

// Menghapus pesan setelah diambil
unset($_SESSION["flash"]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flash Message</title>
</head>
<body>

    <h1>Login</h1>

    <?php if ($pesan) { ?>
        <p><?php echo $pesan; ?></p>
    <?php } ?>

    <form method="post">
        <button type="submit" name="login">
            Login
        </button>
    </form>

</body>
</html>