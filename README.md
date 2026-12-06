# FinQuest

**FinQuest** adalah aplikasi web untuk membantu pengguna mengelola
keuangan pribadi dan memantau kewajiban PayLater dalam satu platform.
Aplikasi ini menggabungkan pencatatan transaksi, pemantauan cicilan,
pengingat pembayaran, kalkulator bunga, dan elemen gamifikasi untuk
mendukung kebiasaan pengelolaan keuangan yang lebih teratur.

> Aplikasi berfungsi sebagai alat bantu pencatatan dan pemantauan. Data
> transaksi dan tagihan dimasukkan secara mandiri oleh pengguna;
> aplikasi tidak terhubung secara otomatis ke rekening bank, e-wallet,
> maupun penyedia PayLater.

## Latar Belakang

Pencatatan pemasukan dan pengeluaran yang tidak konsisten dapat
menyulitkan seseorang dalam memahami kondisi keuangannya. Di sisi lain,
informasi tagihan PayLater dari beberapa penyedia dapat tersebar
sehingga total kewajiban dan tanggal jatuh tempo lebih sulit dipantau.

FinQuest dikembangkan sebagai sarana terpusat untuk mencatat arus kas
pribadi, mendokumentasikan kewajiban PayLater, dan membantu pengguna
memantau jadwal pembayaran. Elemen gamifikasi digunakan sebagai fitur
pendukung untuk meningkatkan keterlibatan pengguna dalam membangun
kebiasaan keuangan yang lebih tertib.

## Target Pengguna

Aplikasi ini ditujukan terutama untuk **mahasiswa dan pekerja muda
berusia 18--27 tahun** yang mulai mengelola pemasukan, pengeluaran, dan
kewajiban pembayaran secara mandiri.

## Fitur Utama

### 1. Financial Tracker

-   Mencatat pemasukan dan pengeluaran.
-   Melihat daftar transaksi.
-   Mengubah dan menghapus transaksi.
-   Mengelompokkan transaksi berdasarkan kategori.

### 2. Debt / PayLater Tracker

-   Mencatat kewajiban PayLater.
-   Memantau rincian utang dan jadwal cicilan.
-   Memperbarui pembayaran cicilan.
-   Melihat status pembayaran, termasuk cicilan yang terlambat.

### 3. Payment Reminder

-   Menampilkan jadwal pembayaran yang akan datang.
-   Membantu pengguna memantau tanggal jatuh tempo cicilan.

### 4. Interest Calculator

-   Menghitung estimasi bunga dan cicilan berdasarkan nominal, suku
    bunga, dan tenor yang dimasukkan pengguna.

### 5. Gamification

-   Memberikan XP atas aktivitas tertentu di dalam aplikasi.
-   Menampilkan level pengguna.
-   Menampilkan achievement untuk mengapresiasi kebiasaan positif dalam
    pencatatan dan pembayaran.

## Teknologi yang Digunakan

  Bagian               Teknologi
  -------------------- ----------------------------------------
  Backend              PHP, Laravel
  Frontend             Blade, HTML, CSS, JavaScript
  Database             PostgreSQL
  Package management   Composer, npm
  Development tools    Visual Studio Code, Git, Google Chrome

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki: - PHP
8.3 atau versi yang kompatibel dengan project. - Composer. - Node.js dan
npm. - PostgreSQL. - Git.

## Instalasi dan Menjalankan Aplikasi

Langkah berikut digunakan untuk menjalankan FinQuest di lingkungan
lokal.

### 1. Clone repository

``` bash
git clone https://github.com/vinix7-development/november-intake1-tracker-keungan-genz.git
cd november-intake1-tracker-keungan-genz
```

### 2. Instal dependensi PHP

``` bash
composer install
```

### 3. Instal dependensi frontend

``` bash
npm install
```

### 4. Siapkan file environment

Salin `.env.example` menjadi `.env`.

Di Windows PowerShell:

``` powershell
Copy-Item .env.example .env
```

### 5. Atur koneksi database

Buat database PostgreSQL untuk FinQuest, kemudian sesuaikan konfigurasi
berikut pada file `.env`:

``` env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database
DB_USERNAME=postgres
DB_PASSWORD=password_database
```

Ganti nilai database, username, dan password sesuai konfigurasi
PostgreSQL lokal.

### 6. Buat application key

``` bash
php artisan key:generate
```

### 7. Jalankan migration

``` bash
php artisan migrate
```

### 8. Jalankan aplikasi

Buka dua terminal pada folder project.

Terminal pertama:

``` bash
php artisan serve
```

Terminal kedua:

``` bash
npm run dev
```

Buka alamat lokal yang ditampilkan oleh Laravel development server di
browser.

### Konfigurasi email (opsional)

Fitur verifikasi email dan reset password memerlukan konfigurasi SMTP.
Isi pengaturan `MAIL_*` pada `.env` menggunakan kredensial SMTP milik
sendiri. Jangan membagikan atau mengunggah file `.env` ke repository.

## Struktur Repository

``` text
.
├── app/             # Model, controller, dan logika aplikasi
├── bootstrap/       # Bootstrap aplikasi Laravel
├── config/          # Konfigurasi aplikasi
├── database/        # Migration dan factory
├── docs/            # Dokumen kebutuhan produk
├── db/              # Skema database awal
├── prototype/       # Prototype tampilan awal
├── public/          # Aset publik aplikasi
├── resources/       # Blade views, CSS, dan JavaScript
├── routes/          # Definisi route
├── storage/         # File dan log aplikasi
└── tests/           # Pengujian aplikasi
```

## Dokumen Proyek

Dokumen awal proyek yang disediakan dalam repository: -
[PRD](docs/PRD.md) --- kebutuhan produk. - [Skema
database](db/schema.sql) --- skema database awal PostgreSQL. -
[Prototype](prototype/index.html) --- prototype tampilan awal.

## Keamanan

-   Jangan mengunggah `.env` atau file yang berisi password, token, app
    password, dan kredensial pribadi.
-   Gunakan `.env.example` sebagai contoh konfigurasi tanpa rahasia.
-   Jangan memasukkan data keuangan pribadi atau data pengguna nyata ke
    repository publik.

## Status Deployment

Project ini didokumentasikan untuk dijalankan di lingkungan lokal.
Repository GitHub digunakan untuk menyimpan dan membagikan source code
serta dokumentasi proyek; repository ini bukan alamat website aplikasi
yang sudah di-deploy.

------------------------------------------------------------------------

**FinQuest --- Kelola uang, pantau kewajiban, bangun kebiasaan baik.**
