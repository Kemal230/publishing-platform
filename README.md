# Publishing Platform — Full Stack Laravel

Platform digital untuk manajemen katalog Buku, Penulis, dan Penerbit.

## Stack
| Layer     | Technology                          |
|-----------|-------------------------------------|
| Backend   | Laravel 11 + JWT Auth + Swagger     |
| Frontend  | Laravel 11 + Blade + TailwindCSS    |
| Database  | MySQL 8.0 / PostgreSQL              |
| Container | Docker + docker-compose             |

## Struktur Proyek
```
publishing-platform/
├── backend/          ← Laravel REST API (port 8000)
├── frontend/         ← Laravel Blade Frontend (port 8080)
└── docker-compose.yml
```

---

## 🚀 Quick Start — Manual (Tanpa Docker)

### 1. Setup Database
Buat database MySQL:
```sql
CREATE DATABASE publishing_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Setup Backend API
```bash
cd backend
composer install
cp .env.example .env

# Edit .env: isi DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan jwt:secret

php artisan migrate
php artisan db:seed

php artisan serve          # jalan di http://localhost:8000
```

### 3. Setup Frontend
```bash
cd frontend
composer install
cp .env.example .env

# Edit .env: API_BASE_URL=http://localhost:8000/api
php artisan key:generate

php artisan serve --port=8080   # jalan di http://localhost:8080
```

### 4. Buka Browser
- **Frontend**: http://localhost:8080
- **Backend API Docs (Swagger)**: http://localhost:8000/api/documentation

### 5. Login
| Email | Password |
|---|---|
| admin@example.com | password |
| demo@example.com  | password |

---

## 🐳 Quick Start — Docker

```bash
# Clone project, lalu:
docker-compose up -d --build

# Inisialisasi backend (first time)
docker exec -it publishing_backend bash -c "php artisan key:generate && php artisan jwt:secret && php artisan migrate --seed"

# Akses
# Frontend:  http://localhost:8080
# Backend:   http://localhost:8000
# MySQL:     localhost:3306
```

---

## 📋 API Endpoints

### Auth
```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/logout       (requires token)
POST   /api/auth/refresh      (requires token)
GET    /api/auth/me           (requires token)
```

### Authors (requires token)
```
GET    /api/authors
POST   /api/authors
GET    /api/authors/{id}
PUT    /api/authors/{id}
DELETE /api/authors/{id}
```

### Publishers (requires token)
```
GET    /api/publishers
POST   /api/publishers
GET    /api/publishers/{id}
PUT    /api/publishers/{id}
DELETE /api/publishers/{id}
```

### Books (requires token)
```
GET    /api/books
POST   /api/books
GET    /api/books/{id}
PUT    /api/books/{id}
DELETE /api/books/{id}
```

---

## 📄 API Documentation
Import `backend/publishing-platform.postman_collection.json` ke Postman.

Atau gunakan Swagger UI setelah menjalankan:
```bash
php artisan l5-swagger:generate
# Buka: http://localhost:8000/api/documentation
```

---

## 🧪 Testing
```bash
cd backend
php artisan test
```

---

## 🔗 Relasi Database
```
users        → (auth only)
authors      → hasMany books
publishers   → hasMany books
books        → belongsTo author, belongsTo publisher
```
