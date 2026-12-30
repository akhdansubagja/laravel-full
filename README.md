# PanelVault — Versi Full Laravel (Tanpa Vite / Node.js)

Aplikasi CRUD **Inventaris Aset & Perangkat IT** menggunakan **Laravel 13 murni** (Blade + CSS/JS statis di `public/`, **tanpa Vite, tanpa Node.js, tanpa npm build**). Berbagi database **MariaDB** (`uji_panel_db`) yang sama dengan versi `native-php` dan `laravel-vite`.

## Kenapa Full Laravel?

Ideal untuk menguji coba panel hosting yang hanya menyediakan **PHP + Composer + MariaDB** tanpa memerlukan Node.js / proses build frontend.

## Fitur

- CRUD Aset (`/assets`), pencarian lintas kolom, filter kategori & status, sorting, dan pagination kustom
- Auto-suggest kode aset sesuai kategori & live preview valuasi Rupiah via JS statis (`public/js/app.js`)
- CRUD Kategori (`/categories`) dengan proteksi foreign key
- Export CSV (`/assets/export`)
- Log Aktivitas (`/logs`)
- Diagnostik Server, Laravel, aset statis, & MariaDB (`/server`)
- Health check endpoint bawaan Laravel (`/up`)

## Kompatibilitas MariaDB 5.5

- `DB_CONNECTION=mysql` agar kompatibel dengan `mariadb:5.5` di Docker.
- `Schema::defaultStringLength(191)` diaktifkan di `AppServiceProvider`.
- `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`.
- Migrasi domain (`2026_12_29_000001_create_panelvault_tables.php`) menggunakan guard `Schema::hasTable(...)`, aman dijalankan pada database yang sudah berisi data maupun database kosong baru.

## Menjalankan Secara Lokal

```powershell
Set-Location "d:\project\uji-panel\laravel-full"
$env:PATH = "C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64;" + $env:PATH
php artisan serve --host=127.0.0.1 --port=8001
```

## Deploy ke Panel Hosting Server

1. Clone repo ke server dan arahkan **Document Root** ke folder `public/`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan kredensial DB hosting (`APP_ENV=production`, `APP_DEBUG=false`).
3. Jalankan (tanpa perlu Node.js/npm):
   ```bash
   composer install --no-dev --optimize-autoloader
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --force   # opsional jika database masih kosong
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Pastikan folder `storage/` dan `bootstrap/cache/` writable oleh web server.
5. Buka `/server` untuk memastikan koneksi MariaDB, ekstensi PHP, dan aset statis berwarna hijau.
