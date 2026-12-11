<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "admin") {
    die("Akses ditolak!");
}

echo "Selamat datang, Admin " . $_SESSION['user'];
?>