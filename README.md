# Website Broker Pertanian Indonesia

Platform broker yang menghubungkan petani atau pemasok hasil pertanian dengan pembeli seperti pedagang besar, pengolah, restoran, atau distributor.

[![Tests](https://img.shields.io/badge/tests-passing-brightgreen)]()
[![Laravel](https://img.shields.io/badge/Laravel-12.x-red)]()
[![PHP](https://img.shields.io/badge/PHP-8.2-blue)]()

---

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Instalasi Lokal](#-instalasi-lokal-quick-start)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Konfigurasi](#-konfigurasi)
- [Keamanan](#-keamanan)
- [Troubleshooting](#-troubleshooting)

---

## 🌾 Fitur Utama

### Halaman Publik

✅ **Homepage**
- Hero section dengan call-to-action
- Komoditas unggulan dari database
- Informasi layanan broker
- Keunggulan tanpa klaim sertifikasi yang belum dikonfirmasi

✅ **Katalog Komoditas**
- Daftar komoditas aktif dari database
- Pencarian berdasarkan nama/deskripsi
- Filter kategori dan lokasi
- Sorting (terbaru, nama, harga)
- Detail komoditas lengkap:
  - Deskripsi, satuan, kualitas/grade
  - Area asal
  - Harga indikatif dengan label dan tanggal update
  - Minimum order
  - Catatan: "Harga dapat berubah sesuai volume dan kondisi"

✅ **Peluang Pasokan**
- Daftar peluang pasokan yang disetujui admin
- Informasi: komoditas, jumlah, area, waktu tersedia
- **Keamanan:** Nama dan kontak pemasok TIDAK ditampilkan publik
- Status ketersediaan real-time

✅ **Form Permintaan Penawaran**
- Input: komoditas, jumlah, satuan, lokasi tujuan, waktu kebutuhan
- Validasi server-side lengkap
- Konfirmasi setelah submit
- Data tersimpan dengan aman

✅ **Form Kontak**
- Input: nama, email, phone, subjek, pesan
- Proteksi spam sederhana (duplikasi dalam 5 menit)
- Validasi lengkap
- Status penanganan untuk admin

✅ **Halaman Tentang & Kontak**
- Profil perusahaan
- Visi & Misi
- Informasi kontak lengkap
- Jam operasional

### Backend & Admin (Akan dikembangkan di Fase 2)

🔜 **Dashboard Admin** (Planned)
- Login/logout dengan autentikasi Laravel
- Statistik: komoditas aktif, permintaan baru, pesan masuk
- CRUD komoditas lengkap
- Kelola kategori dan area
- Kelola peluang pasokan
- Lihat dan update status permintaan penawaran
- Lihat pesan kontak
- Pengaturan profil perusahaan
- Pencarian dan filter data
- Konfirmasi untuk aksi penting

### Database & Keamanan

✅ **Database Schema Lengkap**
- `users` - Akun admin
- `categories` - Kategori komoditas
- `commodities` - Komoditas dengan harga indikatif
- `suppliers` - Profil pemasok (hanya admin)
- `supply_offers` - Peluang pasokan dengan status approval
- `quote_requests` - Permintaan penawaran dengan tracking
- `contact_messages` - Pesan dari form kontak
- `site_settings` - Pengaturan perusahaan

✅ **Keamanan**
- CSRF protection
- Input validation server-side
- SQL injection protection (Eloquent ORM)
- XSS protection (Blade templating)
- Password hashing (bcrypt)
- Proteksi spam form kontak
- Data supplier tidak bocor ke publik
- Catatan internal tidak tampil di halaman publik

---

## 🛠️ Teknologi

**Backend:**
- Laravel 12.72.0
- PHP 8.2.12

**Database:**
- MySQL 5.7+ / MariaDB 10.3+

**Frontend:**
- Blade Templating Engine
- Tailwind CSS 3.x (via CDN)
- Alpine.js 3.x (untuk interaksi ringan)

**Testing:**
- PHPUnit 11.x
- 13 Feature Tests (34 assertions)

**Requirements:**
- PHP >= 8.1
- Composer 2.x
- Extensions: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo, Zip

---

## 🚀 Instalasi Lokal (Quick Start)

### 1. Clone Repository

```bash
git clone <repository-url>
cd web-broker-pertanian
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` dan sesuaikan:

```env
DB_DATABASE=web_broker_pertanian
DB_USERNAME=root
DB_PASSWORD=

APP_COMPANY_NAME="Nama Perusahaan Anda"
APP_COMPANY_PHONE="+62-xxx-xxxx"
APP_COMPANY_EMAIL="info@perusahaan.com"
```

### 4. Buat Database

```bash
mysql -u root -p -e "CREATE DATABASE web_broker_pertanian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 5. Jalankan Migration & Seeder

```bash
php artisan migrate --seed
```

**Output:**
```
⚠️  Admin demo dibuat: admin@demo.local / password
⚠️  WAJIB diganti untuk production!
```

### 6. Buat Admin Production-Ready

```bash
php artisan admin:create
```

Atau non-interactive:

```bash
php artisan admin:create --name="Admin" --email="admin@example.com" --password="StrongPass123"
```

### 7. Jalankan Server

```bash
php artisan serve
```

Buka: http://127.0.0.1:8000

---

## 🧪 Testing

### Jalankan Semua Test

```bash
php artisan test
```

### Test Spesifik

```bash
# Hanya test halaman publik
php artisan test --filter=PublicPagesTest

# Dengan coverage (jika xdebug aktif)
php artisan test --coverage
```

### Test Coverage

✅ **13 Tests Passed** (34 Assertions)

- Homepage accessibility
- Commodities index & detail
- Supply offers (dengan keamanan supplier data)
- Quote request form & validation
- Contact form & spam protection
- Static pages (about, contact)
- Non-public data tidak tampil

---

## 📦 Deployment

Untuk panduan lengkap deployment ke **Shared Hosting** atau **VPS**, lihat:

👉 **[DEPLOYMENT.md](DEPLOYMENT.md)**

**Ringkasan:**

### Shared Hosting (cPanel)

1. Upload proyek **diluar** `public_html`
2. Arahkan document root ke `/path/proyek/public`
3. Setup `.env` dan database
4. Jalankan migration via SSH atau script installer
5. Buat admin: `php artisan admin:create`
6. Setup HTTPS (wajib)

### VPS (Ubuntu/Debian)

1. Install PHP 8.2, Composer, MySQL, Nginx
2. Clone/upload proyek ke `/var/www/html`
3. Konfigurasi Nginx dengan contoh di DEPLOYMENT.md
4. Setup SSL dengan Let's Encrypt (certbot)
5. Optimize: `config:cache`, `route:cache`, `view:cache`

⚠️ **PENTING untuk Production:**
- Gunakan HTTPS (wajib)
- Set `APP_ENV=production` dan `APP_DEBUG=false`
- Password admin KUAT (minimal 12 karakter)
- Jangan commit `.env` ke Git
- Backup database rutin

---

## ⚙️ Konfigurasi

### Identitas Perusahaan

**Via `.env`:**

```env
APP_COMPANY_NAME="Nama Perusahaan"
APP_COMPANY_PHONE="+62-21-xxxx-xxxx"
APP_COMPANY_EMAIL="info@perusahaan.com"
APP_COMPANY_ADDRESS="Alamat lengkap"
```

**Via Database:**

Tabel `site_settings` dapat dikelola via dashboard admin (Fase 2) atau manual:

```sql
UPDATE site_settings SET value = 'Nilai Baru' WHERE key = 'company_name';
```

### Menambah Komoditas

**Saat ini (Manual via Database/Tinker):**

```bash
php artisan tinker
```

```php
App\Models\Commodity::create([
    'category_id' => 1,
    'name' => 'Beras Premium',
    'slug' => 'beras-premium',
    'description' => 'Beras kualitas terbaik',
    'unit' => 'kg',
    'price' => 15000,
    'price_updated_at' => now(),
    'price_notes' => 'Harga indikatif per ' . now()->format('d/m/Y'),
    'location' => 'Karawang',
    'area' => 'Jawa Barat',
    'is_available' => true,
    'is_featured' => false,
]);
```

**Nanti (Via Dashboard Admin - Fase 2):**
- UI-based CRUD
- Upload gambar
- Bulk operations

---

## 🔐 Keamanan

### Data yang Dilindungi

✅ **Tidak Bocor ke Publik:**
- Informasi kontak supplier (nama, phone, email, address)
- Catatan internal admin
- Data pribadi pembeli (dari quote requests)
- Status internal (pending approval, dll)

✅ **Proteksi:**
- CSRF tokens pada semua form
- Server-side validation
- Prepared statements (Eloquent)
- Output escaping (Blade)
- Spam protection (duplicate detection)
- Admin authentication (akan ditambahkan di Fase 2)

### Best Practices

**Development:**
```env
APP_ENV=local
APP_DEBUG=true
```

**Production:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://domainanda.com
```

**Password Policy:**
- Minimal 8 karakter (development)
- Minimal 12 karakter (production)
- Kombinasi huruf besar, kecil, angka, simbol
- Tidak menggunakan kata umum (password, admin, 12345)

---

## 🔧 Perintah Artisan Berguna

### Development

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Rebuild cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Database
php artisan migrate              # Jalankan migration
php artisan migrate:fresh --seed # Reset database + seed
php artisan db:seed              # Hanya jalankan seeder

# Admin management
php artisan admin:create         # Buat admin baru

# Tinker (interactive console)
php artisan tinker
```

### Production

```bash
# Maintenance mode
php artisan down
php artisan up

# Optimize
php artisan optimize
```

---

## 🐛 Troubleshooting

### Error: "No application encryption key"

```bash
php artisan key:generate
```

### Database Connection Failed

1. Cek kredensial di `.env`
2. Pastikan MySQL berjalan
3. Cek database sudah dibuat
4. Test: `php artisan tinker` → `DB::connection()->getPdo();`

### Permission Denied (Storage/Logs)

```bash
chmod -R 775 storage bootstrap/cache
```

**VPS/Linux:**
```bash
sudo chown -R www-data:www-data .
sudo chmod -R 775 storage bootstrap/cache
```

### Halaman Blank atau Error 500

1. Cek `storage/logs/laravel.log`
2. Set temporary `APP_DEBUG=true`
3. Pastikan `APP_KEY` sudah di-set
4. Clear cache: `php artisan cache:clear`

### Route Not Found

```bash
php artisan route:clear
php artisan config:clear
```

---

## 📝 Data Demo

Semua data contoh ditandai dengan label **[DATA DEMO]**:

- 8 Kategori komoditas
- 10 Komoditas (semua dengan suffix [DEMO])
- 3 Supplier contoh
- 4 Supply offers (3 public, 1 pending)
- Pengaturan situs default
- 1 Admin demo (hanya di environment `local`)

**Cara menghapus data demo:**

```bash
php artisan migrate:fresh
# Kemudian seed data production Anda
```

---

## 🗺️ Roadmap

### ✅ Fase 1: Foundation (Selesai)

- Database schema lengkap
- Halaman publik (homepage, komoditas, supply offers, kontak)
- Form permintaan penawaran
- Form kontak dengan spam protection
- Security measures
- Testing framework
- Deployment guides

### 🔜 Fase 2: Admin Dashboard (Planned)

- [ ] Authentication system (Laravel Breeze/manual)
- [ ] Dashboard statistik
- [ ] CRUD Komoditas dengan upload gambar
- [ ] CRUD Kategori
- [ ] Kelola Supply Offers
- [ ] Kelola Quote Requests dengan status tracking
- [ ] Kelola Contact Messages
- [ ] Kelola Suppliers
- [ ] Pengaturan Perusahaan via UI
- [ ] User management

### 🔜 Fase 3: Advanced Features (Future)

- [ ] Papan kecocokan supply-demand
- [ ] Email notifications
- [ ] Export data (Excel/PDF)
- [ ] Multi-image upload untuk komoditas
- [ ] Analytics dashboard
- [ ] API endpoints (optional)
- [ ] WhatsApp integration (optional)

---

## 📞 Support

**Dokumentasi:**
- README.md (file ini)
- [DEPLOYMENT.md](DEPLOYMENT.md) - Panduan deployment lengkap
- [CHANGELOG.md](CHANGELOG.md) - History perubahan

**Troubleshooting:**
1. Cek `storage/logs/laravel.log`
2. Cek dokumentasi Laravel: https://laravel.com/docs/12.x
3. Cek issue/error message di Google

---

## 📄 License

Proyek internal untuk perusahaan. Tidak untuk didistribusikan tanpa izin.

---

## 🤝 Contributing

Saat ini proyek internal. Jika ingin contribute:

1. Fork repository
2. Buat branch feature (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

**Code Style:**
- Follow PSR-12
- Run `./vendor/bin/pint` before commit (Laravel Pint)
- Write tests untuk fitur baru

---

## 🙏 Acknowledgments

- Laravel Framework
- Tailwind CSS
- Alpine.js
- Semua package open source yang digunakan

---

**Dibuat dengan ❤️ untuk mendukung sektor pertanian Indonesia**

*Last updated: November 2024*
