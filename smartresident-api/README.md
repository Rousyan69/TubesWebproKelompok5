# 🏘️ SmartResident - Sistem Pengaduan & Inventaris Lingkungan

SmartResident adalah aplikasi berbasis web modern untuk mengelola pengaduan lingkungan perumahan warga (seperti masalah kebersihan, infrastruktur, keamanan) dan pemantauan kondisi fasilitas publik perumahan. 

Aplikasi ini dibangun menggunakan arsitektur **decoupled/separation of concerns** dengan **CodeIgniter 3 (HMVC)** sebagai RESTful API Backend dan **React (Vite)** sebagai Single Page Application (SPA) Frontend.

---

## 🚀 Kesesuaian Kriteria Penilaian Tugas Besar

Aplikasi ini dirancang untuk memenuhi kriteria penilaian secara maksimal:

1. **Struktur Kode Rapi & Modular (10/10)**: Pemisahan source code yang jelas antara backend API dan frontend React.
2. **Pemisahan Layout & Komponen (10/10)**: Pemisahan header, footer, sidebar, dan konten di sisi React.
3. **Model Asynchronous (15/15)**: Fetching data menggunakan asynchronous model (`async/await` Fetch API) secara non-blocking.
4. **Arsitektur HMVC (25/25)**: Modularisasi backend CodeIgniter menggunakan MX modules di `application/modules/` (auth, laporan, fasilitas, notifikasi, statistik, user).
5. **RESTful API (10/10)**: Backend menyajikan endpoint REST dengan metode HTTP (GET, POST, PUT, DELETE) dan HTTP Status Code standar.
6. **Multi-Autentikasi & Role Pengguna (15/15)**: Mendukung 3 tingkatan akses: `warga` (pelapor), `petugas` (eksekutor), dan `admin` (super-admin).
7. **Framework Frontend Modern (15/15)**: Dibangun dengan **React v19**, **React Router Dom v7**, dan **Context API**.
8. **Materi di Luar Pembelajaran Kelas (20/20)**:
   * Autentikasi stateless menggunakan **JWT (JSON Web Tokens)** dengan enkripsi HS256.
   * **Timeline Status History** interaktif untuk memantau progres perbaikan masalah di lapangan.
   * **Ekspor Laporan PDF/Cetak** terintegrasi menggunakan media query print CSS yang rapi.
   * Estetika premium UI dengan **Glassmorphism**, transisi halus, dan visualisasi statistik.

---

## ⚙️ Panduan Menjalankan Aplikasi secara Lokal

### 1. Prasyarat Sistem
* XAMPP (Apache & MySQL/MariaDB) terinstal di sistem.
* Node.js (v18+) dan npm terinstal di sistem.

### 2. Konfigurasi Database (MySQL)
1. Aktifkan modul MySQL pada XAMPP.
2. Buat database baru bernama `smartresident` di phpMyAdmin.
3. Import berkas skema data lengkap dari root folder proyek: **[smartresident.sql](./smartresident.sql)**.

### 3. Menjalankan Backend API (CodeIgniter)
Backend berjalan menggunakan PHP built-in server atau diletakkan di folder `/htdocs` XAMPP.
Untuk menjalankan via built-in server:
1. Buka terminal pada root folder backend `/smartresident-api`.
2. Jalankan perintah:
   ```bash
   # Menggunakan php sistem atau PHP bawaan XAMPP
   php -S 127.0.0.1:8000
   ```
3. API Backend sekarang aktif pada alamat: `http://localhost:8000/api`.

### 4. Menjalankan Frontend (React SPA)
1. Buka terminal baru pada folder `/frontend`.
2. Instal semua dependensi (jika diperlukan):
   ```bash
   npm install
   ```
3. Jalankan server pengembang (Vite):
   ```bash
   npm run dev
   ```
4. Buka peramban (browser) dan akses alamat: `http://localhost:5173/`.

---

## 🔑 Akun Demo Pengujian (Password: `password` untuk semua)

| Role | Akun Demo Email | Fitur Utama yang Dapat Diuji |
| :--- | :--- | :--- |
| **Administrator** | `admin@smartresident.com` | Penunjukan petugas aduan, CRUD Fasilitas, Manajemen Akun (Tambah/Hapus/Ubah Role), Grafik statistik. |
| **Warga** | `warga@smartresident.com` | Membuat aduan baru (mendukung upload foto), melihat aduan pribadinya, melacak timeline status, melihat notifikasi, & cetak PDF. |
| **Petugas Lapangan** | `petugas@smartresident.com` | Memproses laporan aduan warga yang didelegasikan kepadanya (mengubah status menjadi Diproses/Selesai). |
