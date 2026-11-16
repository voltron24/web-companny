# Panduan Deployment - Website Broker Pertanian

## 📋 Daftar Isi

1. [Development Lokal](#development-lokal)
2. [Shared Hosting](#shared-hosting-cpanel)
3. [VPS Ubuntu/Debian](#vps-ubuntudebian)
4. [Keamanan Production](#keamanan-production)

---

## Development Lokal

### Kebutuhan Sistem

**Wajib:**
- PHP 8.1 atau lebih baru
- Composer 2.x
- MySQL 5.7+ atau MariaDB 10.3+

**Extension PHP yang diperlukan:**
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- BCMath
- Fileinfo
- Zip

**Opsional (untuk compile assets):**
- Node.js 18.x atau lebih baru
- npm 9.x atau lebih baru

### Langkah Instalasi

#### 1. Clone atau Download Proyek

```bash
cd "path/to/project/folder"
```

#### 2. Install Dependencies PHP

```bash
composer install
```

#### 3. Konfigurasi Environment

Copy file `.env.example` menjadi `.env`:

```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

#### 4. Generate Application Key

```bash
php artisan key:generate
```

#### 5. Konfigurasi Database

Edit file `.env` dan sesuaikan kredensial database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_broker_pertanian
DB_USERNAME=root
DB_PASSWORD=
```

#### 6. Buat Database

Melalui MySQL command line:

```bash
mysql -u root -p -e "CREATE DATABASE web_broker_pertanian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atau melalui phpMyAdmin:
1. Buka http://localhost/phpmyadmin
2. Klik "New" / "Buat database baru"
3. Nama: `web_broker_pertanian`
4. Collation: `utf8mb4_unicode_ci`

#### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

**Output yang diharapkan:**
```
INFO  Running migrations.
...
INFO  Seeding database.
...
⚠️  Admin demo dibuat: admin@demo.local / password
⚠️  WAJIB diganti untuk production! Gunakan: php artisan admin:create
```

#### 8. Buat Akun Admin Production-Ready

**JANGAN gunakan akun demo untuk production!**

```bash
php artisan admin:create
```

Ikuti prompt interaktif:
```
=== Buat Akun Admin Baru ===

Nama admin: John Admin
Email admin: admin@perusahaan.com
Password (minimal 8 karakter): [input hidden]
Konfirmasi password: [input hidden]

✓ Akun admin berhasil dibuat!
```

**Via command line (non-interactive):**

```bash
php artisan admin:create --name="Admin Name" --email="admin@example.com" --password="StrongPass123"
```

#### 9. Konfigurasi Identitas Perusahaan

Edit file `.env`:

```env
APP_COMPANY_NAME="Nama Perusahaan Anda"
APP_COMPANY_PHONE="+62-21-xxxx-xxxx"
APP_COMPANY_EMAIL="info@perusahaan.com"
APP_COMPANY_ADDRESS="Alamat lengkap perusahaan"
```

#### 10. Jalankan Server Development

```bash
php artisan serve
```

Akses: http://127.0.0.1:8000

---

## Shared Hosting (cPanel)

### Persyaratan

- PHP 8.1+
- MySQL/MariaDB
- SSH access (sangat direkomendasikan)
- Composer (atau upload vendor folder)

### Struktur Folder yang Aman

```
/home/username/
├── domains/
│   └── domainanda.com/
│       ├── public_html/     <- Symlink ke web-broker/public
│       └── logs/
├── web-broker/              <- Root proyek Laravel (diluar public_html)
│   ├── app/
│   ├── config/
│   ├── database/
│   ├── public/             <- Folder ini yang diakses publik
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── .env                <- File rahasia, diluar public_html
│   └── ...
```

### Langkah Deployment

#### 1. Upload File

**Via FTP/SFTP:**
- Upload **semua file** kecuali:
  - `node_modules/` (tidak perlu)
  - `vendor/` (akan diinstall via composer)
  - `.env` (akan dibuat manual)
  - `storage/` contents (kecuali struktur folder)

Upload ke folder **di luar** `public_html`, misalnya `/home/username/web-broker/`

#### 2. Setup Composer

**Jika ada SSH access:**

```bash
cd /home/username/web-broker
composer install --optimize-autoloader --no-dev
```

**Jika TIDAK ada SSH:**

1. Di komputer lokal, jalankan:
   ```bash
   composer install --optimize-autoloader --no-dev
   ```
2. Upload folder `vendor/` lengkap via FTP

#### 3. Konfigurasi Document Root

**Opsi A: Ubah Document Root (Recommended)**

Di cPanel > Domains > pilih domain > Document Root, ubah ke:
```
/home/username/web-broker/public
```

**Opsi B: Symlink (jika tidak bisa ubah document root)**

Via SSH:
```bash
cd /home/username/domains/domainanda.com/
rm -rf public_html
ln -s /home/username/web-broker/public public_html
```

⚠️ **JANGAN** upload Laravel ke dalam `public_html` langsung!

#### 4. Buat File .env

Via SSH atau File Manager cPanel, buat file `.env` di root proyek:

```bash
nano /home/username/web-broker/.env
```

Copy dari `.env.example` dan edit:

```env
APP_NAME="Nama Perusahaan"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://domainanda.com

# Konfigurasi perusahaan
APP_COMPANY_NAME="Nama Perusahaan"
APP_COMPANY_PHONE="+62-xxx-xxxx"
APP_COMPANY_EMAIL="info@domainanda.com"
APP_COMPANY_ADDRESS="Alamat lengkap"

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

# Database - isi dengan kredensial dari cPanel
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=cpanel_namadb
DB_USERNAME=cpanel_userdb
DB_PASSWORD=password_database_anda

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

#### 5. Generate Application Key

```bash
cd /home/username/web-broker
php artisan key:generate
```

#### 6. Set File Permissions

```bash
cd /home/username/web-broker
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache
```

#### 7. Buat Database di cPanel

1. Masuk cPanel > MySQL Databases
2. Buat database baru: `cpanel_namadb`
3. Buat user database: `cpanel_userdb` dengan password kuat
4. Tambahkan user ke database dengan ALL PRIVILEGES

#### 8. Jalankan Migration

**Via SSH:**

```bash
cd /home/username/web-broker
php artisan migrate --force
```

`--force` diperlukan karena `APP_ENV=production`

**Jika tidak ada SSH:**

Buat file sementara `install.php` di folder `public`:

```php
<?php
// HAPUS FILE INI SETELAH SELESAI!
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->call('migrate', ['--force' => true]);
echo "Migration selesai. HAPUS file ini sekarang!";
```

Akses: https://domainanda.com/install.php

**SEGERA HAPUS** `install.php` setelah selesai!

#### 9. Buat Admin Pertama

Via SSH:
```bash
php artisan admin:create --name="Admin" --email="admin@domainanda.com" --password="PasswordKuatAnda123"
```

Jika tidak ada SSH, tambahkan ke `install.php` (sebelum dihapus):
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@domainanda.com',
    'password' => bcrypt('GantiPasswordIni123'),
]);
echo "<br>Admin created!";
```

⚠️ **GANTI PASSWORD SEGERA setelah login!**

#### 10. Optimize untuk Production

Via SSH:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### 11. Setup HTTPS (Wajib)

Di cPanel > SSL/TLS Status > AutoSSL atau Let's Encrypt

Pastikan `.env` sudah:
```env
APP_URL=https://domainanda.com
```

#### 12. Update `.env` Jika Perlu

Setelah deploy, jika ada perubahan `.env`:

```bash
php artisan config:clear
php artisan config:cache
```

---

## VPS (Ubuntu/Debian)

### Persyaratan

- Ubuntu 22.04 LTS atau Debian 11+
- Root atau sudo access
- Domain yang sudah pointing ke IP VPS

### Langkah Instalasi

#### 1. Update System

```bash
sudo apt update && sudo apt upgrade -y
```

#### 2. Install PHP 8.2 dan Extension

```bash
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring \
    php8.2-xml php8.2-bcmath php8.2-curl php8.2-zip php8.2-gd \
    php8.2-intl php8.2-cli php8.2-common
```

#### 3. Install Composer

```bash
cd ~
curl -sS https://getcomposer.org/installer -o composer-setup.php
sudo php composer-setup.php --install-dir=/usr/local/bin --filename=composer
composer --version
```

#### 4. Install MySQL/MariaDB

```bash
sudo apt install -y mysql-server
sudo mysql_secure_installation
```

Ikuti prompt untuk:
- Set root password
- Remove anonymous users
- Disallow root login remotely
- Remove test database

#### 5. Buat Database dan User

```bash
sudo mysql -u root -p
```

```sql
CREATE DATABASE web_broker_pertanian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'brokeruser'@'localhost' IDENTIFIED BY 'PasswordKuatAnda123';
GRANT ALL PRIVILEGES ON web_broker_pertanian.* TO 'brokeruser'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### 6. Install Nginx

```bash
sudo apt install -y nginx
```

#### 7. Upload Project

**Via Git (Recommended):**

```bash
cd /var/www/
sudo git clone https://github.com/username/repository.git html
sudo chown -R www-data:www-data /var/www/html
```

**Via SCP/SFTP:**

Upload ke `/var/www/html/`

#### 8. Install Dependencies

```bash
cd /var/www/html
sudo -u www-data composer install --optimize-autoloader --no-dev
```

#### 9. Konfigurasi .env

```bash
sudo cp .env.example .env
sudo nano .env
```

Edit sesuai production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainanda.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_broker_pertanian
DB_USERNAME=brokeruser
DB_PASSWORD=PasswordKuatAnda123
```

```bash
sudo -u www-data php artisan key:generate
```

#### 10. Set Permissions

```bash
sudo chown -R www-data:www-data /var/www/html
sudo find /var/www/html -type f -exec chmod 644 {} \;
sudo find /var/www/html -type d -exec chmod 755 {} \;
sudo chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache
```

#### 11. Run Migration

```bash
cd /var/www/html
sudo -u www-data php artisan migrate --force
```

#### 12. Buat Admin

```bash
sudo -u www-data php artisan admin:create
```

#### 13. Konfigurasi Nginx

```bash
sudo nano /etc/nginx/sites-available/domainanda.com
```

```nginx
server {
    listen 80;
    server_name domainanda.com www.domainanda.com;
    root /var/www/html/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    index index.php;

    charset utf-8;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml;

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
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
    
    # Protect sensitive files
    location ~ /\.env {
        deny all;
    }
    
    location ~ /storage/.* {
        deny all;
    }
}
```

Enable site:

```bash
sudo ln -s /etc/nginx/sites-available/domainanda.com /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### 14. Install SSL dengan Let's Encrypt

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domainanda.com -d www.domainanda.com
```

Certbot akan otomatis update konfigurasi Nginx untuk HTTPS.

#### 15. Optimize Production

```bash
cd /var/www/html
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

#### 16. Setup Cron (Optional - untuk scheduled tasks)

```bash
sudo crontab -e -u www-data
```

Tambahkan:

```cron
* * * * * cd /var/www/html && php artisan schedule:run >> /dev/null 2>&1
```

#### 17. Setup Firewall

```bash
sudo ufw allow 22
sudo ufw allow 80
sudo ufw allow 443
sudo ufw enable
```

---

## Keamanan Production

### ✅ Checklist Keamanan Wajib

#### File .env

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_KEY` sudah di-generate
- [ ] `APP_URL` menggunakan HTTPS
- [ ] Database password KUAT (minimal 16 karakter, random)
- [ ] File `.env` permission 600: `chmod 600 .env`
- [ ] File `.env` di luar folder public
- [ ] Tidak ada `.env` di version control (cek `.gitignore`)

#### Admin Account

- [ ] Hapus/disable akun demo (`admin@demo.local`)
- [ ] Password admin minimal 12 karakter
- [ ] Password mengandung huruf besar, kecil, angka, simbol
- [ ] Email admin menggunakan domain perusahaan
- [ ] Tidak menggunakan email publik (gmail, yahoo, dll)

#### HTTPS

- [ ] SSL certificate terinstall (Let's Encrypt atau commercial)
- [ ] Force HTTPS di web server
- [ ] `APP_URL` di `.env` menggunakan `https://`
- [ ] HSTS header aktif

#### Permissions

- [ ] Owner file: `www-data:www-data` (VPS) atau user hosting
- [ ] File permission: 644
- [ ] Folder permission: 755
- [ ] `storage/` dan `bootstrap/cache/`: 775
- [ ] Folder `storage/` TIDAK accessible dari web

#### Database

- [ ] User database BUKAN root
- [ ] Password database kuat dan unik
- [ ] Database user hanya punya akses ke 1 database
- [ ] MySQL bind ke 127.0.0.1 (bukan 0.0.0.0)
- [ ] Backup database otomatis aktif

#### Laravel Configuration

- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Session driver: `database` atau `redis` (bukan `file`)
- [ ] Cache driver: `database` atau `redis`

#### Web Server

- [ ] Directory listing disabled
- [ ] `.env` tidak bisa diakses dari web
- [ ] `storage/` tidak bisa diakses dari web
- [ ] Error pages tidak menampilkan stack trace
- [ ] Rate limiting aktif
- [ ] Gzip compression aktif

#### Monitoring

- [ ] Log errors ke file, tidak tampil ke user
- [ ] Setup monitoring uptime
- [ ] Setup alert untuk error 500
- [ ] Backup otomatis database (minimal 1x/hari)
- [ ] Backup otomatis code (minimal 1x/minggu)

### Perintah Clear Cache

Setelah update code atau `.env`:

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Rebuild cache
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Update Aplikasi

```bash
# Backup database
mysqldump -u user -p database_name > backup_$(date +%Y%m%d_%H%M%S).sql

# Maintenance mode
php artisan down

# Pull/upload code baru
git pull origin main
# atau upload via FTP

# Update dependencies
composer install --optimize-autoloader --no-dev

# Run migration jika ada
php artisan migrate --force

# Clear dan rebuild cache
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Aktifkan kembali
php artisan up
```

---

## Troubleshooting

### Error 500 - Internal Server Error

1. Cek log: `storage/logs/laravel.log`
2. Set temporary `APP_DEBUG=true` untuk lihat error detail
3. Pastikan `APP_KEY` sudah di-set
4. Cek permission folder `storage/` dan `bootstrap/cache/`

### Database Connection Error

1. Cek kredensial di `.env`
2. Test koneksi: `php artisan tinker` lalu `DB::connection()->getPdo();`
3. Pastikan MySQL service running
4. Cek firewall tidak block port 3306

### Permission Denied

```bash
# VPS
sudo chown -R www-data:www-data /var/www/html
sudo chmod -R 775 storage bootstrap/cache

# Shared hosting
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache
```

### Lupa Password Admin

Via SSH/Terminal:

```bash
php artisan tinker
```

```php
$user = App\Models\User::where('email', 'admin@example.com')->first();
$user->password = bcrypt('PasswordBaruAnda123');
$user->save();
exit
```

---

## Kontak Support

Jika mengalami kesulitan saat deployment:

1. Cek dokumentasi Laravel: https://laravel.com/docs
2. Cek log aplikasi: `storage/logs/laravel.log`
3. Cek log web server (Nginx/Apache)
4. Hubungi tim development

---

**PENTING:** 

- ⚠️ Jangan commit file `.env` ke Git
- ⚠️ Jangan gunakan password default/demo di production
- ⚠️ Wajib gunakan HTTPS di production
- ⚠️ Backup database secara rutin
- ⚠️ Update dependencies secara berkala untuk keamanan

---

*Terakhir diupdate: November 2024*
