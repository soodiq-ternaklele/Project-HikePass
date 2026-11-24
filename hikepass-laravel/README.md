# HikePass · Admin Pendakian (Laravel)

Modul Laravel untuk **HikePass**, aplikasi pemesanan tiket pendakian. Panel ini
mengelola **Jalur Pendakian** (gunung, kuota harian, harga tiket) dan **Tiket
Pendakian**, dengan **login/registrasi** untuk halaman web serta **REST API**
yang dilindungi JWT.

JWT diterbitkan langsung saat pengguna mendaftar (`POST /api/register`) maupun
saat login (`POST /api/login`).

> Halaman HikePass lama (SPA `index.html`/`script.js` dan PHP MVC di folder
> `php/`) tetap berjalan seperti biasa. Modul ini ditambahkan tanpa mengubah
> halaman tersebut.

---

## Teknologi

- Laravel 13 (struktur sama dengan Laravel 12)
- PHP 8.3
- Eloquent ORM
- SQLite (default lokal, tanpa server database)
- MySQL (opsional — lihat bagian [Pakai MySQL](#pakai-mysql-xampplaragon))
- `firebase/php-jwt` untuk token JWT (HS256)
- Session auth bawaan Laravel untuk halaman web
- Tailwind CSS (CDN) + Font Awesome untuk tampilan panel
- PHPUnit — 42 test, 156 assertion

---

## Cara Menjalankan

```bash
cd hikepass-laravel

# Jika baru clone repository (sekali saja):
# composer install
# copy .env.example .env
# php artisan key:generate

# 1. Siapkan database + data awal (migration & seeder)
php artisan migrate --seed

# 2. Jalankan server
php artisan serve
```

Buka:

| Halaman | URL |
|---|---|
| Login | <http://127.0.0.1:8000/login> |
| Registrasi | <http://127.0.0.1:8000/register> |
| Dashboard | <http://127.0.0.1:8000/> |
| Jalur Pendakian | <http://127.0.0.1:8000/jalur> |
| Tiket Pendakian | <http://127.0.0.1:8000/tiket> |
| REST API | <http://127.0.0.1:8000/api/jalur> |

### Akun demo

| Field | Nilai |
|---|---|
| Email | `user@example.com` |
| Password | `password` |

Akun baru bisa dibuat lewat halaman **Registrasi** atau `POST /api/register`.
Setelah daftar, pengguna langsung masuk ke dashboard.

### Mengulang dari nol

```bash
php artisan migrate:fresh --seed
```

---

## Isi Aplikasi

### Login & Registrasi

- `/login` — masuk dengan email dan password (session).
- `/register` — buat akun baru, langsung masuk ke dashboard.
- Tombol keluar tersedia di sidebar dan header.
- Seluruh halaman data (dashboard, jalur, tiket) hanya bisa dibuka setelah
  login; pengunjung diarahkan ke `/login`.

### Dashboard

Ringkasan jumlah jalur, kuota harian, kuota terpakai, tiket aktif, tabel kuota
per jalur, dan daftar tiket terbaru.

### Jalur Pendakian

CRUD jalur dengan field `nama`, `gunung`, `kuota`, `terpakai`, `harga`, `status`
(Open/Closed), dan `deskripsi`. Daftar menampilkan progres pemakaian kuota;
halaman detail merangkum sisa kuota dan harga tiket.

### Tiket Pendakian

CRUD tiket dengan field `kode`, `nama_pendaki`, `gunung`, `jalur`, `tanggal`,
`jumlah_pendaki`, `harga`, dan `status` (Aktif/Selesai/Dibatalkan). Tersedia
pencarian (kode, nama pendaki, gunung) dan filter status.

---

## Alur Autentikasi

### Web (session)

```
POST /login     -> Auth::attempt() -> session -> dashboard
POST /register  -> User::create()  -> Auth::login() -> dashboard
POST /logout    -> session dihapus -> /login
```

### API (JWT)

```
POST /api/register -> akun dibuat -> access_token diterbitkan (201)
POST /api/login    -> kredensial dicek -> access_token diterbitkan (200)
GET  /api/me       -> profil pemilik Bearer token
GET  /api/jalur    -> data jalur (butuh Bearer token)
```

Token disimpan di header `Authorization: Bearer <token>` dan berlaku 60 menit.

---

## Struktur File Penting

```
hikepass-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           # login/registrasi/logout web
│   │   │   ├── DashboardController.php      # ringkasan dashboard
│   │   │   ├── JalurController.php          # CRUD jalur pendakian
│   │   │   ├── TicketController.php         # CRUD + cari/filter tiket
│   │   │   └── Api/
│   │   │       ├── AuthController.php       # register/login/me + JWT
│   │   │       └── JalurApiController.php   # REST API jalur
│   │   └── Middleware/
│   │       └── JwtMiddleware.php            # proteksi API
│   ├── Models/
│   │   ├── Jalur.php                        # Eloquent Model
│   │   ├── Ticket.php                       # Eloquent Model
│   │   └── User.php
│   └── Services/
│       └── JwtService.php                   # encode/decode JWT
├── database/
│   ├── migrations/
│   │   ├── ..._create_jalurs_table.php
│   │   └── ..._create_tickets_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php               # user demo
│       ├── JalurSeeder.php                  # 4 jalur pendakian
│       └── TicketSeeder.php                 # 3 tiket contoh
├── resources/views/
│   ├── layouts/app.blade.php                # shell panel + sidebar
│   ├── layouts/guest.blade.php              # halaman login/registrasi
│   ├── auth/{login,register}.blade.php
│   ├── dashboard.blade.php
│   ├── partials/status.blade.php            # badge status
│   ├── jalur/                               # index, create, edit, show, _form
│   └── tiket/                               # index, create, edit, show, _form
├── routes/
│   ├── web.php                              # login/registrasi + resource jalur/tiket
│   └── api.php                              # register/login/me + apiResource jalur
├── tests/Feature/
│   ├── AuthTest.php                         # login, registrasi, logout, proteksi
│   ├── JalurWebTest.php                     # CRUD web + validasi jalur
│   ├── JalurApiTest.php                     # API + JWT + status code
│   └── TicketWebTest.php                    # CRUD + filter + validasi tiket
└── config/jwt.php                           # secret & TTL token
```

---

## Pemenuhan Ketentuan Tugas

### Laravel, Database, Migration, Model, Eloquent, CRUD

| Ketentuan | Implementasi | Status |
|---|---|---|
| Migration tabel data | `..._create_jalurs_table.php`, `..._create_tickets_table.php` | ✅ |
| Kolom `id`, `nama`, `deskripsi`, timestamps | Ada di migration jalur | ✅ |
| Model extends Model | `app/Models/Jalur.php`, `Ticket.php` | ✅ |
| `$fillable` | Field jalur & tiket terdaftar di model | ✅ |
| `all()`, `find()`, `create()` | Dipakai controller, seeder & test | ✅ |
| Create / Read / Update / Delete | `JalurController`, `TicketController` + Blade | ✅ |
| Data dari database, bukan hard-code | Eloquent → view | ✅ |
| Tampilan tetap HikePass | Panel dark/emerald + logo HikePass | ✅ |
| Tidak merusak halaman lama | Folder `php/`, `index.html`, `script.js` tidak diubah | ✅ |

### Controller, Routing & Validation

| Ketentuan | Implementasi | Status |
|---|---|---|
| CRUD dipindah ke Controller | `JalurController`, `TicketController` | ✅ |
| `index`, `create`, `store`, `edit`, `update`, `destroy` | Semua tersedia (+ `show`) | ✅ |
| Routing GET/POST/PUT/PATCH/DELETE | `routes/web.php` (`Route::resource`) | ✅ |
| Request diterima Controller | `Request $request` di `store`/`update` | ✅ |
| Validasi `required|max:100` | `validated()` — pesan Bahasa Indonesia | ✅ |
| Validasi error tampil | Ringkasan error + pesan per field di form | ✅ |
| Data valid tersimpan | Test & demo API membuktikan | ✅ |
| REST API jalur | `routes/api.php` (`apiResource`) | ✅ |
| JSON response + status code | 200, 201, 404, 422 | ✅ |

### JWT Authentication

| Ketentuan | Implementasi | Status |
|---|---|---|
| `POST /api/register` | Akun dibuat + JWT langsung diterbitkan (201) | ✅ |
| `POST /api/login` | Verifikasi email & password, JWT (200) | ✅ |
| Password di-hash | Cast `hashed` pada model `User` | ✅ |
| Protected route | Middleware alias `jwt` | ✅ |
| Tanpa token → 401 | `Unauthenticated.` | ✅ |
| Token invalid → 401 | `Token is invalid.` | ✅ |
| Token valid → 200 | Request diteruskan ke controller | ✅ |
| Profil pemilik token | `GET /api/me` | ✅ |
| Login web | Session auth + proteksi halaman panel | ✅ |

---

## Endpoint API

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint | Fungsi | Auth | Status sukses |
|---|---|---|---|---|
| POST | `/register` | Daftar akun, langsung dapat JWT | — | 201 |
| POST | `/login` | Login, dapat JWT | — | 200 |
| GET | `/me` | Profil pemilik token | Bearer | 200 |
| GET | `/jalur` | Semua jalur | Bearer | 200 |
| POST | `/jalur` | Buat jalur | Bearer | 201 |
| GET | `/jalur/{id}` | Detail jalur | Bearer | 200 |
| PUT/PATCH | `/jalur/{id}` | Ubah jalur | Bearer | 200 |
| DELETE | `/jalur/{id}` | Hapus jalur | Bearer | 200 |

Alias kompatibilitas tugas: seluruh endpoint `/api/jalur` juga tersedia di
`/api/programs` dengan data yang sama.

Status error: `401` (tanpa/invalid token), `404` (data tidak ditemukan),
`422` (validasi gagal).

### Contoh request (PowerShell / curl.exe)

```powershell
# 1. Registrasi -> langsung dapat token
curl.exe -X POST http://127.0.0.1:8000/api/register `
  -H "Content-Type: application/json" `
  -d "{\"name\":\"Rina Pratiwi\",\"email\":\"rina@example.com\",\"password\":\"rahasia123\",\"password_confirmation\":\"rahasia123\"}"

# 2. Login -> dapat token
curl.exe -X POST http://127.0.0.1:8000/api/login `
  -H "Content-Type: application/json" `
  -d "{\"email\":\"user@example.com\",\"password\":\"password\"}"

# 3. Profil pemilik token
curl.exe http://127.0.0.1:8000/api/me `
  -H "Authorization: Bearer <token>"

# 4. Ambil daftar jalur
curl.exe http://127.0.0.1:8000/api/jalur `
  -H "Authorization: Bearer <token>"

# 5. Tambah jalur
curl.exe -X POST http://127.0.0.1:8000/api/jalur `
  -H "Content-Type: application/json" `
  -H "Authorization: Bearer <token>" `
  -d "{\"nama\":\"Tumpang\",\"gunung\":\"Gunung Semeru\",\"kuota\":30,\"harga\":30000,\"deskripsi\":\"Jalur alternatif menuju Ranu Kumbolo.\"}"

# 6. Ubah jalur
curl.exe -X PUT http://127.0.0.1:8000/api/jalur/1 `
  -H "Content-Type: application/json" `
  -H "Authorization: Bearer <token>" `
  -d "{\"nama\":\"Ranu Pane\",\"gunung\":\"Gunung Semeru\",\"kuota\":70,\"harga\":40000,\"deskripsi\":\"Kuota ditambah.\"}"

# 7. Hapus jalur
curl.exe -X DELETE http://127.0.0.1:8000/api/jalur/4 `
  -H "Authorization: Bearer <token>"
```

### Contoh response

`POST /api/register` → 201

```json
{
  "access_token": "eyJhbGciOiJIUzI1NiIs...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 2,
    "name": "Rina Pratiwi",
    "email": "rina@example.com"
  }
}
```

`POST /api/jalur` (data kosong) → 422

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "nama": ["Nama jalur wajib diisi."],
    "deskripsi": ["Deskripsi wajib diisi."]
  }
}
```

`GET /api/jalur` tanpa token → 401

```json
{ "message": "Unauthenticated." }
```

`GET /api/jalur` token invalid → 401

```json
{ "message": "Token is invalid." }
```

---

## Testing

### Otomatis

```bash
php artisan test
```

42 test / 156 assertion, mencakup:

- Halaman login/registrasi, registrasi akun, login sukses & gagal, logout.
- Pengunjung tanpa login diarahkan ke `/login`.
- CRUD web jalur + validasi required/max.
- CRUD web tiket, pencarian, filter status, dan validasi kode unik.
- Registrasi API + JWT yang langsung bisa dipakai.
- API tanpa token, token invalid, token valid.
- CRUD API + status 200/201/404/422.

### Manual (Postman / Insomnia)

Import file `../postman/HikePass-API.postman_collection.json`:

1. Jalankan **Register (JWT)** atau **Login (JWT)** — token otomatis disimpan
   ke variable `{{token}}`.
2. Jalankan **Profil Saya** dan folder **Jalur (JWT Protected)**.
3. Jalankan folder **Security Test** untuk melihat 401 tanpa token dan
   dengan token invalid.

---

## Pakai MySQL (XAMPP/Laragon)

Default project memakai SQLite agar langsung jalan. Untuk lab dengan MySQL:

1. Buat database `hikepass` di phpMyAdmin.
2. Ubah `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hikepass
DB_USERNAME=root
DB_PASSWORD=
```

3. Jalankan ulang:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

Struktur migration, model, controller, dan API tidak perlu diubah.

---

## Catatan Keamanan

- `JWT_SECRET` disimpan di `.env` (tidak ikut Git).
- Password user di-hash otomatis oleh cast `hashed` pada model `User`.
- Token berlaku 60 menit (`JWT_TTL`).
- Endpoint jalur hanya bisa diakses dengan Bearer token yang valid.
- Halaman panel memakai session Laravel dan CSRF token pada setiap form.
