LATIHAN 1 – KONSEP WEB SERVICE DAN API

1. Perbedaan Web Service dan API

Web Service adalah metode komunikasi antara dua aplikasi yang berbeda perangkat, lokasi, atau bahasa pemrograman. Komunikasi ini memungkinkan kedua aplikasi bertukar data melalui protokol standar seperti HTTP dengan format JSON atau XML.

Sedangkan API (Application Programming Interface) adalah aturan dan antarmuka yang memungkinkan aplikasi saling meminta data. Klien tidak mengakses basis data secara langsung, tetapi melalui API.

Jadi, Web Service merupakan metode komunikasi antara aplikasi melalui jaringan, sedangkan API merupakan aturan dan antarmuka yang menjadi penghubung agar aplikasi dapat saling meminta dan menggunakan data.

2. Tiga Contoh API yang Digunakan Sehari-hari

1. API Cuaca (OpenWeatherMap)
   
   OpenWeatherMap merupakan layanan API yang menyediakan informasi cuaca. Contohnya, ketika seseorang membuka aplikasi cuaca, aplikasi tersebut meminta data dari OpenWeatherMap untuk menampilkan suhu, kelembapan, kondisi cuaca, dan perkiraan hujan berdasarkan lokasi pengguna.

2. API Peta (Google Maps API)
   
   Google Maps API digunakan untuk menghubungkan aplikasi dengan layanan peta. Contohnya, pada aplikasi pemesanan makanan atau transportasi online, API ini dapat digunakan untuk menampilkan lokasi pengguna, lokasi tujuan, serta petunjuk arah perjalanan.

3. API Pembayaran (PayPal API)
   
   PayPal API digunakan untuk menghubungkan aplikasi atau toko online dengan layanan pembayaran PayPal. Contohnya, ketika seseorang membeli barang di toko online, pengguna dapat memilih PayPal sebagai metode pembayaran. Aplikasi kemudian menggunakan API untuk memproses pembayaran dan menerima informasi mengenai status transaksi.

3. Alur Aplikasi Mobile Toko Online yang Mengambil Data Produk dari Server

Alur proses pengambilan data produk pada aplikasi mobile toko online adalah sebagai berikut:

1. Pengguna membuka aplikasi mobile toko online.
2. Aplikasi mobile mengirimkan request melalui API untuk meminta data produk.
3. REST API menerima request dari aplikasi.
4. Server mengambil data produk dari basis data MySQL.
5. Server mengirimkan data produk kembali melalui API dalam format JSON.
6. Aplikasi mobile menerima response dan menampilkan data produk kepada pengguna.

Diagram Alur:

+------------------------+
| Pengguna               |
| Membuka Aplikasi       |
| Toko Online            |
+------------------------+
            |
            v
+------------------------+
| Aplikasi Mobile        |
| Mengirim Request       |
+------------------------+
            |
            v
+------------------------+
| REST API               |
| Menerima Request       |
+------------------------+
            |
            v
+------------------------+
| Server PHP             |
| Memproses Request      |
+------------------------+
            |
            v
+------------------------+
| Basis Data MySQL       |
| Menyimpan Data Produk  |
+------------------------+
            |
            v
+------------------------+
| Server Mengirim        |
| Response JSON          |
+------------------------+
            |
            v
+------------------------+
| Aplikasi Mobile        |
| Menampilkan Data Produk|
+------------------------+
            |
            v
+------------------------+
| Pengguna Melihat       |
| Daftar Produk          |
+------------------------+

4. Kapan Memilih REST dan Kapan SOAP?

REST dipilih ketika membuat aplikasi web dan mobile modern karena lebih sederhana, ringan, dan memiliki performa yang lebih baik. REST dapat menggunakan format data JSON, XML, maupun teks serta menggunakan protokol HTTP.

SOAP dipilih ketika digunakan pada sistem enterprise formal. SOAP menggunakan format XML saja dan memiliki kompleksitas lebih tinggi karena menggunakan WSDL. SOAP juga dapat menggunakan beberapa protokol, seperti HTTP dan SMTP.

Jadi, REST lebih cocok untuk pengembangan aplikasi web dan mobile modern, sedangkan SOAP lebih cocok untuk sistem enterprise formal.