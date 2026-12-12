<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "editor") {
    die("Akses ditolak!");
}

echo "Selamat datang, Editor " . $_SESSION['user'];
?>