-- LATIHAN 3 – SQL DASAR

-- Database: perpustakaan_db


-- 1. Pada perpustakaan_db: tambahkan 5 buku dengan INSERT.

INSERT INTO buku (judul, penulis, tahun, stok)
VALUES
('Pemrograman PHP', 'Andi', 2022, 5),
('Belajar MySQL', 'Budi', 2021, 3),
('Dasar Pemrograman Web', 'Citra', 2023, 7),
('Pemrograman Java', 'Dewi', 2020, 4),
('Web Programming dengan PHP', 'Eka', 2024, 6);


-- 2. Tampilkan buku terbit setelah 2020, urut judul A–Z.

SELECT *
FROM buku
WHERE tahun > 2020
ORDER BY judul ASC;


-- 3. Cari buku yang judulnya mengandung kata "PHP".

SELECT *
FROM buku
WHERE judul LIKE '%PHP%';


-- 4. Ubah stok buku ber-id 2 menjadi 10; lalu hapus buku ber-id 5.

UPDATE buku
SET stok = 10
WHERE id = 2;

DELETE FROM buku
WHERE id = 5;


-- 5. Analisis: apa yang terjadi bila UPDATE stok dijalankan tanpa WHERE?

-- Jika UPDATE stok dijalankan tanpa WHERE, maka stok semua buku di dalam tabel akan berubah.