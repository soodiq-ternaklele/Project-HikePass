# HikePass

Sistem pemesanan tiket pendakian gunung berbasis web. Project ini memenuhi
tugas **Pemrograman Web Pertemuan 1-13**: mulai dari Product Canvas, HTML/CSS
responsif, JavaScript/DOM, API, PHP procedural, PHP OOP, arsitektur MVC,
Laravel + Database + CRUD, Controller/Routing/Validation/REST API, JWT
Authentication, **upload gambar program (Week 12)**, hingga **integrasi
frontend dengan REST API + CORS (Week 13)**.

## Fitur

- Eksplorasi gunung dan jalur pendakian
- Cek kuota & jadwal
- Booking tiket 3 langkah + simulasi pembayaran
- E-ticket dengan QR Code dan cetak/PDF
- Riwayat tiket
- Mode ranger untuk verifikasi tiket
- Mode admin untuk mengatur kuota dan status jalur
- **Mode Program (Week 13)** di SPA utama dengan login JWT (email + password)
  untuk CRUD program + upload gambar via REST API Laravel
- Responsif desktop & mobile (termasuk bottom navigation)
- REST API JSON: `php/api/gunung.php`
- PHP MVC: Model, View, Controller
- **HikePass Admin** (`hikepass-laravel/`):
  - Login & registrasi akun (session), JWT langsung terbit saat registrasi API
  - Dashboard ringkasan kuota dan tiket
  - CRUD Jalur Pendakian (gunung, kuota harian, harga tiket)
  - CRUD Tiket Pendakian + pencarian & filter status
  - **CRUD Program PresidentKu + upload gambar** (validasi `image`, `max:2048`,
    penyimpanan disk `public`, tampil via `asset('storage/...')`)
  - Controller + Routing + Validation
  - RESTful API `/api/jalur` dan `/api/programs` (JWT Bearer)
  - **Mode Program** di SPA utama (`index.html` + `program-api.js`) yang login
    JWT lalu mengonsumsi `/api/programs` untuk CRUD + upload gambar via `FormData`
  - **CORS** untuk origin frontend (`FRONTEND_URL`, default `http://localhost:3000`)

## Struktur Project

