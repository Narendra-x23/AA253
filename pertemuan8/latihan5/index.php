<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();

require 'koneksi.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['user'] ?? '');
    $password = $_POST['pass'] ?? '';

    if ($username === '' || $password === '') {
        $pesan = "Username dan password harus diisi!";
    } else {

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE username = ?"
        );

        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            session_regenerate_id(true);

            $_SESSION['login'] = true;
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            $pesan = "Login berhasil!";
        } else {
            $pesan = "Login gagal!";
        }
    }
}

$nama = htmlspecialchars(
    $_GET['nama'] ?? '',
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Latihan 5 - Audit Keamanan</title>
</head>
<body>

    <h2>Login Latihan 5</h2>

    <?php
    if ($pesan !== '') {
        echo "<p>" . htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") . "</p>";

        if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
            echo "<p>Role: " . htmlspecialchars($_SESSION['role'], ENT_QUOTES, "UTF-8") . "</p>";
        }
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

    <?php
    if ($nama !== '') {
        echo "<p>Halo " . $nama . "</p>";
    }
    ?>

</body>
</html>