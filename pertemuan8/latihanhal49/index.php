<?php
$pesan = '';
$jumlah_login = $_COOKIE['login_count'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['user'] ?? '';
    $password = $_POST['pass'] ?? '';

    if ($username === 'admin' && $password === '123') {

        $jumlah_login++;

        setcookie('login_count', $jumlah_login, time() + (86400 * 30));

        $pesan = 'Login berhasil!';
    } else {
        $pesan = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan 7 - Login Counter</title>
</head>
<body>

    <h2>Login Counter Menggunakan Cookie</h2>

    <?php
    if ($pesan !== '') {
        echo '<p>' . htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') . '</p>';
    }

    if ($pesan === 'Login berhasil!') {
        echo '<p>Jumlah login: ' . $jumlah_login . '</p>';
    }
    ?>

    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="user">
        <br><br>

        <label>Password:</label>
        <input type="password" name="pass">
        <br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>