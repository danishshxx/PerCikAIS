# PerCikAIS

Sistem informasi akademik berbasis Laravel, dengan integrasi MySQL/LMS dan layanan backend Rust.

## Stack dan versi lokal

- Laravel Framework 13.5
- PHP 8.3.26
- Composer 2.9.1
- MySQL
- Node.js 24.16 / npm 11.13 (asset Vite)

## Menjalankan secara lokal

1. Pasang PHP 8.3+, Composer, Node.js 24+, dan MySQL.
2. Jalankan `composer install` dan `npm ci`.
3. Salin `.env.example` ke `.env`, lalu atur `APP_URL`, database MySQL lokal, serta kredensial Google/Midtrans bila fitur tersebut digunakan. Jangan commit `.env`.
4. Jalankan `php artisan key:generate`.
5. Buat database MySQL dan jalankan `php artisan migrate`.
6. Jalankan `npm run build`, lalu `php artisan serve`.

`database/init.sql` berisi schema MySQL, metadata migrasi dari database baru, dan dua akun demo sintetis; tidak memuat data dari MySQL lokal. Import hanya ke database kosong; untuk setup lokal biasa, jalankan `php artisan migrate`.

Dump tersebut juga berisi akun uji sintetis (`admin@example.test` dan `student@example.test`, keduanya memakai password `password`). Kredensial ini hanya untuk demo lokal/cloud terisolasi; hapus atau ganti sebelum sistem dibuka ke pengguna.

Untuk production, resource Azure aktif berada di Resource Group `rg-tubes-cloud` (Korea Central). VNet `vnet-koreacentral-1` menggunakan CIDR `172.16.0.0/16`, dengan subnet DB `snet-koreacentral-1` untuk VM `vm-db-tubes` (`172.16.0.4`, MySQL port `3306`) dan subnet web `snet-web` (`172.16.1.0/24`). `.env.example` menggunakan database tersebut bersama `SESSION_DRIVER=database` dan HTTPS. Isi kredensial hanya melalui environment/secrets deployment. Atur `RUST_BACKEND_URL` ke alamat layanan Rust yang dapat dijangkau dari web server dan isi `JWT_SECRET` dengan secret bersama backend Rust sebelum menggunakan login QR.
