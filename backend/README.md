# Publishing Platform — Backend API

Laravel 11 REST API dengan JWT Authentication untuk manajemen Books, Authors, dan Publishers.

## Tech Stack
- **Framework**: Laravel 11
- **Database**: MySQL / PostgreSQL
- **Authentication**: JWT (tymon/jwt-auth)
- **Documentation**: Swagger via l5-swagger
- **ORM**: Eloquent

## Prerequisites
- PHP >= 8.2
- Composer
- MySQL 8.0 atau PostgreSQL 14+

## Instalasi & Setup

### 1. Clone & Install Dependencies
```bash
cd backend
composer install
```

### 2. Konfigurasi Environment
```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

Edit `.env` sesuai konfigurasi database kamu:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=publishing_platform
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Jalankan Migrasi & Seeder
```bash
php artisan migrate
php artisan db:seed
```

### 4. Jalankan Server
```bash
php artisan serve
```
API akan berjalan di: `http://localhost:8000`

## Demo Credentials
Setelah seeder dijalankan:
| Email | Password | Role |
|---|---|---|
| admin@example.com | password | Admin |
| demo@example.com | password | Demo User |

## API Endpoints

### Authentication
| Method | Endpoint | Description |
|---|---|---|
| POST | /api/auth/register | Register user baru |
| POST | /api/auth/login | Login & dapat JWT token |
| POST | /api/auth/logout | Logout (invalidate token) |
| POST | /api/auth/refresh | Refresh JWT token |
| GET  | /api/auth/me | Get authenticated user |

### Authors (requires auth)
| Method | Endpoint | Description |
|---|---|---|
| GET | /api/authors | List authors (pagination, filter, sort) |
| POST | /api/authors | Create author |
| GET | /api/authors/{id} | Get author detail |
| PUT | /api/authors/{id} | Update author |
| DELETE | /api/authors/{id} | Delete author |

### Publishers (requires auth)
| Method | Endpoint | Description |
|---|---|---|
| GET | /api/publishers | List publishers |
| POST | /api/publishers | Create publisher |
| GET | /api/publishers/{id} | Get publisher detail |
| PUT | /api/publishers/{id} | Update publisher |
| DELETE | /api/publishers/{id} | Delete publisher |

### Books (requires auth)
| Method | Endpoint | Description |
|---|---|---|
| GET | /api/books | List books (pagination, filter, sort) |
| POST | /api/books | Create book |
| GET | /api/books/{id} | Get book detail |
| PUT | /api/books/{id} | Update book |
| DELETE | /api/books/{id} | Delete book |

## Query Parameters (List Endpoints)

### Books
- `search` — cari berdasarkan title/isbn/description
- `author_id` — filter by author
- `publisher_id` — filter by publisher
- `genre` — filter by genre
- `language` — filter by language
- `price_min`, `price_max` — filter by price range
- `sort_by` — `title|price|published_date|created_at|pages|stock`
- `sort_dir` — `asc|desc`
- `per_page` — items per page (max 100, default 10)

### Authors
- `search` — cari berdasarkan name/email/nationality
- `nationality` — filter by nationality
- `sort_by` — `name|email|created_at|nationality`

### Publishers
- `search` — cari berdasarkan name/email/address
- `established_year` — filter by year
- `sort_by` — `name|email|established_year|created_at`

## API Response Format

### Success
```json
{
  "status": true,
  "message": "Success",
  "data": { ... }
}
```

### Paginated
```json
{
  "status": true,
  "message": "Success",
  "data": [ ... ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 50,
    "last_page": 5
  },
  "links": { ... }
}
```

### Error
```json
{
  "status": false,
  "message": "Error message",
  "errors": { ... }
}
```

## API Documentation (Swagger)
```bash
php artisan l5-swagger:generate
```
Buka: `http://localhost:8000/api/documentation`

## Menjalankan dengan Docker
```bash
# Dari root project
docker-compose up -d

# Masuk ke container backend
docker exec -it publishing_backend bash
php artisan migrate --seed
```

## Testing
```bash
php artisan test
# atau
./vendor/bin/phpunit
```
