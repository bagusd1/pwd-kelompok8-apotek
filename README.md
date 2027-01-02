# Sistem Informasi Apotek (Kelompok 8)

Aplikasi web berbasis **PHP Native** dan **MySQL** untuk mengelola data master obat serta transaksi kasir apotek. Proyek ini dibuat sebagai tugas akhir (UAS) mata kuliah Pemrograman Web Dasar.

---

## Anggota Kelompok & Pembagian Tugas

| Nama | NIM | Peran & Pembagian Tugas |
| :--- | :--- | :--- |
| **Bagus Daffa Albany** | 250102100 | Setup Repo & Database, Auth/Session, Layout Dashboard |
| **Dwi Nuha Aulia Zahra** | 250202102 | Modul CRUD & Pencarian Data Master Obat (`obat/`) |
| **Nayla Afifah Aprilia** | 250302118 | Modul Kasir Multi-Item, Pengurangan Stok Otomatis, Riwayat Transaksi, & Cetak Struk (`transaksi/`, `validasi.js`) |

---

## Fitur Utama Aplikasi

* **Autentikasi Login & Proteksi Session:** Menggunakan `password_hash`, `password_verify`, dan *prepared statement* untuk keamanan login.
* **Dashboard Ringkasan:** Menampilkan statistik Total Jenis Obat dan Transaksi Hari Ini secara *real-time*.
* **CRUD Data Master Obat:** Tambah, lihat, edit, dan hapus data obat dilengkapi pencarian berdasarkan nama/satuan serta konfirmasi hapus menggunakan JavaScript.
* **Kasir Multi-Item:** Input banyak item obat dalam satu transaksi, hitung subtotal dan total otomatis, validasi batas stok, serta pengurangan stok otomatis di database.
* **Riwayat Transaksi & Cetak Struk:** Menampilkan daftar riwayat transaksi dengan filter rentang tanggal, detail nota menggunakan query `JOIN`, dan fitur cetak struk (`window.print()`).

---

## Cara Instalasi & Menjalankan

1. **Clone atau salin folder** proyek ke direktori web server lokal:
   * Laragon: `C:\laragon\www\pwd-kelompok8-apotek`
   * XAMPP: `C:\xampp\htdocs\pwd-kelompok8-apotek`
2. **Nyalakan Apache & MySQL** di Laragon/XAMPP, lalu buka **phpMyAdmin** dan buat database baru bernama **`db_apotek`**.
3. **Import file database** dari `database/db_apotek.sql` ke dalam database `db_apotek`.
4. **Cek konfigurasi koneksi** di file `config/koneksi.php` agar sesuai dengan environment lokal:
   * Host: `localhost`
   * User: `root`
   * Password: `""` (kosongkan jika menggunakan default Laragon/XAMPP)
5. **Jalankan di browser** dengan membuka alamat:
   ```text
   http://localhost/pwd-kelompok8-apotek/
   ```
6. **Login** dengan akun default (Username: admin, Password: admin123)