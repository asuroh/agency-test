# Courier API (Laravel 8)

REST API CRUD untuk master data **Kurir (`couriers`)**.

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

## Menjalankan Test

Project ini menggunakan SQLite *in-memory* untuk pengujian otomatis (`tests/Feature/CourierTest.php`):

```bash
php artisan test
# atau spesifik modul kurir:
php artisan test --filter=CourierTest
```

Skenario yang diuji di `CourierTest`:
- `index`: pagination, default sort berdasarkan `name`, override sort berdasarkan `created_at`, pencarian multi-kata (`?search=budi+agung`), dan filter level (`?level=2,3`).
- `show`: mengembalikan seluruh data kurir.
- `store` & `update`: validasi input (`422` jika tidak valid) dan verifikasi data tersimpan di database.
- `destroy`: verifikasi data terhapus dari database.

## Endpoint API

| Method | Endpoint | Keterangan |
|---|---|---|
| `GET` | `/api/couriers` | Daftar kurir (paginated, default sort `name` ASC) |
| `POST` | `/api/couriers` | Tambah kurir baru |
| `GET` | `/api/couriers/{id}` | Detail kurir |
| `PUT/PATCH` | `/api/couriers/{id}` | Perbarui data kurir |
| `DELETE` | `/api/couriers/{id}` | Hapus kurir |

### Query Parameter `GET /api/couriers`

- `?page=1&per_page=15` — Pagination
- `?search=budi+agung` — Pencarian multi-kata (cocok dengan `Budiono Hadi Agung`)
- `?level=2,3` — Filter berdasarkan level kurir (`1–5`, dipisah koma)
- `?sort_by=created_at&sort_dir=desc` — Override pengurutan berdasarkan tanggal didaftarkan (default: `name` ASC)


## Dokumentasi API (Swagger)

Jalankan server lokal terlebih dahulu:

```bash
php artisan serve
```

Lalu buka Swagger UI di browser:

- `http://127.0.0.1:8000/api/documentation`

Jika mengubah anotasi OpenAPI, generate ulang dokumentasi dengan:

```bash
php artisan l5-swagger:generate
```
