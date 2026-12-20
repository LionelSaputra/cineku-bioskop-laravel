# CineKu Bioskop — Laravel 12 + Bootstrap Auth + XAMPP MySQL

Proyek latihan **Website Bioskop** untuk mata kuliah **COMP6821001 – Web Programming (BINUS)**, dirancang sederhana agar mudah dipahami dan realistis dikerjakan ulang dari nol dalam waktu **±90 menit**.

---

## 1. Pemetaan Fitur ke Papan Tulis & Materi PPT

| Kebutuhan Tugas / PPT | Implementasi di Proyek |
|---|---|
| **Auth 0–5 (Sesi 12)** — Register, Login + Logout, Forgot, Verification, Confirmation, Reset | `composer require laravel/ui` + `php artisan ui bootstrap --auth` + `Auth::routes(['verify' => true])` |
| **Home → Now Playing** | `GET /` (`MovieController@index`) menampilkan daftar film tayang dari tabel `movies` |
| **Detail Film** | `GET /movies/{movie}` (`MovieController@show`) menggunakan Route Model Binding (Sesi 8) |
| **Buy Ticket → Complete** | `POST /movies/{movie}/buy` (`TicketController@store`) dengan `@csrf`, `$request->validate()`, hitung total di server, flash session `->with('pesan', ...)` → `GET /tickets/{ticket}/complete` |
| **My Ticket + Hapus/Cancel** | `GET /my-tickets` (`TicketController@index`) + `DELETE /tickets/{ticket}` (`TicketController@destroy`, `@method('DELETE')`) dilindungi `middleware('auth')` (Sesi 8 & 11) |
| **Collection (Sesi 9)** | Ringkasan `Total Tiket` (`$tickets->sum('quantity')`) & `Total Pengeluaran` (`$tickets->sum('total_price')`) |
| **Database & Seeder** | XAMPP MySQL (`bioskop_db`), 3 tabel utama (`users`, `movies`, `tickets`), `MovieSeeder` + `DatabaseSeeder` |

---

## 2. Cara Menjalankan Proyek Ini di Lokal

1. Nyalakan **MySQL** di **XAMPP Control Panel** (port `3306`, user `root`, password kosong).
2. Pastikan database `bioskop_db` sudah ada (bisa buat lewat phpMyAdmin atau terminal MySQL).
3. Jalankan perintah berikut di folder proyek:
   ```powershell
   php artisan migrate:fresh --seed
   php artisan serve
   ```
   *(Bootstrap 5.3.3 sudah dimuat via CDN + `public/css/style.css` di `layouts/app.blade.php`, jadi bisa langsung jalan tanpa `npm run build`.)*
4. Buka browser ke **http://127.0.0.1:8000**.

### Akun Demo (dari `DatabaseSeeder`)
- **Email:** `demo@bioskop.test`
- **Password:** `password`

> **Catatan Email Verification & Forgot Password di Lokal:**  
> Di `.env`, `MAIL_MAILER=log`. Link reset password atau verifikasi email akan tercatat di `storage/logs/laravel.log` tanpa butuh server SMTP.  
> Sesuai Sesi 12 Slide 10, model `User` tidak memaksa `implements MustVerifyEmail` agar habis Register bisa langsung login & beli tiket. Jika dosen meminta verifikasi email bersifat wajib, cukup tambahkan `implements MustVerifyEmail` pada `app/Models/User.php` dan ubah middleware grup tiket menjadi `Route::middleware(['auth', 'verified'])`.

---

## 3. Panduan Pengerjaan Ulang dalam 90 Menit

### Menit 0–10: Setup Proyek & Database MySQL
1. Buat proyek Laravel:
   ```powershell
   composer create-project laravel/laravel bioskop
   cd bioskop
   ```
2. Buat database `bioskop_db` di phpMyAdmin (XAMPP).
3. Atur `.env`:
   ```env
   APP_NAME="CineKu Bioskop"
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bioskop_db
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=database
   MAIL_MAILER=log
   ```

### Menit 10–20: Pasang Login & Register Bootstrap (Sesi 12)
```powershell
composer require laravel/ui
php artisan ui bootstrap --auth
```
Di `routes/web.php`, aktifkan semua 6 fitur Auth (poin 0–5 papan tulis):
```php
Auth::routes(['verify' => true]);
```
Untuk aset Bootstrap di `resources/views/layouts/app.blade.php`, ada 2 pilihan:
- **Cara cepat & aman untuk ujian 90 menit (dipakai di proyek ini):** ganti baris `@vite(...)` di `layouts/app.blade.php` dengan Bootstrap 5.3.3 CDN + `{{ asset('css/style.css') }}` (sama seperti pola `Lat1_UTS2026_1`). Semua 6 view auth bawaan `laravel/ui` langsung tampil rapi tanpa menunggu `npm install` atau terhambat error jaringan/TLS npm.
- **Cara Vite (sesuai slide Sesi 12):** jika `npm install` lancar di perangkatmu, jalankan `npm install` lalu `npm run build` dan gunakan `@vite(['resources/sass/app.scss', 'resources/js/app.js'])`.

