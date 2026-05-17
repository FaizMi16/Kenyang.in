# Kenyang.in - Aplikasi Pemesanan Makanan Online

Kenyang.in adalah aplikasi berbasis web (Sistem Informasi) yang dirancang untuk mempermudah proses pemesanan makanan oleh pelanggan, serta membantu pihak manajemen (Admin dan Staff) dalam mengelola stok produk dan memantau laporan transaksi secara real-time.

---

## 📺 Video Demo Aplikasi
Berikut adalah video demonstrasi penggunaan aplikasi Kenyang.in dari sisi pelanggan, admin, hingga staff:

[![Tonton Video Demo](https://img.shields.io/badge/YouTube-Watch%20Demo-red?style=for-the-badge&logo=youtube)](https://youtu.be/kyoimOkdXwc?si=t0HRpeliF2kx85tF)
*> Catatan: Silakan klik tombol di atas untuk melihat cara kerja aplikasi di YouTube.*

---

## 🚀 Fitur Utama

Aplikasi ini memiliki 3 hak akses dengan fungsi yang berbeda-beda:

### 1. Halaman Pelanggan (Halaman Depan)
* **Beranda (Home):** Banner selamat datang yang informatif.
* **Daftar Menu:** Menampilkan nama makanan, gambar, harga, dan sisa stok porsi.
* **Fitur Stok Otomatis:** Tombol "Pesan Sekarang" akan otomatis berubah menjadi "Habis" (disabled) jika stok produk di database bernilai 0.
* **Keranjang Belanja:** Menyimpan pesanan sementara, menambah jumlah, dan menghapus item pesanan.
* **Checkout:** Menyimpan transaksi ke database dan otomatis memotong stok produk yang dibeli.

### 2. Halaman Admin
* **Fitur Keamanan Login:** Validasi ganda menggunakan Username, Password, dan kode angka **Captcha**.
* **Dashboard Admin:** Panel kendali khusus untuk mengelola restoran.
* **Manajemen Produk (CRUD):** Tambah, lihat, edit, dan hapus menu makanan beserta upload/ganti file gambar.
* **Manajemen Staf (CRUD):** Tambah, lihat, edit, dan hapus data akun karyawan (Admin/Staff).

### 3. Halaman Staff
* **Transaksi Keluar:** Memantau daftar pesanan, nama pelanggan, tanggal order, dan total bayar yang masuk dari pelanggan.
* **Detail Transaksi Keluar:** Melihat rincian item apa saja yang dibeli oleh pelanggan tertentu beserta subtotalnya menggunakan relasi database (`JOIN`).
* **Transaksi Masuk:** Mencatat atau memantau pasokan stok produk yang masuk ke restoran.

---

## 🛠️ Teknologi yang Digunakan (Tech Stack)

* **Bahasa Pemrograman:** PHP (Native)
* **Database:** MySQL / MediaDB
* **Desain Tampilan:** Bootstrap 5 & Bootstrap Icons (Gaya navigasi, kartu menu, dan tombol modern)
* **Server Lokal:** XAMPP (Apache & MySQL)

---

## 💻 Cara Instalasi & Menjalankan Aplikasi

1. **Download atau Clone Proyek:**
   Download seluruh folder ini dan letakkan di dalam direktori server lokal Anda (misal: `C:/xampp/htdocs/kenyang.in/`).

2. **Siapkan Database:**
   * Aktifkan **Apache** dan **MySQL** pada XAMPP Control Panel.
   * Buka browser lalu akses `http://localhost/phpmyadmin/`.
   * Buat database baru dengan nama `db_kenyangin`.
   * Pilih database tersebut, klik menu **Import**, lalu pilih file `db_kenyangin.sql` yang ada di dalam folder proyek ini, kemudian klik **Go/Import**.

3. **Jalankan Aplikasi:**
   * Untuk halaman depan pelanggan, buka browser dan akses: `http://localhost/kenyang.in/`
   * Untuk masuk ke panel admin/staff, akses: `http://localhost/kenyang.in/admin/login.php`

---

## 🔑 Akun Login Default (Untuk Pengujian)

* **Akun Admin:** * Username: `admin`  
  * Password: `admin123`  
* **Akun Staff:** * Username: `staff`  
  * Password: `123456`  

---

## ✒️ Tim Pengembang & Pembagian Tugas (Authors)

Proyek **Kenyang.in** ini dikembangkan secara berkelompok oleh:

1. **Faiz Muzakki Irsyad** (Ketua / Full-Stack Developer)
   * **Kontribusi:** Merancang seluruh arsitektur sistem, membuat basis data awal, menyusun kerangka utama halaman pelanggan (Beranda, Produk, Keranjang, Checkout), mengintegrasikan sistem login, serta melakukan finalisasi kode agar semua fitur terhubung tanpa error.

2. **Mohammad Satria Dinilhaq** (Backend Developer)
   * **Kontribusi:** Membangun dan mengembangkan seluruh fitur pada Panel Admin (CRUD Produk beserta sistem manajemen upload gambar, CRUD Staf, serta implementasi fitur keamanan Captcha pada halaman login).

* **Tahun Proyek:** 2026
* **Status:** Selesai & Siap Diuji
