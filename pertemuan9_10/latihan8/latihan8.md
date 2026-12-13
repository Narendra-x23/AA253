LATIHAN 8 – PENGUJIAN API MENGGUNAKAN POSTMAN DAN cURL

A. Pengujian Menggunakan Postman

Pengujian API dilakukan menggunakan aplikasi Postman untuk memastikan setiap endpoint dapat berjalan sesuai dengan fungsinya. Pengujian mencakup login, pengambilan data buku, penambahan data buku, serta pengujian akses yang tidak valid.

Collection yang digunakan bernama Pengujian API Perpustakaan.

1. Login Berhasil

- Metode: POST
- URL: "http://localhost/AA253/pertemuan9_10/latihan7/login.php"
- Body: Raw JSON berisi username dan password pengguna yang valid.
- Hasil yang diharapkan: Login berhasil dan sistem memberikan Bearer Token.
- Hasil aktual: Berhasil mendapatkan respons "200 OK" yang berisi pesan login berhasil, token, dan waktu kedaluwarsa.
- Kesimpulan: Pengujian berhasil.

2. Login Gagal

- Metode: POST
- URL: "http://localhost/AA253/pertemuan9_10/latihan7/login.php"
- Body: Raw JSON berisi username yang valid dan password yang salah.
- Hasil yang diharapkan: Sistem menolak proses login.
- Hasil aktual: Mendapatkan respons "401 Unauthorized" dengan pesan username atau password salah.
- Kesimpulan: Pengujian berhasil.

3. GET Semua Buku

- Metode: GET
- URL: "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php"
- Header: "X-API-KEY: perpustakaan123"
- Hasil yang diharapkan: Sistem menampilkan seluruh data buku dalam format JSON.
- Hasil aktual: Mendapatkan respons "200 OK" dan seluruh data buku berhasil ditampilkan.
- Kesimpulan: Pengujian berhasil.

4. GET Tanpa API Key

- Metode: GET
- URL: "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php"
- Header: Tidak menyertakan API Key.
- Hasil yang diharapkan: Sistem menolak permintaan karena API Key tidak disertakan.
- Hasil aktual: Mendapatkan respons "401 Unauthorized" dengan pesan API Key tidak valid.
- Kesimpulan: Pengujian berhasil.

5. GET Buku Berdasarkan ID

- Metode: GET
- URL: "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php?id=1"
- Header: "X-API-KEY: perpustakaan123"
- Hasil yang diharapkan: Sistem menampilkan data buku dengan ID 1.
- Hasil aktual: Mendapatkan respons "200 OK" dan data buku dengan ID 1 berhasil ditampilkan.
- Kesimpulan: Pengujian berhasil.

6. GET Buku Tidak Ditemukan

- Metode: GET
- URL: "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php?id=999"
- Header: "X-API-KEY: perpustakaan123"
- Hasil yang diharapkan: Sistem memberikan respons bahwa data buku tidak ditemukan.
- Hasil aktual: Mendapatkan respons "404 Not Found" dengan pesan "Data buku tidak ditemukan".
- Kesimpulan: Pengujian berhasil.

7. POST Tambah Buku

- Metode: POST
- URL: "http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php"
- Header: Authorization menggunakan Bearer Token dan Content-Type "application/json".
- Body: Raw JSON.

Data yang dikirim:

{
    "judul": "Belajar API Perpustakaan",
    "penulis": "Agung Surya Narendra",
    "tahun": 2026,
    "stok": 10
}

- Hasil yang diharapkan: Data buku berhasil ditambahkan ke database.
- Hasil aktual: Mendapatkan respons "201 Created". Data buku berhasil ditambahkan dengan ID 11.
- Kesimpulan: Pengujian berhasil.

8. POST Tanpa Bearer Token

- Metode: POST
- URL: "http://localhost/AA253/pertemuan9_10/latihan6/latihan6.php"
- Header: Tidak menyertakan Authorization Bearer Token.
- Body: Raw JSON kosong.
- Hasil yang diharapkan: Sistem menolak permintaan karena Bearer Token tidak disertakan.
- Hasil aktual: Mendapatkan respons "401 Unauthorized" dengan pesan "Bearer Token wajib disertakan".
- Kesimpulan: Pengujian berhasil.

---

B. Pengujian Menggunakan cURL

Selain Postman, pengujian API juga dilakukan menggunakan cURL melalui Windows PowerShell. Pengujian ini bertujuan untuk memastikan API dapat menerima permintaan melalui perintah terminal.

1. GET Semua Buku

Perintah yang digunakan:

curl.exe -i "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php" -H "X-API-KEY: perpustakaan123"

Hasil pengujian:

- Mendapatkan status "200 OK".
- Seluruh data buku berhasil ditampilkan dalam format JSON.
- Data buku dengan ID 11 juga berhasil ditampilkan.

Kesimpulan: Pengujian berhasil.

2. GET Buku Tidak Ditemukan

Perintah yang digunakan:

curl.exe -i "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php?id=999" -H "X-API-KEY: perpustakaan123"

Hasil pengujian:

- Mendapatkan status "404 Not Found".
- Sistem menampilkan pesan "Data buku tidak ditemukan".

Kesimpulan: Pengujian berhasil.

3. GET Tanpa API Key

Perintah yang digunakan:

curl.exe -i "http://localhost/AA253/pertemuan9_10/latihan5/latihan5.php"

Hasil pengujian:

- Mendapatkan status "401 Unauthorized".
- Sistem menampilkan pesan "API Key tidak valid".

Kesimpulan: Pengujian berhasil.

---

C. Tabel Hasil Pengujian

No.| Skenario Pengujian| Hasil yang Diharapkan| Hasil Aktual
1| Login Berhasil| Login berhasil dan token diberikan| 200 OK – Berhasil
2| Login Gagal| Login ditolak| 401 Unauthorized – Berhasil
3| GET Semua Buku| Seluruh data buku ditampilkan| 200 OK – Berhasil
4| GET Tanpa API Key| Akses ditolak| 401 Unauthorized – Berhasil
5| GET Buku Berdasarkan ID| Data buku dengan ID 1 ditampilkan| 200 OK – Berhasil
6| GET Buku Tidak Ditemukan| Data tidak ditemukan| 404 Not Found – Berhasil
7| POST Tambah Buku| Data buku berhasil ditambahkan| 201 Created – Berhasil
8| POST Tanpa Bearer Token| Permintaan ditolak| 401 Unauthorized – Berhasil
9| cURL GET Semua Buku| Seluruh data buku ditampilkan| 200 OK – Berhasil
10| cURL GET Buku Tidak Ditemukan| Data tidak ditemukan| 404 Not Found – Berhasil
11| cURL GET Tanpa API Key| Akses ditolak| 401 Unauthorized – Berhasil

---

D. Kesimpulan

Berdasarkan pengujian yang telah dilakukan, API Perpustakaan berhasil diuji menggunakan Postman dan cURL.

Sebanyak 8 pengujian menggunakan Postman dan 3 pengujian menggunakan cURL telah dijalankan sesuai dengan skenario yang ditentukan. Setiap pengujian memberikan status HTTP dan respons JSON sesuai dengan hasil yang diharapkan.

Pengujian ini menunjukkan bahwa API dapat menjalankan proses login, mengambil data buku, menambahkan data buku, serta melakukan pemeriksaan API Key dan Bearer Token untuk membatasi akses.

Dengan demikian, pengujian API menggunakan Postman dan cURL telah berhasil dilakukan.