### Menit 20–35: Migration, Model, Relasi & Seeder
1. Generate file sekaligus:
   ```powershell
   php artisan make:model Movie -m
   php artisan make:model Ticket -m
   php artisan make:seeder MovieSeeder
   ```
2. Isi kolom migration:
   - `movies`: `title`, `genre`, `duration`, `age_rating`, `director`, `cast`, `studio`, `release_year`, `price`, `synopsis`, `poster`, `is_now_playing`
   - `tickets`: `user_id` (FK `users`), `movie_id` (FK `movies`), `booking_code` (`unique`), `show_date`, `show_time`, `quantity`, `total_price`, `status`
3. Tambahkan `$fillable` & relasi Eloquent:
   - `User` `hasMany(Ticket::class)`
   - `Movie` `hasMany(Ticket::class)`
   - `Ticket` `belongsTo(User::class)` dan `belongsTo(Movie::class)`
4. Isi `MovieSeeder` (6 film Now Playing) + panggil dari `DatabaseSeeder` (sekalian buat 1 user demo).
   > **Tips poster saat ujian:** cukup pakai `'https://picsum.photos/seed/movie1/400/600'` agar cepat. Di proyek latihan ini dipakai SVG lokal di `public/images/posters/` agar selalu rapi walau offline.
5. Jalankan migrasi & seeder:
   ```powershell
   php artisan migrate:fresh --seed
   ```

### Menit 35–55: Routes & Controllers (Sesi 8, 9, 11)
1. Generate controller:
   ```powershell
   php artisan make:controller MovieController
   php artisan make:controller TicketController
   ```
2. Daftarkan route di `routes/web.php`:
   - Public: `GET /` (`movies.index`), `GET /movies/{movie}` (`movies.show`)
   - Auth: `Auth::routes(['verify' => true])`, `GET /home` → redirect ke `tickets.index`
   - `Route::middleware('auth')->group(...)`:
     - `POST /movies/{movie}/buy` (`tickets.store`)
     - `GET /tickets/{ticket}/complete` (`tickets.complete`)
     - `GET /my-tickets` (`tickets.index`)
     - `DELETE /tickets/{ticket}` (`tickets.destroy`)
3. Tulis logic singkat di controller:
   - `MovieController`: `index()` (`where('is_now_playing', true)->get()`), `show(Movie $movie)`
   - `TicketController`:
     - `store()`: `$request->validate(...)`, hitung `$movie->price * $quantity`, buat `booking_code`, simpan, redirect ke `tickets.complete` dengan `->with('pesan', ...)`
     - `complete()`: `abort_if($ticket->user_id !== Auth::id(), 403)`
     - `index()`: ambil tiket user login + `$tickets->sum('quantity')` & `$tickets->sum('total_price')`
     - `destroy()`: `abort_if($ticket->user_id !== Auth::id(), 403)`, `$ticket->delete()`, redirect dengan flash message

### Menit 55–80: Views Bootstrap 5
Cukup buat/edit 5 file Blade utama:
1. `resources/views/layouts/app.blade.php` — Navbar (`Now Playing`, dropdown `Detail` berisi daftar film, `My Ticket`, `Login/Register` atau dropdown user + `Logout`) & Footer
2. `resources/views/movies/index.blade.php` — Banner + Grid Card film Now Playing
3. `resources/views/movies/show.blade.php` — Detail film lengkap (sutradara, studio, pemeran, jadwal tayang, sinopsis) + Form Buy Ticket (`@csrf`, `old()`, `@error`) atau tombol Login untuk guest
4. `resources/views/tickets/complete.blade.php` — Struk pembelian + Kode Booking + tombol ke My Ticket
5. `resources/views/tickets/index.blade.php` — Ringkasan Collection + Daftar tiket + tombol Struk & Batalkan (`@method('DELETE')`)

