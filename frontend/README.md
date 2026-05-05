# Publishing Platform — Frontend

Laravel 11 Blade frontend untuk Publishing Platform dengan TailwindCSS.

## Tech Stack
- **Framework**: Laravel 11
- **Template Engine**: Blade
- **CSS**: TailwindCSS (CDN)
- **Icons**: Font Awesome 6
- **HTTP Client**: Guzzle (untuk komunikasi ke Backend API)
- **Auth**: Session-based (JWT disimpan di session, dikirim ke API)

## Prerequisites
- PHP >= 8.2
- Composer

## Instalasi & Setup

### 1. Clone & Install Dependencies
```bash
cd frontend
composer install
```

### 2. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
API_BASE_URL=http://localhost:8000/api
```

### 3. Jalankan Frontend
```bash
php artisan serve --port=8080
```
Buka: `http://localhost:8080`

## Akun Demo
Setelah backend seeder dijalankan:
| Email | Password |
|---|---|
| admin@example.com | password |
| demo@example.com | password |

## Fitur
- ✅ Login & Register (JWT via Backend API)
- ✅ Dashboard dengan statistik
- ✅ CRUD Buku (dengan filter author, publisher, genre, bahasa, harga)
- ✅ CRUD Penulis (dengan filter kebangsaan)
- ✅ CRUD Penerbit (dengan filter tahun berdiri)
- ✅ Pagination di semua daftar
- ✅ Sorting multi-kolom
- ✅ Validasi form sisi klien dan server
- ✅ Konfirmasi modal sebelum hapus
- ✅ Flash messages (sukses & error)
- ✅ Responsive (mobile-friendly)
- ✅ Sidebar navigasi dengan active state

## Struktur Direktori
```
frontend/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── AuthorController.php
│   │   │   ├── BookController.php
│   │   │   └── PublisherController.php
│   │   └── Middleware/
│   │       ├── AuthMiddleware.php
│   │       └── GuestMiddleware.php
│   └── Services/
│       └── ApiService.php         ← HTTP client ke Backend API
├── config/
│   └── api.php                    ← API base URL config
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php          ← Layout utama (sidebar)
│   │   └── auth.blade.php         ← Layout login/register
│   ├── auth/
│   │   ├── login.blade.php
│   │   └── register.blade.php
│   ├── dashboard.blade.php
│   ├── books/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── authors/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   ├── publishers/
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── show.blade.php
│   └── components/
│       └── pagination.blade.php
└── routes/
    └── web.php
```

## Menjalankan dengan Docker
```bash
# Dari root project
docker-compose up -d
```
Frontend akan tersedia di `http://localhost:8080`
