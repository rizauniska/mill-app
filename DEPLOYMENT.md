# SIKA — Sistem Informasi Klinik & Apotek
## Panduan Deployment & Konfigurasi

---

## Persyaratan Sistem

| Komponen | Versi Minimum |
|---|---|
| PHP | 8.2+ |
| Laravel | 12.x |
| MySQL / MariaDB | 8.0+ / 10.6+ |
| Node.js | 18+ |
| Composer | 2.x |

---

## 1. Clone & Instalasi

```bash
# Clone repository
git clone <repo-url> klinik-app
cd klinik-app

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node dependencies & build assets
npm install
npm run build
```

---

## 2. Konfigurasi Environment

Salin file `.env.example` ke `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env` dengan konfigurasi MySQL production:

```dotenv
APP_NAME="SIKA Klinik & Apotek"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=klinik_db
DB_USERNAME=klinik_user
DB_PASSWORD=your_secure_password

# Cache & Session
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=480

# Queue (opsional)
QUEUE_CONNECTION=database
```

---

## 3. Setup Database MySQL

```sql
-- Buat database dan user
CREATE DATABASE klinik_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'klinik_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON klinik_db.* TO 'klinik_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 4. Migrasi & Seeder

```bash
# Jalankan semua migrasi
php artisan migrate --force

# Jalankan seeder (roles, user admin, data awal)
php artisan db:seed --force
```

> **Akun Admin Default** (dari `UserSeeder`):
> - Email: `admin@klinik.com`
> - Password: `password` ← **Ganti segera setelah login!**

---

## 5. Storage & Permissions

```bash
# Link public storage
php artisan storage:link

# Atur permission folder (Linux/Mac)
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

---

## 6. Optimasi Production

```bash
# Cache konfigurasi, route, dan view
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimasi autoloader
composer dump-autoload --optimize
```

---

## 7. Konfigurasi Web Server

### Nginx

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/klinik-app/public;

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Apache (.htaccess sudah tersedia di `/public`)

Pastikan `mod_rewrite` aktif:
```bash
a2enmod rewrite
```

---

## 8. Pengaturan Klinik Awal

Setelah login sebagai admin, pergi ke **Pengaturan → Pengaturan Klinik** dan isi:

- Nama klinik / apotek
- Alamat, telepon, email
- Nama dokter penanggung jawab
- Biaya pendaftaran pasien baru
- Batas hari peringatan expired obat

---

## 9. Roles & Hak Akses

| Role | Modul yang Dapat Diakses |
|---|---|
| `administrator` | Semua modul + Pengaturan + Laporan |
| `pendaftaran` | Reservasi, Antrian, Kunjungan, Pasien, Pembayaran Pendaftaran |
| `laboratorium` | Pemeriksaan Lab |
| `apotek` | Resep, Penjualan Bebas, Stok Obat, Kasir Apotek |

---

## 10. Backup & Maintenance

### Backup Database (crontab)

```bash
# Tambahkan ke crontab
0 2 * * * mysqldump -u klinik_user -p'your_password' klinik_db | gzip > /backup/klinik_$(date +\%F).sql.gz
```

### Hapus Cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## 11. Pengembangan Lokal (SQLite)

Untuk testing lokal, gunakan SQLite (konfigurasi default):

```bash
php artisan migrate:fresh --seed
npm run dev
php artisan serve
```

Akses di: http://localhost:8000

---

## Troubleshooting

| Masalah | Solusi |
|---|---|
| 500 Error | Cek `storage/logs/laravel.log`, pastikan permission storage folder |
| Halaman blank | Aktifkan `APP_DEBUG=true` sementara, periksa error |
| Login gagal | Pastikan user seeder sudah dijalankan: `php artisan db:seed` |
| Vite assets 404 | Jalankan `npm run build` untuk production |
| Cache stale | Jalankan `php artisan cache:clear && php artisan config:cache` |
