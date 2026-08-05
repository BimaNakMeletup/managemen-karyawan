# StaffHub Pro - Sistem Manajemen Karyawan

[![Laravel Version](https://img.shields.io/badge/Laravel-6.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-%5E7.2%20%7C%207.4-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**StaffHub Pro** adalah aplikasi web berbasis **Laravel 6.x** untuk mengelola data karyawan perusahaan secara efisien. Aplikasi ini dibangun menggunakan arsitektur **Service-Repository Pattern** yang terstruktur, dilengkapi dengan fitur pencarian cepat Server-Side DataTables, Soft Delete & Restore, ekspor laporan Excel/PDF, serta notifikasi email otomatis.

---

## 🌟 Fitur Utama

- 🔐 **Autentikasi Pengguna**: Fitur Login, Registrasi, dan Logout aman bagi Administrator.
- 👥 **Manajemen Data Karyawan (CRUD)**:
  - **Tambah & Edit**: Input NIP, Nama, Email, Jabatan, Departemen, dan Upload Foto Karyawan.
  - **Server-side DataTables**: Pencarian, sorting, dan pemfilteran data super cepat di sisi server tanpa me-load seluruh database sekaligus.
- 🗑️ **Soft Delete & Restore (Kotak Sampah)**:
  - Data yang dihapus tidak langsung hilang dari database, melainkan dipindahkan ke tab **Sampah (Soft Delete)**.
  - Fitur **Restore** untuk memulihkan data karyawan kembali ke daftar aktif kapan saja.
- 📊 **Ekspor Laporan Data**:
  - **Export Excel / CSV**: Mengunduh data karyawan dalam format CSV kompatibel Excel dengan UTF-8 BOM.
  - **Export PDF**: Menampilkan laporan cetak PDF dengan tampilan bersih tanpa header/footer browser.
- 📧 **Notifikasi Email**: Otomatis mengirimkan email ucapan selamat datang saat karyawan baru didaftarkan.
- 🎨 **UI Modern & Responsif**: Berbasis **Limitless Admin Template** & **SweetAlert2** untuk konfirmasi aksi yang interaktif.

---

## 🛠️ Teknologi & Stack

- **Framework**: [Laravel 6.x](https://laravel.com)
- **Bahasa**: PHP ^7.2 / 7.4 / 8.0
- **Database**: MySQL / MariaDB
- **Arsitektur Code**: Service-Repository Pattern
- **Frontend / Styling**: Bootstrap 4, Limitless Admin Template, Icomoon Icons
- **Library Client-side**: jQuery, DataTables (Server-side), SweetAlert2

---

## 🚀 Panduan Instalasi & Jalankan di Komputer Baru

Ikuti petunjuk di bawah ini untuk mengkloning dan menjalankan proyek ini di komputer lokal Anda:

### 1. Prasyarat
Pastikan komputer Anda sudah terinstall:
- [Git](https://git-scm.com/)
- [PHP](https://www.php.net/) (^7.2 / 7.4 / 8.0)
- [Composer](https://getcomposer.org/)
- Database MySQL (misalnya via [XAMPP](https://www.apachefriends.org/) atau [Laragon](https://laragon.org/))

---

### 2. Langkah-Langkah Setup

#### 1️⃣ Clone Repository
```bash
git clone https://github.com/BimaNakMeletup/managemen-karyawan.git
cd managemen-karyawan
```

#### 2️⃣ Install Dependency PHP
```bash
composer install
```

#### 3️⃣ Buat & Sesuaikan File Environment (`.env`)
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` di text editor dan sesuaikan konfigurasi database MySQL Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=crud_biasa
DB_USERNAME=root
DB_PASSWORD=
```
*(Buat database baru bernama `crud_biasa` di phpMyAdmin / MySQL lokal Anda).*

#### 4️⃣ Generate Application Key
```bash
php artisan key:generate
```

#### 5️⃣ Buat Symlink Storage (Untuk File Foto)
```bash
php artisan storage:link
```

#### 6️⃣ Jalankan Migrasi & Seeder Database
```bash
php artisan migrate --seed
```

#### 7️⃣ Jalankan Local Server Laravel
```bash
php artisan serve
```

Aplikasi sudah dapat diakses melalui browser di alamat:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 📁 Struktur Kode (Service-Repository Pattern)

- `app/Model/`: Model Eloquent (`T_Karyawan.php`, `M_Departemen.php`, `User.php`).
- `app/Repositories/`: Interface & implementasi akses database (`KaryawanRepository.php`).
- `app/Services/`: Logika bisnis aplikasi (`KaryawanService.php`).
- `app/Http/Controllers/`: Controller penerima request (`KaryawanController.php`, `AuthController.php`).
- `resources/views/`: File tampilan Blade UI.

---

## 📝 Lisensi

Proyek ini dibuat untuk keperluan magang & pengembangan manajemen karyawan di bawah lisensi [MIT License](LICENSE).
