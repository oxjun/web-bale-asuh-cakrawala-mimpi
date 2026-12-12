# Bale Asuh Cakrawala Mimpi — Sistem Informasi & Donasi Panti Asuhan

Aplikasi web sistem informasi dan pengelolaan donasi untuk **Panti Asuhan Bale Asuh Cakrawala Mimpi**. Proyek ini dikembangkan sebagai bagian dari tugas mata kuliah **Metode Penelitian** (Kelompok 7 — Kelas 05TPLP022).

## Anggota Kelompok 7
* **Junaedi** (241011401306)
* **Muhammad Fahrezi Alviandri** (241011401312)
* **Audric Luthfi** (241011401698)

## Fitur Utama
* **Halaman Publik:** Profil panti asuhan, program kegiatan, galeri, serta informasi kebutuhan anak asuh.
* **Donasi Online:** Formulir donasi terintegrasi dengan *payment gateway* (Midtrans) serta pencatatan riwayat transaksi.
* **Dashboard Admin:** Pengelolaan data anak asuh, laporan donasi masuk, manajemen konten/galeri, dan autentikasi pengguna.

## Tech Stack
* **Backend:** PHP 8.1+, Laravel 12
* **Frontend:** Laravel Blade, Bootstrap 5, Vanilla JavaScript, Vite
* **Database:** MySQL
* **Payment Gateway:** Midtrans

## Prasyarat Sistem (Prerequisites)
Pastikan perangkat sudah terinstal perangkat lunak berikut sebelum menjalankan proyek:
* **PHP** versi 8.1 atau lebih baru
* **Composer** (Dependency Manager untuk PHP)
* **Web Server & Database** (XAMPP / Laragon / MySQL)
* **Node.js & NPM** *(Opsional, jika perlu kompilasi aset frontend)*

## Cara Menjalankan Proyek di Lokal

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/oxjun/web-bale-asuh-cakrawala-mimpi.git](https://github.com/oxjun/web-bale-asuh-cakrawala-mimpi.git)
   cd web-bale-asuh-cakrawala-mimpi
   ```

2. **Install dependensi PHP (folder `vendor`):**
   ```bash
   composer install
   ```

3. **Konfigurasi file environment (`.env`):**
   Salin file `.env.example` menjadi `.env`, lalu buat *application key*:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buka file `.env` dan sesuaikan pengaturan database berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nama_database_anda
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Sesuaikan juga konfigurasi Midtrans di file `.env` jika ingin menguji fitur pembayaran.)*

4. **Persiapan Database:**
   * Jalankan **Apache** dan **MySQL** melalui XAMPP atau Laragon.
   * Buka `http://localhost/phpmyadmin` dan buat database baru dengan nama yang sama seperti di `DB_DATABASE`.

5. **Jalankan Migrasi Database & Storage Link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

6. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses aplikasi di `http://127.0.0.1:8000`.

## Akun Admin Default
Untuk masuk ke halaman dashboard admin, gunakan kredensial berikut (setelah menjalankan `php artisan migrate --seed`):
* **Email:** `admin`
* **Password:** `admin123`