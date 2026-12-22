# HikePass · Admin Pendakian (Laravel)

Modul Laravel untuk **HikePass**, aplikasi pemesanan tiket pendakian. Panel ini
mengelola **Jalur Pendakian** (gunung, kuota harian, harga tiket), **Tiket
Pendakian**, dan **Program PresidentKu** (dengan upload gambar), dilengkapi
**login/registrasi** untuk halaman web, **REST API** yang dilindungi JWT, serta
**Mode Program** di SPA HikePass utama (`../index.html` + `../program-api.js`)
yang mengonsumsi `/api/programs` melalui CORS.

JWT diterbitkan langsung saat pengguna mendaftar (`POST /api/register`) maupun
saat login (`POST /api/login`).

> Tab lama HikePass (SPA `index.html`/`script.js`) dan PHP MVC di folder `../php/`
> tetap berjalan seperti biasa. Integrasi Week 13 ditambahkan sebagai **Mode
> Program** terpisah di SPA utama tanpa mengubah alur fitur lama.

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
- Mode Program Week 13: section di `../index.html` + modul `../program-api.js`
- PHPUnit — 68 test, 262 assertion

---

## Cara Menjalankan

Persiapan sekali saja (dari folder `hikepass-laravel`):

```bash
cd hikepass-laravel

# Jika baru clone repository:
# composer install
# copy .env.example .env
# php artisan key:generate

# Aktifkan ekstensi PHP pdo_sqlite (atau pdo_mysql) dan fileinfo di php.ini.

# 1. Siapkan database + data awal (migration & seeder)
php artisan migrate --seed

# 2. Tautkan storage publik agar gambar bisa diakses lewat /storage
php artisan storage:link

# 3. Jalankan server Laravel (port 8000)
php artisan serve
```

Jalankan SPA HikePass (termasuk Mode Program Week 13) di terminal kedua (dari root project):

```bash
php -S localhost:3000 -t .
```

Buka:

| Halaman | URL |
|---|---|
| Login panel | <http://127.0.0.1:8000/login> |
| Registrasi | <http://127.0.0.1:8000/register> |
| Dashboard | <http://127.0.0.1:8000/> |
| Jalur Pendakian | <http://127.0.0.1:8000/jalur> |
| Tiket Pendakian | <http://127.0.0.1:8000/tiket> |
| Program Management (panel) | <http://127.0.0.1:8000/programs> |
| REST API Jalur | <http://127.0.0.1:8000/api/jalur> |
| REST API Program | <http://127.0.0.1:8000/api/programs> |
| HikePass SPA + Mode Program (Week 13) | <http://localhost:3000/index.html> |

### Akun demo

| Field | Nilai |
|---|---|
| Email | `user@example.com` |
| Password | `password` |
| Admin jalur | `admin@example.com` / `password` |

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
- Seluruh halaman data (dashboard, jalur, tiket, program) hanya bisa dibuka
  setelah login; pengunjung diarahkan ke `/login`.

### Dashboard

Ringkasan jumlah jalur, kuota harian, kuota terpakai, tiket aktif, tabel kuota
per jalur, dan daftar tiket terbaru.

### Jalur Pendakian

CRUD jalur dengan field `nama`, `gunung`, `kuota`, `terpakai`, `harga`, `status`
(Open/Closed), dan `deskripsi`. Daftar menampilkan progres pemakaian kuota;
halaman detail merangkum sisa kuota dan harga tiket. Pengelolaan (tambah/ubah/
hapus) khusus admin.

### Tiket Pendakian

CRUD tiket dengan field `kode`, `nama_pendaki`, `gunung`, `jalur`, `tanggal`,
`jumlah_pendaki`, `harga`, dan `status` (Aktif/Selesai/Dibatalkan). Tersedia
pencarian (kode, nama pendaki, gunung) dan filter status.

### Program Management + Upload Gambar (Week 12 — Sprint 10)

- Tabel `programs` mendapatkan kolom `image` (nullable) lewat migration
  `2026_12_21_000001_add_image_to_programs_table.php`; path gambar disimpan
  relatif terhadap disk `public` (contoh: `programs/abc123.png`).
- Form tambah/edit memakai `enctype="multipart/form-data"`, input file
  `name="image"`, dan pratinjau gambar sebelum upload.
- Validasi: `image` **wajib** saat tambah (`required|image|max:2048`), dan
  **opsional** saat edit (`nullable|image|max:2048`). Maksimal 2 MB (2048 KB).
- File disimpan ke `storage/app/public/programs` lewat
  `$request->file('image')->store('programs', 'public')`, lalu diakses dengan
  `asset('storage/' . $program->image)` melalui symlink `public/storage`.
