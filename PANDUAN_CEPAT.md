# 🚀 Panduan Cepat - Website Broker Pertanian

## ✅ Status Proyek

Website broker pertanian sudah siap digunakan dengan fitur:
- ✅ Homepage dengan komoditas unggulan
- ✅ Katalog komoditas dengan filter & pencarian
- ✅ Detail komoditas
- ✅ Form permintaan penawaran
- ✅ Halaman Tentang & Kontak
- ✅ Database dengan data contoh
- ✅ Design responsif (mobile & desktop)

## 🎯 Cara Menjalankan Website

### Pertama Kali (Sudah Selesai)
```bash
# 1. Database sudah dibuat: web_broker_pertanian
# 2. Migrasi sudah dijalankan
# 3. Data contoh sudah ada
```

### Menjalankan Server Development

**Pastikan MySQL di XAMPP sedang berjalan!**

```bash
# Buka terminal/command prompt di folder proyek
cd "E:\Erwin\Project Ku\web companny"

# Jalankan server
php artisan serve
```

Atau jika PHP belum di PATH:
```bash
C:\xampp\php\php.exe artisan serve
```

Buka browser: **http://127.0.0.1:8000**

### Menghentikan Server
Tekan `Ctrl + C` di terminal

## 📝 Akun Admin Default

- Email: `admin@tanihubbroker.com`
- Password: `password`

*Catatan: Fitur login admin akan ditambahkan di Fase 2*

## 🎨 Cara Mengganti Nama Perusahaan

### Metode 1: Edit File .env
Buka file `.env` di root folder, ubah:

```env
APP_NAME="Nama Perusahaan Anda"
APP_COMPANY_NAME="Nama Perusahaan Anda"
APP_COMPANY_PHONE="+62-21-xxxx-xxxx"
APP_COMPANY_EMAIL="email@perusahaan.com"
APP_COMPANY_ADDRESS="Alamat lengkap"
```

Setelah edit, restart server:
```bash
# Ctrl+C untuk stop, lalu
php artisan serve
```

### Metode 2: Edit Database
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Pilih database `web_broker_pertanian`
3. Buka tabel `site_settings`
4. Edit nilai pada kolom `value` sesuai kebutuhan

## 📂 Struktur Penting

```
web companny/
├── app/
│   ├── Http/Controllers/     # Logika halaman
│   └── Models/               # Model database
├── database/
│   ├── migrations/           # Struktur tabel
│   └── seeders/             # Data awal
├── resources/views/         # Template HTML
│   ├── layouts/app.blade.php    # Layout utama
│   ├── home.blade.php           # Homepage
│   ├── commodities/             # Halaman komoditas
│   ├── quotes/                  # Form permintaan
│   └── pages/                   # Halaman statis
├── routes/web.php           # Routing URL
├── .env                     # Konfigurasi (JANGAN DI-COMMIT!)
└── README.md               # Dokumentasi lengkap
```

## 🔧 Perintah Laravel Berguna

```bash
# Membersihkan cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Melihat route yang tersedia
php artisan route:list

# Membuat file baru
php artisan make:controller NamaController
php artisan make:model NamaModel
php artisan make:migration create_nama_table

# Database
php artisan migrate              # Jalankan migrasi
php artisan migrate:fresh --seed # Reset database + data contoh
php artisan db:seed              # Hanya isi data contoh

# Maintenance mode
php artisan down   # Matikan website
php artisan up     # Nyalakan kembali
```

## 📊 Data yang Sudah Ada

### Kategori (8 kategori)
- Padi & Beras
- Jagung
- Kedelai
- Sayuran
- Buah-buahan
- Umbi-umbian
- Rempah & Bumbu
- Kacang-kacangan

### Komoditas (10 produk contoh)
- Beras Premium IR64
- Beras Merah Organik
- Jagung Hibrida Pipilan Kering
- Jagung Manis Segar
- Cabai Merah Keriting
- Tomat Sayur
- Pisang Cavendish
- Mangga Gedong Gincu
- Kedelai Kuning Import
- Bawang Merah Brebes

## ➕ Cara Menambah Komoditas Baru

