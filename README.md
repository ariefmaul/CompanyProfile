# Company Profile CMS

Aplikasi **Company Profile CMS** adalah website company profile berbasis **Laravel 13** untuk menampilkan profil perusahaan, layanan, produk, portofolio, tim, testimonial, sejarah perusahaan, dan halaman statis lain yang dikelola dari panel admin.

Aplikasi ini dirancang sebagai:

- **Website company profile publik** untuk pengunjung
- **CMS/admin panel** untuk mengelola konten dari database
- **Sistem role & permission** untuk membedakan akses super admin dan admin konten
- **Sistem upload media** untuk gambar/logo/thumbnail/galeri

## Fitur utama

- Halaman publik dinamis dari database
- Panel admin untuk CRUD konten CMS
- Manajemen:
  - Company profile
  - Contact settings
  - Brand settings
  - SEO settings
  - Vision & mission
  - Company history
  - Logo philosophy
  - Products
  - Services
  - Portfolio
  - Team members
  - Testimonials
- Upload gambar dan media
- Role & permission menggunakan Spatie
- Tracking visitor melalui middleware
- UI admin berbasis Tailwind CSS + Alpine.js + Flowbite

## Teknologi yang dipakai

- Laravel 13
- PHP 8.3+
- MySQL / MariaDB
- Tailwind CSS
- Alpine.js
- Vite
- Spatie Laravel Permission
- Spatie Laravel Medialibrary

## Struktur aplikasi singkat

- `routes/web.php` — routing publik, profile, dan admin
- `config/cms.php` — konfigurasi resource CMS
- `resources/views/pages/show.blade.php` — halaman publik dinamis
- `resources/views/admin/resources/` — tampilan admin CRUD generik
- `app/Http/Controllers/Admin/ResourceController.php` — logika CRUD CMS
- `database/seeders/RolesAndPermissionsSeeder.php` — seed role, permission, dan akun awal

## Kebutuhan instalasi

Pastikan perangkat Anda sudah terpasang:

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- MySQL / MariaDB
- Git

## Instalasi dari GitHub

### 1) Clone repository

```bash
git clone https://github.com/USERNAME/CompanyProfile.git
cd CompanyProfile
```

Ganti `USERNAME/CompanyProfile` dengan URL repository GitHub Anda.

### 2) Install dependency PHP

```bash
composer install
```

### 3) Install dependency frontend

```bash
npm install
```

### 4) Siapkan file environment

```bash
copy .env.example .env
```

Lalu atur konfigurasi database di file `.env`:

```env
APP_NAME="Company Profile"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=company_profile
DB_USERNAME=root
DB_PASSWORD=
```

### 5) Generate application key

```bash
php artisan key:generate
```

### 6) Jalankan migrasi dan seeder

```bash
php artisan migrate --seed
```

Seeder akan membuat:

- role `super-admin`
- role `admin-content`
- permission CMS
- akun admin awal
- data dasar company profile dan setting awal

### 7) Buat symbolic link storage

```bash
php artisan storage:link
```

### 8) Build asset frontend

Untuk production atau hasil build final:

```bash
npm run build
```

Jika sedang development, gunakan:

```bash
npm run dev
```

### 9) Jalankan aplikasi

```bash
php artisan serve
```

Lalu buka:

```text
http://localhost:8000
```

## Cara cepat setup

Jika Anda sudah menyiapkan file `.env` dan database, Anda juga bisa memakai script bawaan Composer:

```bash
composer run setup
```

Script ini akan menjalankan instalasi dependency, generate key, migrasi, dan build asset.

## Akun login awal

Setelah seed dijalankan, tersedia akun bawaan:

### Super Admin
- Email: `admin@joanna.test`
- Password: `password`

### Content Admin
- Email: `content@joanna.test`
- Password: `password`

> Setelah login pertama, sangat disarankan mengganti password bawaan.

## Cara penggunaan

### Untuk pengunjung

- Buka website utama
- Navigasi ke halaman seperti About, Services, Products, Portfolio, Contact, dan lain-lain
- Konten halaman diambil dari data CMS

### Untuk admin

1. Login menggunakan akun admin
2. Buka panel admin
3. Kelola data melalui menu CMS di sidebar
4. Tambah, ubah, atau hapus konten sesuai kebutuhan
5. Upload gambar bila field mendukung media

### Menu admin yang tersedia

- Company Information
- Contact Information
- Brand Settings
- SEO Settings
- Visions
- Missions
- Company History
- Logo Philosophy
- Products
- Services
- Portfolio
- Team Members
- Testimonials

### Profile settings

Halaman profil pengguna tersedia di:

```text
/profile
```

Di halaman ini pengguna dapat:

- mengubah nama dan email
- mengganti password
- menghapus akun

## Alur kerja admin CMS

- Data resource diatur dari `config/cms.php`
- Panel admin membaca konfigurasi tersebut secara otomatis
- Form create/edit mengikuti field dan rule yang sudah didefinisikan
- Gambar disimpan ke storage dan ditampilkan melalui layanan media Laravel

## Tips development

- Gunakan `npm run dev` saat mengerjakan frontend
- Gunakan `php artisan test` untuk menjalankan test suite
- Gunakan `php artisan optimize:clear` jika cache konfigurasi atau view terasa tidak sinkron

## Testing

```bash
php artisan test
```

## Catatan

- Aplikasi ini menggunakan role-based access control
- Beberapa halaman publik bergantung pada data CMS yang ada di database
- Jika gambar tidak muncul di Windows/Laragon, pastikan `php artisan storage:link` sudah dijalankan

## Lisensi

Proyek ini menggunakan lisensi MIT.
