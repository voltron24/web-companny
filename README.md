# Website Broker Pertanian Indonesia

Platform broker yang menghubungkan petani atau pemasok hasil pertanian dengan pembeli seperti pedagang besar, pengolah, restoran, atau distributor.

## 🌾 Fitur Utama

### Halaman Publik
- **Homepage** dengan komoditas unggulan dan informasi perusahaan
- **Katalog Komoditas** dengan sistem pencarian dan filter (kategori, lokasi, harga)
- **Detail Komoditas** dengan informasi lengkap dan tombol permintaan penawaran
- **Form Permintaan Penawaran** (Quote Request) tanpa perlu login
- **Halaman Tentang Kami** untuk profil perusahaan
- **Halaman Kontak** dengan informasi lengkap cara menghubungi

### Backend
- Database MySQL dengan relasi yang terstruktur
- Model Laravel dengan scope dan helper functions
- Validasi input yang ketat
- Support bahasa Indonesia

### Responsif & Modern
- Design responsif menggunakan Tailwind CSS
- User experience yang intuitif
- Loading cepat dengan optimasi query

## 📋 Prerequisites

- PHP 8.1 atau lebih baru
- Composer
- MySQL/MariaDB
- Node.js & npm (opsional, untuk compile assets)
- Web server (Apache/Nginx) atau gunakan PHP built-in server

## 🚀 Instalasi

### 1. Clone atau Download Proyek
```bash
cd "path/to/project"
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Konfigurasi Environment
File `.env` sudah dikonfigurasi. Sesuaikan jika perlu:

```env
APP_NAME="TaniHub Broker"
APP_URL=http://localhost:8000

# Konfigurasi Perusahaan - GANTI DENGAN DATA SEBENARNYA
APP_COMPANY_NAME="TaniHub Broker"
APP_COMPANY_PHONE="+62-21-1234-5678"
APP_COMPANY_EMAIL="info@tanihubbroker.com"
APP_COMPANY_ADDRESS="Jakarta, Indonesia"

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=web_broker_pertanian
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key (Jika Belum)
```bash
php artisan key:generate
```

### 5. Buat Database
Pastikan MySQL/MariaDB berjalan (via XAMPP atau service lain), lalu buat database:

```bash
mysql -u root -e "CREATE DATABASE web_broker_pertanian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Atau buat manual via phpMyAdmin.

### 6. Jalankan Migrasi & Seeder
```bash
php artisan migrate --seed
```

Ini akan membuat tabel dan mengisi data contoh:
- 8 kategori komoditas
- 10 komoditas contoh
- Pengaturan situs
- 1 user admin (email: `admin@tanihubbroker.com`, password: `password`)

### 7. Jalankan Server
```bash
php artisan serve
```

Buka browser dan akses: **http://127.0.0.1:8000**

## 📁 Struktur Database

### Tabel Utama

**categories**
- Kategori komoditas (Padi & Beras, Jagung, Sayuran, dll)

**commodities**
- Data komoditas dengan foto, harga, lokasi, deskripsi
- Relasi ke categories

**quote_requests**
- Permintaan penawaran dari calon pembeli
- Status tracking (pending, processing, quoted, completed, cancelled)
- Relasi ke commodities (opsional)

**site_settings**
- Pengaturan situs yang dapat diubah via admin
- Nama perusahaan, logo, kontak, sosial media

**users**
- Akun admin untuk mengelola backend (tahap selanjutnya)

## 🎨 Kustomisasi

### Mengganti Nama & Identitas Perusahaan

#### 1. Via File `.env`
Edit file `.env` dan ubah nilai berikut:
```env
APP_COMPANY_NAME="Nama Perusahaan Anda"
APP_COMPANY_PHONE="+62-xxx-xxxx-xxxx"
APP_COMPANY_EMAIL="email@perusahaan.com"
APP_COMPANY_ADDRESS="Alamat lengkap perusahaan"
```

#### 2. Via Database (Untuk pengaturan lanjutan)
Tabel `site_settings` menyimpan konfigurasi seperti:
- `site_name` - Nama website
- `site_tagline` - Tagline/slogan
- `hero_title` - Judul di homepage
- dll.

Anda bisa edit langsung via database atau nanti via dashboard admin.

### Menambah/Edit Komoditas

Saat ini bisa dilakukan manual via database. Dashboard admin akan ditambahkan pada tahap selanjutnya.

#### Via Database (MySQL/phpMyAdmin)
1. Buka tabel `commodities`
2. Insert/Update data sesuai kebutuhan
3. Pastikan `category_id` valid (sesuai tabel `categories`)

#### Field Penting:
- `name` - Nama komoditas
- `slug` - URL-friendly name (otomatis dari name)
- `category_id` - ID kategori
- `description` - Deskripsi produk
- `unit` - Satuan (kg, ton, karung, dll)
- `price` - Harga indikasi (nullable)
- `location` - Lokasi asal komoditas
- `is_available` - Tampilkan atau tidak (boolean)
- `is_featured` - Tampil di homepage (boolean)

## 🔧 Development

### Menambah Route Baru
Edit `routes/web.php`:
```php
Route::get('/halaman-baru', [Controller::class, 'method'])->name('route.name');
```

### Membuat Controller Baru
```bash
php artisan make:controller NamaController
```

### Membuat Model Baru
```bash
php artisan make:model NamaModel -m  # -m untuk sekalian buat migration
```

### Testing
```bash
php artisan test
```

## 📦 Deployment ke Hosting

### Shared Hosting (cPanel)

1. **Upload Files**
   - Upload semua file kecuali folder `node_modules` dan `vendor`
   - Via FTP atau File Manager cPanel

2. **Install Composer Dependencies**
   Via SSH atau Terminal cPanel:
   ```bash
   cd public_html/nama-folder
   composer install --optimize-autoloader --no-dev
   ```

3. **Set Permissions**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

4. **Konfigurasi .env**
   - Copy `.env.example` menjadi `.env`
   - Isi database credentials dari cPanel
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Set `APP_URL` sesuai domain Anda

5. **Generate Key**
   ```bash
   php artisan key:generate
   ```

6. **Run Migrations**
   ```bash
   php artisan migrate --seed
   ```

7. **Optimize**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

8. **Setup Public Directory**
   - Arahkan document root ke folder `public`
   - Atau buat symlink jika tidak bisa ubah document root

### VPS (Ubuntu/Debian)

1. Install LEMP Stack (Linux, Nginx, MySQL, PHP)
2. Clone repository atau upload via Git
3. Install Composer dependencies
4. Setup database dan jalankan migrations
5. Configure Nginx untuk Laravel
6. Setup SSL dengan Let's Encrypt (opsional tapi direkomendasikan)

Contoh konfigurasi Nginx tersedia di dokumentasi Laravel.

## 🔐 Keamanan

- CSRF Protection aktif (bawaan Laravel)
- Input validation pada semua form
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating
- Password hashing dengan bcrypt

**Penting untuk Production:**
- Ubah `APP_DEBUG=false` di `.env`
- Set `APP_ENV=production`
- Gunakan HTTPS (SSL Certificate)
- Backup database secara rutin
- Update dependencies secara berkala

## 📝 Todo / Roadmap

### Fase 2: Dashboard Admin
- [ ] Login/Logout admin
- [ ] CRUD Komoditas (Create, Read, Update, Delete)
- [ ] CRUD Kategori
- [ ] Kelola Permintaan Penawaran
- [ ] Update status quote request
- [ ] Upload gambar komoditas
- [ ] Pengaturan Situs (edit via UI)

### Fase 3: Fitur Lanjutan
- [ ] Multi-image upload untuk komoditas
- [ ] Export data permintaan ke Excel/PDF
- [ ] Email notification saat ada permintaan baru
- [ ] Dashboard analytics (jumlah views, quote requests, dll)
- [ ] Integrasi WhatsApp API (opsional)
- [ ] Sistem rating/review (opsional)

### Fase 4: Optimization
- [ ] Image optimization & resize
- [ ] Redis caching
- [ ] CDN untuk static assets
- [ ] SEO optimization (meta tags, sitemap)
- [ ] PWA support (opsional)

## 🐛 Troubleshooting

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error: Database connection failed
- Pastikan MySQL berjalan
- Cek kredensial di `.env`
- Pastikan database sudah dibuat

### Error: Permission denied (storage/logs)
```bash
chmod -R 775 storage bootstrap/cache
```

### Halaman blank atau error 500
- Cek `storage/logs/laravel.log`
- Pastikan `APP_DEBUG=true` untuk development
- Clear cache: `php artisan cache:clear`

## 📞 Support

Jika ada pertanyaan atau butuh bantuan:
- Email: {{ config('app.company_email') }}
- Phone: {{ config('app.company_phone') }}

## 📄 License

Proyek ini untuk internal perusahaan. Tidak untuk didistribusikan tanpa izin.

---

**Dibuat dengan ❤️ untuk mendukung sektor pertanian Indonesia**
