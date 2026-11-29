-- LATIHAN 2 – BASIS DATA

-- Database: perpustakaan_db


-- 1. Buat database perpustakaan_db dengan encoding utf8mb4.

CREATE DATABASE perpustakaan_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE perpustakaan_db;


-- 2. Buat tabel buku dengan kolom:
-- id (PK, auto increment), judul, penulis, tahun (INT), stok (INT, default 0).

CREATE TABLE buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150),
    penulis VARCHAR(100),
    tahun INT,
    stok INT DEFAULT 0
);


-- 3. Buat tabel anggota dengan kolom:
-- id, nama, email (UNIQUE), tgl_daftar (DATE).

CREATE TABLE anggota (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    tgl_daftar DATE
);


-- 4. Pilih tipe data yang sesuai untuk:
-- harga, nomor telepon, dan tanggal peminjaman.

-- harga → DECIMAL(10,2)
-- nomor telepon → VARCHAR(20)
-- tanggal peminjaman → DATE


-- 5. Challenge: Desain tabel peminjaman.

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    anggota_id INT,
    buku_id INT,
    tgl_peminjaman DATE
);