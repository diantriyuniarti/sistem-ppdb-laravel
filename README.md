# 🏫 Sistem Penerimaan Peserta Didik Baru (PPDB) Online — Laravel 8 & MySQL

[![Laravel](https://img.shields.io/badge/Laravel-8.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)](https://php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Relational_DB-4479A1?logo=mysql&logoColor=white)](https://mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-4.x-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

> **Aplikasi Web Manajemen Penerimaan Peserta Didik Baru (PPDB) Sekolah Lengkap Berbasis Framework Laravel.**  
> Dikembangkan oleh **Dian Tri Yuniarti** untuk mendigitalisasi alur pendaftaran siswa baru, verifikasi berkas oleh panitia, cetak kartu bukti pendaftaran (PDF), dan rekapitulasi data pendaftar (Excel).

---

## 🌟 Fitur Utama

### 1. 👥 Portal Calon Siswa
- **Registrasi & Login Akun Siswa**: Pengisian akun menggunakan NISN dan password terenkripsi (`bcrypt`).
- **Formulir Biodata Lengkap**: Input data identitas diri, data orang tua / wali murid, dan data asal sekolah.
- **Unggah Berkas Pendukung**: Upload scan Kartu Keluarga (KK), Akta Kelahiran, dan Ijazah / SKL.
- **Cetak Bukti Pendaftaran (PDF)**: Export kartu tanda bukti pendaftaran siap cetak menggunakan pustaka `barryvdh/laravel-dompdf`.

### 2. 🛡️ Portal Administrator & Panitia PPDB
- **Dashboard Statistik Penerimaan**: Ringkasan jumlah pendaftar harian, status kelulusan, dan kuota penerimaan.
- **Manajemen & Verifikasi Berkas**: Panitia dapat meninjau kelengkapan dokumen siswa dan mengubah status verifikasi.
- **Export Data ke Excel**: Download rekapitulasi data pendaftar format `.xlsx` menggunakan `maatwebsite/excel`.
- **Manajemen Akun Panitia**: Penambahan akun panitia dan fitur ubah password admin terproteksi.
- **Notifikasi Interaktif**: Alert konfirmasi tindakan menggunakan `realrashid/sweet-alert`.

---

## 💻 Tech Stack

- **Backend Framework**: Laravel 8.x
- **Bahasa Pemrograman**: PHP 8.x
- **Basis Data**: MySQL / MariaDB (Didukung skema migrasi dan file `database/ppdb.sql`)
- **Frontend / Templating**: Blade Templates, Bootstrap, jQuery, SweetAlert
- **Pustaka Tambahan**:
  - `barryvdh/laravel-dompdf`: Cetak kartu pendaftaran PDF
  - `maatwebsite/excel`: Export rekapitulasi data siswa ke spreadsheet Excel
  - `realrashid/sweet-alert`: UI notifikasi interaktif

---

## 🏗️ Struktur Direktori

```text
sistem-ppdb-laravel/
├── app/
│   ├── Http/Controllers/       # Controller: PPDB, CalonSiswa, Biodata, Dashboard, Export
│   └── Models/                 # Model Eloquent ORM
├── database/
│   ├── migrations/             # Migrasi tabel basis data
│   ├── seeders/                # Data awal pengujian
│   └── ppdb.sql                # Dump SQL database siap impor
├── resources/
│   └── views/                  # Tampilan antarmuka Blade (Portal Siswa & Dashboard Admin)
├── routes/
│   └── web.php                 # Routing aplikasi web terproteksi middleware Auth
├── composer.json
└── README.md
```

---

## 🚀 Panduan Instalasi & Menjalankan

### 1. Prasyarat
- PHP >= 7.4 / 8.0
- Composer
- MySQL / MariaDB (XAMPP / Laragon)

### 2. Langkah Instalasi

1. **Clone repository ini:**
   ```bash
   git clone git@github.com:diantriyuniarti/sistem-ppdb-laravel.git
   cd sistem-ppdb-laravel
   ```

2. **Instal dependensi Composer:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi Database di `.env`:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_ppdb
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migrasi atau Impor Database:**
   Impor file `database/ppdb.sql` melalui phpMyAdmin ke database `db_ppdb`, atau jalankan:
   ```bash
   php artisan migrate
   ```

6. **Jalankan Aplikasi:**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui browser di `http://127.0.0.1:8000`.

---

## 👩‍💻 Pengembang

**Dian Tri Yuniarti**  
- Lulusan S1 Teknik Informatika — Universitas Pamulang (IPK: 3.65)  
- Portofolio Resmi: [diantriyuniarti.github.io](https://diantriyuniarti.github.io)  
- LinkedIn: [Dian Tri Yuniarti](https://linkedin.com/in/diantriyuniarti)  
- Email: `diantriyuniarti025@gmail.com`
