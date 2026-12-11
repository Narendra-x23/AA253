<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] !== "viewer") {
    die("Akses ditolak!");
}

echo "Selamat datang, Viewer " . $_SESSION['user'];
?>