# KreditApp

KreditApp adalah aplikasi berbasis web untuk mengelola data nasabah dan melakukan penilaian kelayakan kredit. Sistem ini dirancang untuk digunakan oleh bagian kredit pada perusahaan pembiayaan atau koperasi simpan pinjam.

---

## Fitur Utama
- Login sistem & validasi sesi
- Dashboard informasi penilaian
- Manajemen data nasabah (CRUD)
- Manajemen penilaian kredit (CRUD)
- Perhitungan skor & keputusan kelayakan kredit
- Tampilan responsif (mobile friendly + navbar hamburger)
- Urutan data penilaian berdasarkan ID terkecil → terbesar

---

## Teknologi
- PHP Native
- MySQL / MariaDB
- Bootstrap 5 + Font Awesome
- CSS Custom untuk responsivitas tambahan

---

## Cara Menjalankan Aplikasi
1. Letakkan project di dalam folder server (misal: `htdocs` untuk XAMPP)
2. Buat database bernama `kredit_app` di phpMyAdmin
3. Import file SQL ke database tersebut
4. Sesuaikan pengaturan koneksi database pada file `functions.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'kredit_app');
   define('DB_USER', 'root');
   define('DB_PASS', '');
5. Jalankan aplikasi melalui browser:
   http://localhost/kreditapp/login.php

## Login Default
Username : admin
Password : admin123

## Alur Aplikasi

1. Pengguna login terlebih dahulu

2. Mengelola data nasabah pada menu Nasabah

3. Membuat penilaian pada menu Penilaian

4. Sistem menentukan Layak / Tidak Layak berdasarkan skor

5. Data dapat dilihat kembali melalui halaman detail

## Tujuan Pengembangan

Membantu proses penilaian kredit menjadi:

1. Lebih cepat

2. Lebih terstruktur

3. Mengurangi kesalahan manual

4. Mudah dipahami oleh analis kredit

## Lisensi & Pengembangan

Aplikasi ini bersifat bebas digunakan untuk pembelajaran atau pengembangan internal perusahaan.


![alt text](<image/Halaman Nasabah.png>) 

![alt text](<image/Halaman Login.png>) 

![alt text](<image/Halaman Dashboard.png>)