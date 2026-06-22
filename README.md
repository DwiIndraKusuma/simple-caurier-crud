# Kurir App — REST API

Mini project Laravel 12 untuk mengelola master data Kurir/Courier. Dibuat sebagai bagian dari technical test, fokus pada CRUD sederhana dengan fitur pencarian, filter, sorting, dan pagination.

## Tech Stack

- **PHP** 8.2.12
- **Laravel** 12
- **MySQL** 8.0.31
- **Laragon** (local development environment)

## Fitur

- CRUD lengkap untuk data Kurir
- Pagination pada listing data
- Sorting default berdasarkan nama, bisa di-override ke tanggal registrasi
- Pencarian nama kurir (mendukung multi-kata, tidak harus berurutan)
- Filter berdasarkan level kurir (mendukung multiple level)
- Validasi input lengkap untuk create & update
- Error handling untuk kegagalan tak terduga di luar validasi
- Unit/feature test untuk seluruh endpoint

## Struktur Data Kurir

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama kurir |
| `phone` | string | Nomor telepon |
| `email` | string, nullable, unique | Email kurir |
| `level` | tinyint (1-5) | Level kurir |
| `vehicle_type` | string, nullable | Jenis kendaraan (Motor/Mobil) |
| `license_plate` | string, nullable | Plat nomor kendaraan |
| `registered_at` | date | Tanggal kurir didaftarkan |
| `created_at` / `updated_at` | timestamp | Timestamp otomatis Laravel |

Kolom `name`, `level`, dan `registered_at` diberi index karena dipakai untuk sorting dan filtering pada endpoint listing. Kolom `email` memiliki index otomatis dari constraint `unique`.

## Instalasi & Setup

```bash
git clone <repository-url>
cd kurir-app
composer install
```

Salin file environment dan sesuaikan koneksi database:

```bash
cp .env.example .env
```

Atur bagian database di `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kurir_app
DB_USERNAME=root
DB_PASSWORD=
```

Generate application key, lalu migrate:

```bash
php artisan key:generate
php artisan migrate
```

Jalankan server lokal:

```bash
php artisan serve
```

API akan berjalan di `http://127.0.0.1:8000`.

## API Endpoints

Base URL: `/api/couriers`

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/couriers` | List data kurir (pagination, search, filter, sort) |
| GET | `/api/couriers/{id}` | Detail satu kurir |
| POST | `/api/couriers` | Tambah kurir baru |
| PUT/PATCH | `/api/couriers/{id}` | Update data kurir |
| DELETE | `/api/couriers/{id}` | Hapus kurir |

### GET `/api/couriers`

Query parameter yang didukung:

| Parameter | Contoh | Keterangan |
|---|---|---|
| `search` | `?search=budi+agung` | Cari nama kurir, mendukung multi-kata (match parsial, tidak harus berurutan) |
| `level` | `?level=2,3` | Filter kurir dengan level tertentu (bisa lebih dari satu, dipisah koma) |
| `sort` | `?sort=registered_at` | Override sorting default (nama) menjadi berdasarkan tanggal registrasi |

Default tanpa parameter apa pun: hasil diurutkan berdasarkan `name` (A-Z), dengan pagination 10 data per halaman.

**Contoh kombinasi:**
```
GET /api/couriers?search=budi&level=2,3&sort=registered_at&page=2
```

**Contoh response:**
```json
{
  "current_page": 1,
  "data": [
    {
      "id": 1,
      "name": "Andi Saputra",
      "phone": "081234567890",
      "email": "andi@example.com",
      "level": 3,
      "vehicle_type": "Motor",
      "license_plate": "AB1234CD",
      "registered_at": "2026-01-15",
      "created_at": "2026-06-01T08:00:00.000000Z",
      "updated_at": "2026-06-01T08:00:00.000000Z"
    }
  ],
  "per_page": 10,
  "total": 1
}
```

### GET `/api/couriers/{id}`

Mengembalikan seluruh data satu kurir. Mengembalikan `404` otomatis jika id tidak ditemukan (route model binding).

### POST `/api/couriers`

**Body (JSON):**
```json
{
  "name": "Joko Susanto",
  "phone": "081234567890",
  "email": "joko@example.com",
  "level": 3,
  "vehicle_type": "Motor",
  "license_plate": "AB1234CD",
  "registered_at": "2026-01-15"
}
```

**Validasi:**
| Field | Aturan |
|---|---|
| `name` | required, string, max 255 |
| `phone` | required, string, max 20 |
| `email` | nullable, email, max 255, unique |
| `level` | required, integer, antara 1-5 |
| `vehicle_type` | nullable, string, max 50 |
| `license_plate` | nullable, string, max 20 |
| `registered_at` | required, date |

Response sukses: `201 Created`. Response gagal validasi: `422 Unprocessable Entity` (format error standar Laravel).

### PUT/PATCH `/api/couriers/{id}`

Body dan aturan validasi sama seperti `POST`, kecuali rule `unique` pada email mengecualikan data milik kurir yang sedang diupdate.

Response sukses: `200 OK`.

### DELETE `/api/couriers/{id}`

Menghapus data kurir. Response sukses: `200 OK` dengan pesan konfirmasi. Mengembalikan `404` otomatis jika id tidak ditemukan.

## Error Handling

- **422** — Validasi gagal, ditangani otomatis oleh Laravel (`ValidationException`), berisi detail field yang error.
- **404** — Data dengan id terkait tidak ditemukan, ditangani otomatis oleh route model binding.
- **500** — Kegagalan tak terduga saat menyimpan/memperbarui data (misal masalah koneksi database). Detail teknis error hanya ditampilkan jika `APP_DEBUG=true`.

## Testing

Project ini menggunakan SQLite in-memory untuk testing agar cepat dan tidak mengganggu database utama.

Pastikan ekstensi `pdo_sqlite` aktif di `php.ini`, lalu jalankan:

```bash
php artisan test
```

Test yang dicakup (`tests/Feature/CourierControllerTest.php`):

- Listing data dengan pagination dan sorting default (nama)
- Override sorting berdasarkan tanggal registrasi
- Pencarian nama dengan multi-kata
- Filter berdasarkan level (multiple)
- Menampilkan detail kurir
- Membuat data kurir baru beserta penyimpanan ke database
- Validasi gagal saat input tidak lengkap/valid
- Update data kurir beserta perubahan di database
- Menghapus data kurir beserta verifikasi penghapusan di database

## Catatan Pengembangan

Project ini didesain sebagai REST API murni (tanpa view/UI), sehingga seluruh interaksi dilakukan lewat endpoint `/api/couriers` menggunakan tools seperti Postman atau curl.