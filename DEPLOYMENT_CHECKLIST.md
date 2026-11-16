# 📋 Checklist Deployment ke Production

Gunakan checklist ini saat akan deploy website ke hosting/server production.

## ⚙️ Persiapan Pre-Deployment

### 1. Konfigurasi Environment
- [ ] Copy `.env.example` menjadi `.env` di server
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_URL` sesuai domain (contoh: https://www.namaanda.com)
- [ ] Generate `APP_KEY` baru: `php artisan key:generate`

### 2. Database Production
- [ ] Buat database baru di cPanel/hosting
- [ ] Update kredensial database di `.env`:
  ```
  DB_DATABASE=nama_database_production
  DB_USERNAME=user_database
  DB_PASSWORD=password_yang_kuat
  ```
- [ ] Jalankan migrasi: `php artisan migrate --seed`

### 3. Konfigurasi Perusahaan
- [ ] Update data perusahaan di `.env`:
  ```
  APP_COMPANY_NAME="Nama Perusahaan Sebenarnya"
  APP_COMPANY_PHONE="+62-xxx-xxx-xxxx"
  APP_COMPANY_EMAIL="email@perusahaan.com"
  APP_COMPANY_ADDRESS="Alamat lengkap"
  ```
- [ ] Atau update via database tabel `site_settings`

### 4. File & Folder Permissions
```bash
chmod -R 755 /path/to/project
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 5. Composer & Dependencies
```bash
composer install --optimize-autoloader --no-dev
```

### 6. Optimize Performance
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🌐 Setup Web Server

### Untuk Shared Hosting (cPanel)

#### A. Upload Files
- [ ] Upload semua file via FTP/File Manager
- [ ] **JANGAN** upload folder `node_modules` dan `.env` (buat baru di server)

#### B. Document Root
- [ ] Arahkan document root domain ke folder `public`
- [ ] Atau buat symlink jika tidak bisa ubah document root:
  ```bash
  # Di root hosting
  rm -rf public_html
  ln -s /path/to/project/public public_html
  ```

#### C. .htaccess
- [ ] Pastikan file `public/.htaccess` ter-upload dengan benar
- [ ] Jika ada error 404, coba regenerate:
  ```bash
  php artisan config:clear
  ```

### Untuk VPS (Nginx)

#### A. Nginx Configuration
Buat file konfigurasi di `/etc/nginx/sites-available/namaanda.com`:

```nginx
server {
    listen 80;
    server_name namaanda.com www.namaanda.com;
    root /var/www/namaanda/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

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

- [ ] Enable site: `ln -s /etc/nginx/sites-available/namaanda.com /etc/nginx/sites-enabled/`
- [ ] Test config: `nginx -t`
- [ ] Reload Nginx: `systemctl reload nginx`

#### B. SSL Certificate (Recommended)
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Generate certificate
sudo certbot --nginx -d namaanda.com -d www.namaanda.com

# Auto-renewal sudah aktif by default
```

## 🔐 Keamanan Production

### 1. Environment
- [ ] Pastikan file `.env` **TIDAK** bisa diakses public
- [ ] Set permission `.env` ke 600: `chmod 600 .env`
- [ ] Tambahkan ke `.gitignore` (sudah default)

### 2. Database
- [ ] Gunakan password database yang kuat
- [ ] Batasi akses database hanya dari localhost/IP tertentu
- [ ] Backup database secara rutin (setup cron job)

### 3. File Permissions
- [ ] Semua file: 644
- [ ] Semua folder: 755
- [ ] `storage` dan `bootstrap/cache`: 775

### 4. Disable Directory Listing
Tambahkan di `.htaccess` atau Nginx config:
```apache
Options -Indexes
```

### 5. Hide Laravel Version
Hapus/comment header berikut di `public/index.php` jika ada:
```php
// header('X-Powered-By: Laravel');
```

## 📊 Post-Deployment

### 1. Testing Fungsional
- [ ] Homepage loading dengan baik
- [ ] Katalog komoditas tampil dengan data
- [ ] Detail komoditas bisa diakses
- [ ] Form permintaan penawaran berfungsi
- [ ] Form validation bekerja
- [ ] Submit form berhasil dan data masuk database
- [ ] Halaman Tentang dan Kontak tampil
- [ ] Responsiveness di mobile OK

### 2. Testing Performance
- [ ] Page load time < 3 detik
- [ ] Images ter-optimize
- [ ] No 404 errors
- [ ] Check via Google PageSpeed Insights
- [ ] Check via GTmetrix