- Jika edit tanpa memilih gambar baru, gambar lama dipertahankan. Jika gambar
  diganti atau program dihapus, file gambar lama ikut dihapus dari storage.
- Daftar program menampilkan thumbnail gambar (atau placeholder "Tanpa gambar").
- API `/api/programs` menerima field `image` (kanonik) sekaligus alias `gambar`.

### Frontend REST API (Week 13 — Sprint 11)

Mode Program ada di SPA HikePass utama (`../index.html` + `../program-api.js`)
yang berjalan di origin berbeda dari API (`http://localhost:3000` vs
`http://127.0.0.1:8000`). Pengguna memilih **Mode: Program** pada dropdown mode,
lalu wajib login terlebih dahulu sebelum daftar/CRUD program dimuat:

- **Login JWT** — form email/username + password mengirim `POST /api/login`,
  token disimpan di `localStorage` dan dikirim sebagai `Authorization: Bearer <token>`;
  logout atau respons `401` menghapus token dan kembali ke form login.
- **GET `/api/programs`** — daftar program dirender sebagai kartu berisi gambar,
  nama, dan deskripsi.
- **CRUD terhubung API** — tambah (`POST` multipart `FormData`), edit
  (`POST` + `_method=PUT` multipart), hapus (`DELETE`), semuanya dengan Bearer
  token.
- **Upload gambar** — file dipilih lewat input `image` lalu dikirim lewat
  `FormData`; gambar ditampilkan dari `${API_ORIGIN}/storage/<path>`.
- **Error handling** — menampilkan pesan validasi 422 dari Laravel, sesi
  berakhir (401) mengembalikan pengguna ke form login, dan menampilkan pesan
  bila API tidak dapat dihubungi.
- **CORS** — `config/cors.php` mengizinkan origin dari `FRONTEND_URL`
  (default: `http://localhost:3000,http://127.0.0.1:3000`) untuk path `api/*`
  dengan method dan header `*`.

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
GET  /api/programs -> data program + path gambar (butuh Bearer token)
```

Token disimpan di header `Authorization: Bearer <token>` dan berlaku 60 menit.

---

## Integrasi Frontend — REST API (Week 13)

### Menjalankan

```bash
# Terminal 1 — API Laravel
cd hikepass-laravel
php artisan serve

# Terminal 2 — SPA HikePass + Mode Program (dari root project)
php -S localhost:3000 -t .
```

Buka <http://localhost:3000/index.html>, pilih **Mode: Program**, lalu login
dengan `user@example.com` / `password`.

### Konfigurasi API & CORS

- Base URL API default di `program-api.js`: `http://127.0.0.1:8000/api`
  (gambar dari `http://127.0.0.1:8000/storage`).
- Base URL dapat diganti tanpa mengedit kode lewat query string, contoh:
  <http://localhost:3000/index.html?api=http://127.0.0.1:8001>.
- Origin frontend diatur di `.env`:

  ```env
  FRONTEND_URL=http://localhost:3000,http://127.0.0.1:3000
  ```

  Pisahkan dengan koma jika ada lebih dari satu origin. Setelah mengubah
  `.env`, jalankan `php artisan config:clear` (atau `config:cache` saat
  produksi).
- Update multipart dari frontend memakai `POST /api/programs/{id}` dengan field
  `_method=PUT` karena PHP tidak mem-parsing body multipart pada method `PUT`.
  Laravel melakukan method spoofing sehingga rute `PUT` tetap yang dieksekusi.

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
│   │   │   ├── ProgramController.php        # CRUD program + upload gambar
│   │   │   ├── TicketController.php         # CRUD + cari/filter tiket
│   │   │   └── Api/
│   │   │       ├── AuthController.php       # register/login/me + JWT
│   │   │       ├── JalurApiController.php   # REST API jalur
│   │   │       └── ProgramApiController.php # REST API program + upload
│   │   └── Middleware/
│   │       └── JwtMiddleware.php            # proteksi API
│   ├── Models/
│   │   ├── Jalur.php                        # Eloquent Model
│   │   ├── Program.php                      # Eloquent Model (image)
│   │   ├── Ticket.php                       # Eloquent Model
│   │   └── User.php
│   └── Services/
│       └── JwtService.php                   # encode/decode JWT
├── config/
│   ├── cors.php                             # CORS untuk api/* (FRONTEND_URL)
│   └── jwt.php                              # secret & TTL token
├── database/
│   ├── migrations/
│   │   ├── ..._create_jalurs_table.php
│   │   ├── ..._create_programs_table.php
│   │   ├── ..._create_tickets_table.php
│   │   └── ..._add_image_to_programs_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php               # user demo
│       ├── JalurSeeder.php                  # 4 jalur pendakian
│       ├── ProgramSeeder.php                # 4 program awal
│       └── TicketSeeder.php                 # 3 tiket contoh
├── resources/views/
│   ├── layouts/app.blade.php                # shell panel + sidebar
│   ├── layouts/guest.blade.php              # halaman login/registrasi
│   ├── auth/{login,register}.blade.php
│   ├── dashboard.blade.php
│   ├── partials/status.blade.php            # badge status
│   ├── jalur/                               # index, create, edit, show, _form
│   ├── programs/                            # index, create, edit, _form
│   └── tiket/                               # index, create, edit, show, _form
├── routes/
│   ├── web.php                              # login/registrasi + resource jalur/tiket/programs
│   └── api.php                              # register/login/me + apiResource jalur/programs
└── tests/Feature/
    ├── AuthTest.php                         # login, registrasi, logout, proteksi
    ├── JalurWebTest.php                     # CRUD web + validasi jalur
    ├── JalurApiTest.php                     # API + JWT + status code
    ├── ProgramWebTest.php                   # CRUD web program + upload gambar
    ├── ProgramApiTest.php                   # API program + upload + JWT
    └── TicketWebTest.php                    # CRUD + filter + validasi tiket

