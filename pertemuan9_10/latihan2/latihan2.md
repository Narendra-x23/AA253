LATIHAN 2 – HTTP

1. Menampilkan Daftar Buku

- Metode HTTP: GET
- Endpoint: "/api/buku.php"
- Status sukses: 200 OK

GET digunakan untuk mengambil atau menampilkan seluruh data buku dari server.

2. Menambah Anggota Baru

- Metode HTTP: POST
- Endpoint: "/api/anggota.php"
- Status sukses: 201 Created

POST digunakan untuk menambahkan data anggota baru ke dalam basis data.

3. Mengubah Alamat Anggota ID 5

- Metode HTTP: PUT
- Endpoint: "/api/anggota.php?id=5"
- Status sukses: 200 OK

PUT digunakan untuk mengubah data anggota berdasarkan ID. Pada soal ini, data yang diubah adalah alamat anggota dengan ID 5.

4. Menghapus Peminjaman ID 12

- Metode HTTP: DELETE
- Endpoint: "/api/peminjaman.php?id=12"
- Status sukses: 200 OK

DELETE digunakan untuk menghapus data peminjaman berdasarkan ID. Pada soal ini, data yang dihapus adalah peminjaman dengan ID 12.

5. Mengakses Data Tanpa API Key

- Status HTTP: 401 Unauthorized

Status 401 Unauthorized digunakan karena klien belum memberikan API Key sebagai bukti autentikasi untuk mengakses data yang dilindungi.

Kesimpulan

Metode HTTP digunakan sesuai dengan operasi CRUD, yaitu GET untuk membaca data, POST untuk menambahkan data, PUT untuk mengubah data, dan DELETE untuk menghapus data. Sementara itu, kode status HTTP digunakan untuk menunjukkan hasil dari setiap permintaan kepada server.