### Sementara via Database (Manual)
1. Buka phpMyAdmin
2. Pilih tabel `commodities`
3. Klik Insert
4. Isi data:
   - `category_id`: Pilih dari tabel categories (1-8)
   - `name`: Nama komoditas
   - `slug`: Akan auto-generate, bisa kosongkan
   - `description`: Deskripsi produk
   - `unit`: kg, ton, karung, dll
   - `price`: Harga (boleh NULL)
   - `location`: Lokasi asal
   - `is_available`: 1 (tampil) atau 0 (sembunyi)
   - `is_featured`: 1 (unggulan) atau 0 (biasa)
5. Save

### Nanti via Dashboard Admin (Fase 2)
Dashboard admin akan memudahkan CRUD komoditas tanpa perlu akses database.

## 📧 Cara Melihat Permintaan Penawaran

### Sementara via Database
1. Buka phpMyAdmin
2. Pilih tabel `quote_requests`
3. Lihat semua permintaan yang masuk
4. Data yang tersimpan:
   - Info perusahaan (nama, kontak, email, alamat)
   - Detail permintaan (komoditas, jumlah, satuan)
   - Tanggal permintaan
   - Status (pending, processing, dll)

### Nanti via Dashboard Admin (Fase 2)
Dashboard akan menampilkan daftar permintaan dengan fitur:
- Filter by status
- Update status
- Export ke Excel/PDF
- Email notification

## 🌐 Halaman yang Tersedia

1. **Homepage** - `/`
   - Hero section
   - Komoditas unggulan
   - Why choose us
   - CTA sections

2. **Komoditas** - `/komoditas`
   - Daftar semua komoditas
   - Filter kategori, lokasi
   - Pencarian
   - Sorting (harga, nama, terbaru)
   - Pagination

3. **Detail Komoditas** - `/komoditas/{slug}`
   - Informasi lengkap produk
   - Tombol minta penawaran
   - Produk terkait

4. **Minta Penawaran** - `/minta-penawaran`
   - Form lengkap
   - Validasi input
   - Halaman sukses setelah submit

5. **Tentang** - `/tentang`
   - Profil perusahaan
   - Visi & Misi
   - Nilai-nilai

6. **Kontak** - `/kontak`
   - Informasi kontak
   - Alamat, telepon, email
   - Jam operasional
   - Quick action buttons

## ⚠️ Troubleshooting

### Server tidak mau jalan
- Pastikan MySQL di XAMPP berjalan (Apache tidak wajib)
- Cek port 8000 tidak dipakai aplikasi lain
- Coba port berbeda: `php artisan serve --port=8001`

### Halaman blank/error
- Cek file `storage/logs/laravel.log`
- Pastikan folder `storage` dan `bootstrap/cache` writable:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

### Database connection error
- Cek MySQL service berjalan
- Cek kredensial di `.env`
- Pastikan database `web_broker_pertanian` sudah dibuat

### Gambar tidak muncul
- Saat ini menggunakan emoji placeholder
- Upload gambar akan ditambahkan di Fase 2

## 🔜 Yang Akan Ditambahkan (Fase 2)

1. **Dashboard Admin**
   - Login/Logout
   - CRUD Komoditas (termasuk upload gambar)
   - CRUD Kategori
   - Kelola Permintaan Penawaran
   - Pengaturan Situs

2. **Notifikasi**
   - Email saat ada permintaan baru
   - Konfirmasi email ke pembeli

3. **Upload Gambar**
   - Upload foto komoditas
   - Multiple images
   - Image optimization

4. **Export Data**
   - Export permintaan ke Excel
   - Generate PDF

## 📞 Butuh Bantuan?

Jika ada pertanyaan atau error:
1. Cek file `README.md` untuk dokumentasi lengkap
2. Cek `storage/logs/laravel.log` untuk error log
3. Hubungi developer

## 🎉 Website Sudah Siap!

Server sedang berjalan di: **http://127.0.0.1:8000**

Fitur yang bisa dicoba:
- ✅ Lihat homepage dengan komoditas unggulan
- ✅ Browse katalog komoditas dengan filter
- ✅ Klik detail produk
- ✅ Isi form permintaan penawaran
- ✅ Cek halaman Tentang dan Kontak
- ✅ Test responsiveness di mobile

**Selamat mencoba! 🌾**