../index.html                                # SPA HikePass + section Mode Program
../script.js                                 # script SPA lama (tab, booking, dll.)
../program-api.js                            # login JWT + CRUD /api/programs (Week 13)
```

---

## Pemenuhan Ketentuan Tugas

### Laravel, Database, Migration, Model, Eloquent, CRUD (Week 9)

| Ketentuan | Implementasi | Status |
|---|---|---|
| Migration tabel data | `..._create_jalurs_table.php`, `..._create_tickets_table.php`, `..._create_programs_table.php` | ✅ |
| Kolom `id`, `nama`, `deskripsi`, timestamps | Ada di migration jalur/program | ✅ |
| Model extends Model | `app/Models/Jalur.php`, `Program.php`, `Ticket.php` | ✅ |
| `$fillable` | Field jalur, program (termasuk `image`), tiket terdaftar di model | ✅ |
| `all()`, `find()`, `create()` | Dipakai controller, seeder & test | ✅ |
| Create / Read / Update / Delete | `JalurController`, `ProgramController`, `TicketController` + Blade | ✅ |
| Data dari database, bukan hard-code | Eloquent → view | ✅ |
| Tampilan tetap HikePass | Panel dark/emerald + logo HikePass | ✅ |
| Tidak merusak halaman lama | Tab lama SPA (eksplorasi, kuota, booking, riwayat, ranger, admin) dan folder `php/` tetap berjalan; Mode Program ditambahkan terpisah | ✅ |

### Controller, Routing & Validation (Week 10)

| Ketentuan | Implementasi | Status |
|---|---|---|
| CRUD dipindah ke Controller | `JalurController`, `ProgramController`, `TicketController` | ✅ |
| `index`, `create`, `store`, `edit`, `update`, `destroy` | Semua tersedia (+ `show` untuk jalur/tiket) | ✅ |
| Routing GET/POST/PUT/PATCH/DELETE | `routes/web.php` (`Route::resource`) | ✅ |
| Request diterima Controller | `Request $request` di `store`/`update` | ✅ |
| Validasi `required|max:100` | `validated()` — pesan Bahasa Indonesia | ✅ |
| Validasi error tampil | Ringkasan error + pesan per field di form | ✅ |
| Data valid tersimpan | Test & demo API membuktikan | ✅ |
| REST API jalur & program | `routes/api.php` (`apiResource`, nama rute `api.*`) | ✅ |
| JSON response + status code | 200, 201, 404, 422 | ✅ |

### JWT Authentication (Week 11)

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

### Upload Gambar Program (Week 12 — Sprint 10)

| Task | Ketentuan | Implementasi | Status |
|---|---|---|---|
| 01 | Tambah kolom `image` pada tabel `programs` | Migration `add_image_to_programs_table` (`string('image')->nullable()`), `image` di `$fillable` `Program` | ✅ |
| 02 | Form upload gambar + `enctype="multipart/form-data"` | `resources/views/programs/_form.blade.php` (input file `image`, pratinjau) | ✅ |
| 03 | Controller upload + validasi `required|image|max:2048` | `ProgramController` & `ProgramApiController` (`store`/`update`/`destroy`, hapus file lama) | ✅ |
| 04 | Tampilkan gambar dari storage | `ProgramController@index` + `asset('storage/' . $program->image)`, `php artisan storage:link` | ✅ |

### CORS & Integrasi Frontend (Week 13 — Sprint 11)

| Task | Ketentuan | Implementasi | Status |
|---|---|---|---|
| 01 | Konfigurasi CORS | `config/cors.php` — `paths: api/*`, `allowed_origins` dari `FRONTEND_URL` (default `http://localhost:3000,http://127.0.0.1:3000`), methods & headers `*` | ✅ |
| 02 | Frontend mengonsumsi `GET /api/programs` | `program-api.js` (Mode Program di SPA utama) — fetch dengan Bearer token, render kartu program + gambar | ✅ |
| 03 | CRUD terhubung + JSON ditampilkan + tanpa error CORS | Form tambah/edit/hapus memakai `FormData` + JWT, respons JSON ditampilkan (pesan sukses/validasi), preflight & request nyata mengembalikan `Access-Control-Allow-Origin` | ✅ |

---

## Endpoint API

Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint | Fungsi | Auth | Status sukses |
|---|---|---|---|---|
| POST | `/register` | Daftar akun, langsung dapat JWT | — | 201 |
| POST | `/login` | Login, dapat JWT | — | 200 |
| GET | `/me` | Profil pemilik token | Bearer | 200 |
| GET | `/jalur` | Semua jalur | Bearer | 200 |
| POST | `/jalur` | Buat jalur (JSON) | Bearer | 201 |
| GET | `/jalur/{id}` | Detail jalur | Bearer | 200 |
| PUT/PATCH | `/jalur/{id}` | Ubah jalur | Bearer | 200 |
| DELETE | `/jalur/{id}` | Hapus jalur | Bearer | 200 |
| GET | `/programs` | Semua program (termasuk path `image`) | Bearer | 200 |
| POST | `/programs` | Buat program (multipart, field `image`/`gambar` wajib) | Bearer | 201 |
| GET | `/programs/{id}` | Detail program | Bearer | 200 |
| PUT/PATCH | `/programs/{id}` | Ubah program (JSON, `image` opsional) | Bearer | 200 |
| POST | `/programs/{id}` + `_method=PUT` | Ubah program via multipart + gambar baru (opsional) | Bearer | 200 |
| DELETE | `/programs/{id}` | Hapus program + file gambarnya | Bearer | 200 |

Catatan:

- `/api/programs` adalah resource **Program PresidentKu** tersendiri (tabel
  `programs`), bukan alias data jalur. Nama rute API memakai prefix `api.`
  (`api.jalur.*`, `api.programs.*`) agar tidak bentrok dengan nama rute web
  (`jalur.*`, `programs.*`).
- Field gambar kanonik adalah `image`; API `/api/programs` juga menerima alias
  `gambar` untuk kompatibilitas contoh slide Week 13.
- Update multipart: gunakan `POST` dengan field `_method=PUT` (method spoofing).
- Status error: `401` (tanpa/invalid token), `404` (data tidak ditemukan),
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

# 8. Daftar program
curl.exe http://127.0.0.1:8000/api/programs `
  -H "Authorization: Bearer <token>"

# 9. Tambah program + upload gambar (multipart)
curl.exe -X POST http://127.0.0.1:8000/api/programs `
  -H "Authorization: Bearer <token>" `
  -H "Accept: application/json" `
  -F "nama=Beasiswa" `
  -F "deskripsi=Program beasiswa untuk pelajar berprestasi." `
  -F "image=@C:\path\ke\gambar.png"

# 10. Ubah program + ganti gambar (multipart + method spoofing)
curl.exe -X POST http://127.0.0.1:8000/api/programs/5 `
  -H "Authorization: Bearer <token>" `
  -H "Accept: application/json" `
  -F "_method=PUT" `
  -F "nama=Beasiswa Unggulan" `
  -F "deskripsi=Program beasiswa untuk pelajar berprestasi (diperbarui)." `
  -F "image=@C:\path\ke\gambar-baru.png"

# 11. Hapus program (file gambar ikut terhapus)
curl.exe -X DELETE http://127.0.0.1:8000/api/programs/5 `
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

`POST /api/programs` (multipart) → 201

```json
{
  "message": "Program berhasil dibuat.",
  "data": {
    "id": 5,
    "nama": "Beasiswa",
    "deskripsi": "Program beasiswa untuk pelajar berprestasi.",
    "image": "programs/abc123.png",
    "created_at": "2026-12-21T10:00:00.000000Z",
    "updated_at": "2026-12-21T10:00:00.000000Z"
  }
}
```

`POST /api/programs` tanpa gambar → 422

```json
{
  "message": "Gambar program wajib dipilih.",
  "errors": {
    "image": ["Gambar program wajib dipilih."]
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
cd hikepass-laravel
php artisan test
```

68 test / 262 assertion, mencakup:

- Halaman login/registrasi, registrasi akun, login sukses & gagal, logout.
- Pengunjung tanpa login diarahkan ke `/login`.
- CRUD web jalur (admin) + validasi required/max.
- CRUD web tiket, pencarian, filter status, dan validasi kode unik.
- CRUD web program + upload gambar (form create/edit, validasi wajib gambar,
  file bukan gambar, ukuran > 2048 KB, edit tanpa gambar baru, ganti gambar
  menghapus file lama, hapus menghapus file). Memakai `Storage::fake('public')`
  sehingga tidak mengotori storage asli.
- Registrasi API + JWT yang langsung bisa dipakai.
- API tanpa token, token invalid, token valid.
- CRUD API jalur + status 200/201/404/422.
- CRUD API program + upload gambar: field `image` & alias `gambar`, validasi
  422, multipart `_method=PUT`, update tanpa gambar mempertahankan gambar lama,
  hapus membersihkan file.
- CORS Week 13: preflight & request nyata dari origin yang diizinkan
  (`FRONTEND_URL`) membawa `Access-Control-Allow-Origin`; origin lain tidak.

> Catatan lingkungan: jika `php.ini` belum mengaktifkan ekstensi SQLite,
> hapus tanda `;` pada `extension=pdo_sqlite` dan `extension=sqlite3` di
> `php.ini`, lalu jalankan ulang `php artisan test`. Tanpa ekstensi tersebut
> akan muncul error `could not find driver`.

### Manual (Postman / Insomnia)

Import file `../postman/HikePass-API.postman_collection.json`:

1. Jalankan **Login (JWT)** pada folder **Auth** — token otomatis disimpan ke
   variable `{{token}}`.
2. Jalankan **Profil Saya** dan folder **Jalur (JWT Protected)**.
3. Jalankan folder **Program (JWT Protected + Upload Gambar)**: pilih file
   gambar pada field `image` saat menjalankan **Tambah Program**; ID program
   yang dibuat otomatis disimpan ke `{{program_id}}` untuk request Detail,
   Ubah, dan Hapus.
4. Jalankan folder **CORS Test (Week 13)** untuk memastikan preflight dari
   `http://localhost:3000` mendapat `Access-Control-Allow-Origin` yang benar.
5. Jalankan folder **Security Test** untuk melihat 401 tanpa token dan dengan
   token invalid (jalur & program).

### Manual (Mode Program — Frontend Week 13)

1. Pastikan server Laravel (`:8000`) dan SPA HikePass (`:3000` via
   `php -S localhost:3000 -t .`) berjalan serta `public/storage` sudah ditautkan.
2. Buka <http://localhost:3000/index.html>, pilih **Mode: Program**. Pastikan
   yang muncul hanya form login (data program belum dimuat).
3. Coba password salah (harus tampil error), lalu login dengan akun demo
   `user@example.com` / `password`.
4. Tambah program dengan gambar, pastikan kartu program dan gambarnya tampil.
5. Edit program dengan/tanpa mengganti gambar, lalu hapus program — pastikan
   daftar dan pesan sukses diperbarui tanpa error CORS di DevTools Console.
6. Klik **Logout** — token terhapus dan tampilan kembali ke form login.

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
php artisan storage:link
```

Struktur migration, model, controller, dan API tidak perlu diubah.

---

## Catatan Keamanan & Troubleshooting

- `JWT_SECRET` disimpan di `.env` (tidak ikut Git).
- Password user di-hash otomatis oleh cast `hashed` pada model `User`.
- Token berlaku 60 menit (`JWT_TTL`).
- Endpoint jalur dan program hanya bisa diakses dengan Bearer token yang valid.
- Halaman panel memakai session Laravel dan CSRF token pada setiap form.
- Upload gambar divalidasi sebagai gambar asli (`image`) dan dibatasi 2048 KB;
  nama file dibuat acak oleh Laravel, bukan memakai nama asli dari pengguna.
- **Gambar tidak muncul di panel/frontend**: jalankan `php artisan storage:link`
  dan pastikan file ada di `storage/app/public/programs`.
- **Error CORS di browser**: pastikan origin frontend (mis.
  `http://localhost:3000`) terdaftar di `FRONTEND_URL` pada `.env`, lalu
  jalankan `php artisan config:clear`.
- **`could not find driver` saat migrate/test**: aktifkan ekstensi
  `pdo_sqlite` (SQLite) atau `pdo_mysql` (MySQL) di `php.ini`.