### 3. SEO Basic
- [ ] Title dan meta description setiap halaman
- [ ] Robots.txt sudah ada (default Laravel)
- [ ] Sitemap.xml (optional, bisa pakai package)
- [ ] Google Analytics (optional)

### 4. Monitoring
- [ ] Setup error logging
- [ ] Setup uptime monitoring
- [ ] Setup backup otomatis database
- [ ] Dokumentasikan kredensial akses

## 🔄 Update Website di Production

```bash
# 1. Backup database terlebih dahulu
php artisan down  # Maintenance mode

# 2. Pull/upload perubahan code
git pull origin main
# atau upload manual via FTP

# 3. Update dependencies jika ada
composer install --optimize-autoloader --no-dev

# 4. Jalankan migrasi jika ada perubahan database
php artisan migrate --force

# 5. Clear dan rebuild cache
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 6. Set permission jika perlu
chmod -R 775 storage bootstrap/cache

# 7. Aktifkan kembali website
php artisan up
```

## 📧 Setup Email (Optional)

Untuk notifikasi permintaan penawaran via email, update `.env`:

### Gmail SMTP
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=email@gmail.com
MAIL_PASSWORD=app-specific-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=email@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Server SMTP Hosting
```env
MAIL_MAILER=smtp
MAIL_HOST=mail.domainanda.com
MAIL_PORT=587
MAIL_USERNAME=noreply@domainanda.com
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@domainanda.com
MAIL_FROM_NAME="${APP_NAME}"
```

Setelah setup, test email:
```bash
php artisan tinker
Mail::raw('Test email', function($msg) { 
    $msg->to('test@example.com')->subject('Test'); 
});
```

## 🐛 Troubleshooting Production

### Error 500 - Internal Server Error
1. Cek `storage/logs/laravel.log`
2. Pastikan `APP_DEBUG=false` di production
3. Cek permissions folder `storage` dan `bootstrap/cache`
4. Pastikan `.env` sudah dikonfigurasi dengan benar

### Error 404 - Not Found (semua route)
1. Cek document root mengarah ke folder `public`
2. Cek file `.htaccess` ada dan valid
3. Cek module `mod_rewrite` aktif di Apache
4. Clear cache: `php artisan config:clear && php artisan route:clear`

### Database Connection Error
1. Cek kredensial database di `.env`
2. Pastikan database sudah dibuat
3. Cek host database (biasanya `localhost` di shared hosting)
4. Test koneksi: `php artisan tinker` lalu `DB::connection()->getPdo();`

### Slow Performance
1. Jalankan optimize commands
2. Enable PHP OPcache di server
3. Setup Redis/Memcached untuk cache (advanced)
4. Optimize images
5. Enable Gzip compression

### Permission Denied
```bash
# Set owner (ganti 'www-data' sesuai web server user Anda)
sudo chown -R www-data:www-data /path/to/project

# Set permissions
find /path/to/project -type f -exec chmod 644 {} \;
find /path/to/project -type d -exec chmod 755 {} \;
chmod -R 775 storage bootstrap/cache
```

## 📱 Kontak Support Hosting

Simpan informasi penting:
- [ ] URL cPanel / panel hosting
- [ ] Username hosting
- [ ] Password (simpan di password manager)
- [ ] Nameserver
- [ ] Info kontak support hosting
- [ ] Info database (host, name, user)

## ✅ Final Checklist

Before going live:
- [ ] Semua data dummy sudah diganti dengan data asli
- [ ] Nama perusahaan, logo, kontak sudah benar
- [ ] Email dan telepon sudah berfungsi
- [ ] Testing di berbagai device (desktop, mobile, tablet)
- [ ] Testing di berbagai browser (Chrome, Firefox, Safari, Edge)
- [ ] SSL certificate aktif (HTTPS)
- [ ] Backup database dan code tersimpan aman
- [ ] Monitoring dan logging aktif
- [ ] Tim sudah training cara kelola website

## 🎉 Website Live!

Setelah semua checklist ✅, website Anda siap digunakan!

**Jangan lupa:**
- Update content secara berkala
- Monitor permintaan penawaran yang masuk
- Backup database rutin (minimal 1x seminggu)
- Update Laravel dan dependencies secara berkala untuk keamanan

---

*Checklist ini untuk memastikan deployment smooth tanpa error. Good luck! 🚀*
