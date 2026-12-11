<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] === "admin") {
    header("Location: admin.php");
    exit();
} elseif ($_SESSION['role'] === "editor") {
    header("Location: editor.php");
    exit();
} elseif ($_SESSION['role'] === "viewer") {
    header("Location: beranda.php");
    exit();
} else {
    echo "Role tidak dikenal";
}
?>