### Menit 80–90: Cek Alur Lengkap
Uji alur sesuai papan tulis:
1. Buka `/` (Now Playing) → klik salah satu film → masuk halaman Detail.
2. Sebelum login, tombol mengarahkan ke `/login` atau `/register`.
3. Register akun baru (atau login `demo@bioskop.test` / `password`) → cek halaman Forgot (`/password/reset`), Verification (`/email/verify`), Confirmation (`/password/confirm`).
4. Kembali ke Detail film → pilih tanggal, jam, jumlah → klik **Buy Ticket** → masuk halaman **Complete**.
5. Klik **My Ticket** → cek tiket muncul + total ringkasan benar → uji tombol **Batalkan** → uji **Logout**.

---

## 4. Cara Mewajibkan Login/Register di Awal (Sesuai PPT Sesi 11 & 12)

### Cara yang Dipakai di Materi PPT
1. **Sesi 11 — Session & Middleware (Slide 32–33, cara utama yang diajarkan):**  
   Slide menyebutkan ada 2 cara mengaktifkan middleware (dari **Route** dan dari **Controller**), dan materi memfokuskan pengaktifan dari **Route** dengan menambahkan `->middleware('...')`:
   ```php
   Route::get('/', [MovieController::class, 'index'])->middleware('auth');
   ```
   Jika banyak route yang perlu diproteksi sekaligus, cukup dikelompokkan dengan `Route::middleware('auth')->group(...)`.
2. **Sesi 12 — Authentication (Slide 5, 8 & `HomeController`):**  
   Bawaan `php artisan ui bootstrap --auth` membiarkan halaman `/` tetap **publik** (ada link Login & Register di kanan atas), lalu memproteksi `/home` dari **Controller** lewat `$this->middleware('auth')` di `__construct()` `HomeController`. Pola inilah yang sedang dipakai proyek ini karena sesuai alur papan tulis (`Home -> Now Playing` publik, lalu `Login` untuk `Buy Ticket` & `My Ticket`).

### Jika Soal Meminta Wajib Login/Register Sejak Awal
Cukup lakukan 2 perubahan singkat:
1. **Di `routes/web.php`**, pindahkan route `/` dan `/movies/{movie}` ke dalam grup `auth` (atau tempelkan `->middleware('auth')` pada masing-masing route):
   ```php
   Auth::routes(['verify' => true]);

   Route::middleware('auth')->group(function () {
       Route::get('/', [MovieController::class, 'index'])->name('movies.index');
       Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
       Route::get('/home', [HomeController::class, 'index'])->name('home');
       Route::post('/movies/{movie}/buy', [TicketController::class, 'store'])->name('tickets.store');
       Route::get('/tickets/{ticket}/complete', [TicketController::class, 'complete'])->name('tickets.complete');
       Route::get('/my-tickets', [TicketController::class, 'index'])->name('tickets.index');
       Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
   });
   ```
   Sekarang siapa pun yang membuka `/` tanpa login otomatis diarahkan ke `/login` (dan bisa klik **Register**).
2. **Di `app/Http/Controllers/HomeController.php`**, ubah tujuan redirect setelah login/register agar langsung membuka *Now Playing*:
   ```php
   public function index()
   {
       return redirect()->route('movies.index');
   }
   ```
3. *(Opsional)* Bungkus link menu `Now Playing`, `Detail`, dan `My Ticket` di `resources/views/layouts/app.blade.php` dengan `@auth ... @endauth` agar navbar halaman Login/Register tetap bersih.

---

## 5. Struktur File Utama

```text
app/
├── Http/Controllers/
│   ├── Auth/                 # 6 controller bawaan laravel/ui (Register, Login, Forgot, Verify, Confirm, Reset)
│   ├── HomeController.php    # Redirect /home ke My Ticket
│   ├── MovieController.php   # Home (Now Playing) & Detail film
│   └── TicketController.php  # Buy Ticket, Complete, My Ticket, Cancel
└── Models/
    ├── User.php              # hasMany(Ticket)
    ├── Movie.php             # hasMany(Ticket)
    └── Ticket.php            # belongsTo(User), belongsTo(Movie)
database/
├── migrations/               # users, movies, tickets
└── seeders/                  # DatabaseSeeder, MovieSeeder
public/
├── css/style.css             # Sedikit style bioskop di atas Bootstrap 5 CDN
└── images/posters/           # 6 poster SVG lokal (offline-ready)
resources/
├── sass/app.scss             # Bawaan laravel/ui (opsional jika compile via Vite)
└── views/
    ├── auth/                 # login, register, verify, passwords/*
    ├── layouts/app.blade.php
    ├── movies/               # index.blade.php, show.blade.php
    └── tickets/              # complete.blade.php, index.blade.php
routes/web.php
tests/Feature/BioskopFlowTest.php
```
