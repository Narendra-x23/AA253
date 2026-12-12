<?php
session_start();

require 'koneksi.php';

$stmt = $pdo->prepare(
    "SELECT * FROM users WHERE username = ?"
);

$stmt->execute([$_POST['username']]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

if ($u && password_verify($_POST['password'], $u['password'])) {
    session_regenerate_id(true);

    $_SESSION['login'] = true;
    $_SESSION['user'] = $u['username'];
    $_SESSION['role'] = $u['role'];
    $_SESSION['last_activity'] = time();
    $_SESSION['user_agent'] = hash('sha256', $_SERVER['HTTP_USER_AGENT']);

    header("Location: dashboard.php");
    exit();
}

echo "Login gagal";
?>