```
HikePass/
|-- index.html                     # SPA HikePass (Week 2-4 + Mode Program Week 13)
|-- style.css                      # Custom CSS + komponen responsif
|-- script.js                      # JavaScript, DOM, event, fetch API
|-- program-api.js                 # Mode Program: login JWT + CRUD /api/programs
|-- gunung.json                    # Dataset gunung (fallback API)
|-- docs/
|   `-- PRODUCT-CANVAS.md          # Deliverable Week 1
|-- postman/
|   `-- HikePass-API.postman_collection.json  # Koleksi uji API + JWT + Program + CORS
|-- php/
|   |-- index.php                  # Front controller (Week 7)
|   |-- index-array.php            # Versi procedural (Week 5)
|   |-- app/
|   |   |-- models/HikePass.php    # Model (Week 6-7)
|   |   |-- controllers/HikePassController.php
|   |   `-- views/home.php         # View
|   |-- api/gunung.php             # REST API JSON (Week 4)
|   `-- includes/{data,functions}.php
`-- hikepass-laravel/              # Laravel App (Week 9-13)
    |-- app/Models/{Jalur,Program,Ticket,User}.php
    |-- app/Http/Controllers/{AuthController,DashboardController,JalurController,ProgramController,TicketController}.php
    |-- app/Http/Controllers/Api/{AuthController,JalurApiController,ProgramApiController}.php
    |-- app/Http/Middleware/JwtMiddleware.php
    |-- config/{cors,jwt}.php
    |-- database/migrations/..._create_{jalurs,programs,tickets}_table.php
    |-- database/migrations/..._add_image_to_programs_table.php
    |-- database/seeders/{DatabaseSeeder,JalurSeeder,ProgramSeeder,TicketSeeder}.php
    |-- resources/views/{auth/*,dashboard,jalur/*,programs/*,tiket/*}
    |-- routes/{web.php,api.php}
    `-- tests/Feature/{AuthTest,JalurWebTest,JalurApiTest,ProgramWebTest,ProgramApiTest,TicketWebTest}.php
```

## Cara Menjalankan

### HikePass SPA (Week 2-4 + Mode Program Week 13)

Jalankan dari folder HikePass di port 3000 agar tidak bentrok dengan Laravel
(port 8000) dan sesuai origin CORS:

```bash
php -S localhost:3000 -t .
```

Buka <http://localhost:3000/index.html>.

> SPA memakai `php/api/gunung.php`; jika server PHP tidak aktif, otomatis
> fallback ke `gunung.json`. Semua fitur Week 2-4 tetap berjalan di port ini.

### PHP MVC & Procedural

- PHP MVC (Week 7): <http://localhost:3000/php/index.php>
- PHP Procedural (Week 5): <http://localhost:3000/php/index-array.php>

### HikePass Admin (Laravel, Week 9-13)

```bash
cd hikepass-laravel

# Jika baru clone repository (sekali saja):
# composer install
# copy .env.example .env
# php artisan key:generate

php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka:

- Login -> <http://127.0.0.1:8000/login>
- Dashboard -> <http://127.0.0.1:8000/>
- Jalur Pendakian -> <http://127.0.0.1:8000/jalur>
- Tiket Pendakian -> <http://127.0.0.1:8000/tiket>
- Program Management -> <http://127.0.0.1:8000/programs>
- REST API Jalur -> <http://127.0.0.1:8000/api/jalur>
- REST API Program -> <http://127.0.0.1:8000/api/programs>

### Mode Program — Frontend Integrasi REST API (Week 13)

Jalankan di terminal kedua (dari root project, saat Laravel berjalan di port 8000):

```bash
php -S localhost:3000 -t .
```

Buka <http://localhost:3000/index.html>, pilih **🔐 Mode: Program** pada dropdown
mode, lalu login dengan akun demo (`user@example.com` / `password`). Setelah
login berhasil, kelola program (tambah/edit/hapus + upload gambar) langsung di
dalam SPA HikePass.

- Tanpa token valid, Mode Program hanya menampilkan form login (email/username +
  password).
- Frontend memanggil `http://127.0.0.1:8000/api` dengan header
  `Authorization: Bearer <token>`; token disimpan di `localStorage` sampai
  logout/kedaluwarsa.
- Origin `http://localhost:3000` diizinkan lewat `config/cors.php`
  (`FRONTEND_URL` di `.env`).
- Base URL API dapat diganti lewat query string, misalnya
  <http://localhost:3000/index.html?api=http://127.0.0.1:8001>.

Detail lengkap (endpoint, contoh curl, checklist task, CORS, upload gambar,
konfigurasi MySQL): lihat [`hikepass-laravel/README.md`](hikepass-laravel/README.md).

### REST API lama (Week 4)

Dengan server SPA berjalan di port 3000:

```bash
GET http://localhost:3000/php/api/gunung.php
GET http://localhost:3000/php/api/gunung.php?status=Open
GET http://localhost:3000/php/api/gunung.php?q=semeru
```

## Alur MVC

```
Request
  -> php/index.php                 (front controller)
       -> HikePassController       (menerima request, menyiapkan data)
            -> HikePass (Model)    (mengelola data)
                 -> app/views/home.php (menampilkan HTML)
```

## Pemenuhan Task Week 1-13

| Week | Task | Implementasi |
|---|---|---|
| 1 | Product Canvas + GitHub | `docs/PRODUCT-CANVAS.md`, repo Git |
| 2 | HTML semantic, CSS, responsive | `index.html`, `style.css`, mobile bottom nav |
| 3 | JavaScript, DOM, event | `script.js` (tab, modal, booking, QR, toast) |
| 4 | API, fetch, JSON, loading/error | `php/api/gunung.php`, `fetchGunungData()` |
| 5 | PHP procedural | `php/index-array.php` |
| 6 | PHP OOP + encapsulation | `php/app/models/HikePass.php` |
| 7 | MVC | front controller + controller + model + view |
| 9 | Laravel, Migration, Model, Eloquent, CRUD | `hikepass-laravel/` - jalur, tiket & program dari database |
| 10 | Controller, Routing, Validation, REST API | `hikepass-laravel/` - controller, validasi, `/api/jalur` & `/api/programs` |
| 11 | JWT Authentication + Protected API | `hikepass-laravel/` - register/login JWT & middleware |
| 12 | Upload gambar program: migration `image`, form upload, validasi `required\|image\|max:2048`, tampil via storage | `..._add_image_to_programs_table.php`, `ProgramController`, `programs/_form.blade.php`, `programs/index.blade.php`, `storage:link` |
| 13 | CORS + integrasi frontend: `GET /api/programs`, CRUD JWT + `FormData`, render JSON | `config/cors.php`, `index.html` (Mode Program + login JWT), `program-api.js`, `ProgramApiController` |

## Pengujian

### PHP manual

```bash
php -l php/index.php
php -l php/app/controllers/HikePassController.php
php -l php/app/models/HikePass.php
php -l php/app/views/home.php
php -l php/api/gunung.php
```

Target: semua halaman PHP HTTP 200, data gunung tampil dari API, layout 390px
tanpa horizontal overflow, booking/e-ticket/ranger/admin berjalan tanpa error.

### Laravel (Week 9-13)

```bash
cd hikepass-laravel
php artisan test
```

68 test / 262 assertion mencakup registrasi/login/logout web, CRUD jalur &
tiket, pencarian/filter, validasi, CRUD program web + upload gambar (validasi
gambar & ukuran, ganti/hapus file), registrasi API + JWT, protected API, CRUD
API jalur & program (termasuk multipart `_method=PUT` dan alias field `gambar`),
CORS preflight & header origin, serta status code 200/201/401/404/422.

## Akun Demo

| Keperluan | Email | Password |
|---|---|---|
| Login panel & JWT Laravel (member) | `user@example.com` | `password` |
| Admin pengelolaan jalur | `admin@example.com` | `password` |

Akun baru bisa dibuat lewat halaman `/register` atau `POST /api/register`.
Registrasi API langsung mengembalikan JWT tanpa perlu login ulang.

## Catatan Database

Laravel memakai **SQLite** secara default agar langsung bisa dijalankan tanpa
server database. Untuk lab dengan **MySQL (XAMPP/Laragon)**, ubah `.env` sesuai
petunjuk di `hikepass-laravel/README.md` lalu jalankan
`php artisan migrate --seed` dan `php artisan storage:link`.
