# HikePass

Sistem pemesanan tiket pendakian gunung berbasis web. Project ini dibuat untuk
memenuhi tugas **Pemrograman Web Pertemuan 1–11**: mulai dari Product Canvas,
HTML/CSS responsif, JavaScript/DOM, API, PHP procedural, PHP OOP, arsitektur MVC,
sampai **Laravel + Database + CRUD + REST API + JWT Authentication**.

## Fitur

- Eksplorasi gunung dan jalur pendakian
- Cek kuota & jadwal
- Booking tiket 3 langkah + simulasi pembayaran
- E-ticket dengan QR Code dan cetak/PDF
- Riwayat tiket
- Mode ranger untuk verifikasi tiket
- Mode admin untuk mengatur kuota dan status jalur
- Responsif desktop & mobile (termasuk bottom navigation)
- REST API JSON: `php/api/gunung.php`
- PHP MVC: Model, View, Controller
- **HikePass Admin** (`hikepass-laravel/`):
  - Login & registrasi akun (session), JWT langsung terbit saat registrasi API
  - Dashboard ringkasan kuota dan tiket
  - CRUD Jalur Pendakian (gunung, kuota harian, harga tiket)
  - CRUD Tiket Pendakian + pencarian & filter status
  - Controller + Routing + Validation
  - RESTful API `/api/jalur` (alias `/api/programs`)
  - Protected API dengan Bearer token

## Struktur Project

```
HikePass/
├── index.html                     # Frontend SPA (Week 2–4)
├── style.css                      # Custom CSS + komponen responsif
├── script.js                      # JavaScript, DOM, event, fetch API
├── gunung.json                    # Dataset gunung (fallback API)
├── docs/
│   └── PRODUCT-CANVAS.md          # Deliverable Week 1
├── postman/
│   └── HikePass-API.postman_collection.json            # Koleksi uji API + JWT
├── php/
│   ├── index.php                  # Front controller (Week 7)
│   ├── index-array.php            # Versi procedural (Week 5)
│   ├── app/
│   │   ├── models/
│   │   │   └── HikePass.php       # Model (Week 6–7)
│   │   ├── controllers/
│   │   │   └── HikePassController.php
│   │   └── views/
│   │       └── home.php           # View
│   ├── api/
│   │   └── gunung.php             # REST API JSON (Week 4)
│   └── includes/
│       ├── data.php
│       └── functions.php
└── hikepass-laravel/              # Laravel App (Week 9–11)
    ├── app/Models/{Jalur,Ticket}.php
    ├── app/Http/Controllers/{AuthController,DashboardController,JalurController,TicketController}.php
    ├── app/Http/Controllers/Api/{AuthController,JalurApiController}.php
    ├── app/Http/Middleware/JwtMiddleware.php
    ├── database/migrations/..._create_{jalurs,tickets}_table.php
    ├── resources/views/{auth/*,dashboard,jalur/*,tiket/*}
    ├── routes/{web.php,api.php}
    └── tests/Feature/{AuthTest,JalurWebTest,JalurApiTest,TicketWebTest}.php
```

## Cara Menjalankan

### Frontend (HTML/JS)

Jalankan dari folder HikePass agar `fetch()` bekerja:

```bash
php -S 127.0.0.1:8000 -t .
```

Buka <http://127.0.0.1:8000/index.html>.

> Frontend memakai `php/api/gunung.php`; jika server PHP tidak aktif, otomatis
> fallback ke `gunung.json`.

### PHP MVC

Buka <http://127.0.0.1:8000/php/index.php>.

### PHP Procedural (referensi Week 5)

Buka <http://127.0.0.1:8000/php/index-array.php>.

### HikePass Admin (Laravel, Week 9–11)

```bash
cd hikepass-laravel
php artisan migrate --seed
php artisan serve
```

Buka:

- Login → <http://127.0.0.1:8000/login>
- Dashboard → <http://127.0.0.1:8000/>
- Jalur Pendakian → <http://127.0.0.1:8000/jalur>
- Tiket Pendakian → <http://127.0.0.1:8000/tiket>
- REST API → <http://127.0.0.1:8000/api/jalur>

Akun demo: **user@example.com** / **password**. Akun baru bisa dibuat lewat
halaman `/register` atau `POST /api/register` (langsung menerima JWT).

Detail lengkap (endpoint, contoh curl, checklist task, konfigurasi MySQL):
lihat [`hikepass-laravel/README.md`](hikepass-laravel/README.md).

> Catatan: server Laravel dan frontend SPA memakai port yang sama (8000).
> Jalankan salah satu, atau ganti port dengan `php artisan serve --port=8001`.

### REST API lama (Week 4)

```bash
GET http://127.0.0.1:8000/php/api/gunung.php
GET http://127.0.0.1:8000/php/api/gunung.php?status=Open
GET http://127.0.0.1:8000/php/api/gunung.php?q=semeru
```

## Alur MVC

```
Request
  → php/index.php                 (front controller)
       → HikePassController       (menerima request, menyiapkan data)
            → HikePass (Model)    (mengelola data)
                 → app/views/home.php (menampilkan HTML)
```

## Pemenuhan Task Week 1–11

| Week | Task | Implementasi |
|---|---|---|
| 1 | Product Canvas + GitHub | `docs/PRODUCT-CANVAS.md`, repo Git |
| 2 | HTML semantic, CSS, responsive | `index.html`, `style.css`, mobile bottom nav |
| 3 | JavaScript, DOM, event | `script.js` (tab, modal, booking, QR, toast) |
| 4 | API, fetch, JSON, loading/error | `php/api/gunung.php`, `fetchGunungData()` |
| 5 | PHP procedural | `php/index-array.php` |
| 6 | PHP OOP + encapsulation | `php/app/models/HikePass.php` |
| 7 | MVC | front controller + controller + model + view |
| 9 | Laravel, Migration, Model, Eloquent, CRUD | `hikepass-laravel/` — jalur & tiket dari database |
| 10 | Controller, Routing, Validation, REST API | `hikepass-laravel/` — controller, validasi, `/api/jalur` |
| 11 | JWT Authentication + Protected API | `hikepass-laravel/` — register/login JWT & middleware |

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

### Laravel (Week 9–11)

```bash
cd hikepass-laravel
php artisan test
```

42 test mencakup registrasi/login/logout web, CRUD jalur & tiket, pencarian/
filter, validasi, registrasi API + JWT, protected API, dan status code
(200/201/401/404/422).

## Akun Demo

| Keperluan | Email | Password |
|---|---|---|
| Login panel & JWT Laravel | `user@example.com` | `password` |

Akun baru bisa dibuat lewat halaman `/register` atau `POST /api/register`.
Registrasi API langsung mengembalikan JWT tanpa perlu login ulang.

## Catatan Database

Laravel memakai **SQLite** secara default agar langsung bisa dijalankan tanpa
server database. Untuk lab dengan **MySQL (XAMPP/Laragon)**, ubah `.env` sesuai
petunjuk di `hikepass-laravel/README.md` lalu jalankan `php artisan migrate --seed`.
