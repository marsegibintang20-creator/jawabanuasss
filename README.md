# 📚 E-Perpus (Sistem Informasi Perpustakaan Elektronik)

E-Perpus adalah sebuah aplikasi berbasis web sederhana yang dibangun untuk mendigitalisasi sistem manajemen perpustakaan. Aplikasi ini mempermudah proses pencatatan buku, manajemen anggota, serta pelacakan sirkulasi peminjaman dan pengembalian buku secara *real-time*.

Proyek ini dikembangkan sebagai pemenuhan Tugas Mata Kuliah **Rekayasa Perangkat Lunak**.

## ✨ Fitur Utama

- **Sistem Autentikasi:** Login yang membedakan hak akses antara `Admin` dan `Anggota`.
- **Dashboard Interaktif:** Menampilkan statistik jumlah buku, kategori, anggota aktif, dan total transaksi peminjaman.
- **Manajemen Buku (CRUD):** Admin dapat menambah, mengedit, dan menghapus data koleksi buku.
- **Sistem Peminjaman:** Anggota dapat melakukan peminjaman buku dengan batasan kuota maksimum.
- **Sirkulasi Cerdas:** Stok buku otomatis berkurang saat dipinjam dan bertambah saat dikembalikan.
- **Riwayat Transaksi:** Pencatatan log historis untuk setiap aktivitas sirkulasi buku.

## 🛠️ Teknologi yang Digunakan

- **Frontend:** HTML5, CSS3, FontAwesome Icons (Internal CSS terpadu).
- **Backend:** PHP Native (Procedural).
- **Database:** MySQL / MariaDB.
- **Environment:** XAMPP / Laragon (Local), InfinityFree (Production).

## 🚀 Panduan Instalasi (Lokal)

Jika ingin menjalankan aplikasi ini di komputer lokal (localhost), ikuti langkah-langkah berikut:

1. Pastikan Anda telah menginstal web server lokal seperti **XAMPP** atau **Laragon**.
2. *Clone* repository ini atau *Download ZIP* lalu ekstrak di folder root server lokal Anda (`htdocs` untuk XAMPP, `www` untuk Laragon).
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`).
4. Buat database baru dengan nama `eperpus`.
5. *Import* file database SQL (silakan salin query SQL yang tersedia pada source code) ke dalam database tersebut.
6. Konfigurasi kredensial database pada file `koneksi.php` sesuai dengan environment lokal Anda.
7. Akses aplikasi melalui browser di `http://localhost/nama-folder-project`.

**Akun Default Administrator:**
- **Username:** `admin`
- **Password:** `admin123`

## 👥 Tim Pengembang

- **Marsegi Bintang Pamungkas

---
*STMIK Widya Utama - Hak Cipta © 2026*
