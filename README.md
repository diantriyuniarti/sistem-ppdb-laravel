# Sistem Penerimaan Peserta Didik Baru (PPDB) Online

Framework: Laravel 8 & MySQL  
Pengembang: Dian Tri Yuniarti  
Program Studi S1 Teknik Informatika, Universitas Pamulang

---

## Deskripsi Sistem

Sistem Penerimaan Peserta Didik Baru (PPDB) Online adalah aplikasi berbasis web yang dirancang untuk mendigitalisasi proses registrasi siswa baru, verifikasi dokumen administratif oleh panitia sekolah, penerbitan kartu tanda bukti pendaftaran berformat PDF, serta rekapitulasi data pendaftar ke lembar kerja Excel.

Sistem ini memisahkan hak akses antara calon siswa dan panitia sekolah menggunakan mekanisme autentikasi dan middleware Laravel.

---

## Fitur Utama

1. Modul Calon Siswa
   * Registrasi akun dan login berbasis NISN
   * Pengisian formulir biodata lengkap (data pribadi, data orang tua/wali, data asal sekolah)
   * Unggah dokumen persyaratan (Kartu Keluarga, Akta Kelahiran, SKL)
   * Cetak kartu bukti pendaftaran format PDF menggunakan library `barryvdh/laravel-dompdf`

2. Modul Administrator dan Panitia PPDB
   * Dashboard statistik jumlah pendaftar dan kuota penerimaan
   * Verifikasi kelengkapan berkas pendaftaran calon siswa
   * Ekspor rekapitulasi data pendaftar ke format Excel (.xlsx) menggunakan `maatwebsite/excel`
   * Manajemen akun panitia dan pengaturan profil sekolah

---

## Arsitektur Teknologi

* Framework: Laravel 8.x
* Bahasa Pemrograman: PHP 8.x
* Basis Data: MySQL / MariaDB (skema tabel SQL disertakan pada `database/ppdb.sql`)
* Template Engine: Laravel Blade
* Styling: Bootstrap 4, jQuery, SweetAlert

---

## Struktur Direktori

```text
sistem-ppdb-laravel/
├── app/
│   ├── Http/Controllers/       # Controller logika bisnis (PPDB, Siswa, Admin, Ekspor)
│   └── Models/                 # Model Eloquent ORM
├── database/
│   ├── migrations/             # File migrasi skema tabel
│   └── ppdb.sql                # Dump SQL database siap impor
├── resources/
│   └── views/                  # Tampilan antarmuka Blade
├── routes/
│   └── web.php                 # Definisi rute aplikasi
├── composer.json
└── README.md
```

---

## Panduan Instalasi Lokal

1. Clone repositori:
   ```bash
   git clone git@github.com:diantriyuniarti/sistem-ppdb-laravel.git
   cd sistem-ppdb-laravel
   ```

2. Instal dependensi Composer:
   ```bash
   composer install
   ```

3. Salin file environment dan generate application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi kredensial basis data pada file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_ppdb
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Impor file `database/ppdb.sql` ke database lokal MySQL.

6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses pada alamat `http://127.0.0.1:8000`.
