# Vaganza Village

![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-green)

Proyek sederhana berbasis PHP yang menampilkan listing properti perumahan "Vaganza Village" di Lampung, Indonesia. Aplikasi ini menggunakan PHP murni, MySQL, dan Bootstrap untuk antarmuka. Fitur utamanya meliputi pemrosesan data, pengurutan harga, serta formulir kontak yang terintegrasi dengan WhatsApp.

## Screenshots
![homepage](image.png)

## 📁 Struktur Proyek

```
cekc.php          # skrip contoh sorting (demo)
connect.php       # koneksi database
form.php          # formulir pemesanan/kontak
index.php         # halaman utama beserta daftar dan filter produk
sorting.php       # implementasi bubble sort dan fungsi pendukung
style.css         # kustom UI
img/              # folder gambar untuk listing
``` 

## 🚀 Fitur Utama

- Menampilkan tipe rumah yang tersimpan di tabel MySQL `rumah`.
- Menyortir daftar berdasarkan harga memakai algoritma bubble sort.
- Filter dan lihat detail rumah per item.
- Menangkap data calon pembeli melalui `form.php` dengan AJAX ke tabel `transaksi`.
- Formulir kontak di beranda yang mengarah ke chat WhatsApp.
- Tampilan responsif berkat Bootstrap 5.


1. **Lingkungan**: PHP (dites dengan XAMPP di Windows), MySQL.
2. **Database**: Buat database bernama `vaganza`.
   ```sql
   CREATE DATABASE vaganza;
   USE vaganza;
   
   CREATE TABLE rumah (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nama VARCHAR(100),
     gambar VARCHAR(255),
     luas_tanah VARCHAR(50),
     luas_bangunan VARCHAR(50),
     unit INT,
     lantai INT,
     kamar_tidur INT,
     kamar_mandi INT,
     carport INT,
     kitchen VARCHAR(50),
     harga DECIMAL(15,2)
   );

   CREATE TABLE transaksi (
     id INT AUTO_INCREMENT PRIMARY KEY,
     nama_pembeli VARCHAR(100),
     telepon VARCHAR(20),
     pesan TEXT,
     id_rumah INT,
     created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );
   ```
3. **Isi data**: Tambahkan data contoh pada tabel `rumah` dan letakkan file gambar terkait di folder `img/`.
4. **Konfigurasi koneksi**: Sesuaikan `connect.php` jika kredensial MySQL Anda berbeda.
5. **Menjalankan aplikasi**: Letakkan folder pada root web server (`htdocs/vaganza` untuk XAMPP) lalu akses `http://localhost/vaganza/`.



## 📝 Catatan

- `cekc.php` hanya berisi demo bubble sort dan tidak digunakan pada halaman utama.
- Tidak ada sistem autentikasi; proyek ini dimaksudkan sebagai contoh/landing page.

## 📦 Lisensi

Proyek ini dibuat sebagai latihan/portfolio. Untuk memudahkan penggunaan kembali, konten dirilis di bawah lisensi **MIT**.

```text
MIT License

Copyright (c) 2023 iskariot

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---