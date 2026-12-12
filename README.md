# Bale Asuh Cakrawala Mimpi — Sistem Informasi & Donasi Panti Asuhan

Aplikasi web sistem informasi dan pengelolaan donasi untuk **Panti Asuh Bale Asuh Cakrawala Mimpi**. Proyek ini dikembangkan sebagai bagian dari tugas mata kuliah **Metode Penelitian** (Kelompok 7 — Kelas 05TPLP022, Universitas Pamulang).

## Anggota Kelompok 7
* **Junaedi** (241011401306)
* **Muhammad Fahrezi Alviandri** (241011401312)
* **Audric Luthfi** (241011401698)

## Fitur Utama
* **Halaman Publik:** Profil panti asuhan, program kegiatan, galeri, serta informasi kebutuhan anak asuh.
* **Donasi Online:** Formulir donasi terintegrasi dengan *payment gateway* (Midtrans) serta pencatatan riwayat transaksi.
* **Dashboard Admin:** Pengelolaan data anak asuh, laporan donasi masuk, manajemen konten/galeri, dan autentikasi pengguna.

## Tech Stack Teknologi yang Digunakan
* **Backend:** PHP 8.x, Laravel 12
* **Frontend:** Laravel Blade, Bootstrap 5, Vanilla JavaScript, Vite
* **Database:** MySQL
* **Payment Gateway:** Midtrans

## Cara Menjalankan Proyek di Lokal

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/oxjun/web-bale-asuh-cakrawala-mimpi.git](https://github.com/oxjun/web-bale-asuh-cakrawala-mimpi.git)
   cd web-bale-asuh-cakrawala-mimpi
   ```

2. **Install dependensi PHP & Frontend:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file environment (`.env`):**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Buka file `.env` dan sesuaikan pengaturan database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) serta konfigurasi Midtrans jika diperlukan.

4. **Jalankan migrasi database:**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://127.0.0.1:8000`.