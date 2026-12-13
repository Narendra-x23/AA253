LATIHAN 4 – RANCANG ENDPOINT REST API

1. Struktur Database

Rancangan REST API ini menggunakan database "perpustakaan_db" yang sudah tersedia, dengan tiga tabel utama sebagai berikut.

Tabel buku

- "id"
- "judul"
- "penulis"
- "tahun"
- "stok"

Tabel anggota

- "id"
- "nama"
- "email"
- "tgl_daftar"

Tabel peminjaman

- "id"
- "anggota_id"
- "buku_id"
- "tgl_peminjaman"

2. Rancangan Endpoint Tabel Buku

Method| URL| Action
GET| "/api/buku.php"| Menampilkan semua data buku
GET| "/api/buku.php?id=1"| Menampilkan detail buku berdasarkan ID
POST| "/api/buku.php"| Menambahkan data buku baru
PUT| "/api/buku.php?id=1"| Mengubah data buku berdasarkan ID
DELETE| "/api/buku.php?id=1"| Menghapus data buku berdasarkan ID

3. Rancangan Endpoint Tabel Anggota

Method| URL| Action
GET| "/api/anggota.php"| Menampilkan semua data anggota
GET| "/api/anggota.php?id=1"| Menampilkan detail anggota berdasarkan ID
POST| "/api/anggota.php"| Menambahkan data anggota baru
PUT| "/api/anggota.php?id=1"| Mengubah data anggota berdasarkan ID
DELETE| "/api/anggota.php?id=1"| Menghapus data anggota berdasarkan ID

4. Rancangan Endpoint Tabel Peminjaman

Method| URL| Action
GET| "/api/peminjaman.php"| Menampilkan semua data peminjaman
GET| "/api/peminjaman.php?id=1"| Menampilkan detail peminjaman berdasarkan ID
POST| "/api/peminjaman.php"| Menambahkan data peminjaman baru
PUT| "/api/peminjaman.php?id=1"| Mengubah data peminjaman berdasarkan ID
DELETE| "/api/peminjaman.php?id=1"| Menghapus data peminjaman berdasarkan ID

5. Endpoint Tambahan

Untuk melihat riwayat peminjaman berdasarkan anggota tertentu, digunakan endpoint berikut.

Method| URL| Action
GET| "/api/peminjaman.php?anggota_id=1"| Menampilkan riwayat peminjaman berdasarkan ID anggota

Kesimpulan

Rancangan REST API menggunakan tiga resource utama, yaitu buku, anggota, dan peminjaman. Setiap resource memiliki endpoint untuk menampilkan, menambahkan, mengubah, dan menghapus data. Selain itu, terdapat endpoint tambahan untuk menampilkan riwayat peminjaman berdasarkan ID anggota.

Rancangan ini menggunakan struktur tabel yang sudah tersedia pada database "perpustakaan_db".