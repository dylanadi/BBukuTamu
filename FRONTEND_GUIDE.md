# Frontend Agent Guide — BBukuTamu (Laravel)

Panduan singkat ini ditujukan untuk agent/developer frontend yang akan mendesain atau mengembangkan tampilan aplikasi **Buku Tamu Pameran**.

## 1. Alur Aplikasi
1. Pengunjung pameran scan QR/barcode yang mengarah ke `GET /`.
2. Sistem menampilkan form buku tamu (`resources/views/guests/create.blade.php`).
3. Pengunjung mengisi **Nama**, **No. HP**, dan **Alamat**, lalu submit ke `POST /guests`.
4. Backend memvalidasi dan menyimpan data ke tabel `guests`, lalu otomatis me-redirect pengunjung ke link E-Katalog (`EKATALOG_URL` di `.env`).
5. Panitia dapat melihat daftar tamu di `GET /guests` (`resources/views/guests/index.blade.php`).

## 2. Routes & Kontrak Data

| Method | URI | Route Name | Controller | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/` | `guests.create` | `GuestController@create` | Menampilkan form buku tamu |
| `POST` | `/guests` | `guests.store` | `GuestController@store` | Menyimpan data tamu & redirect ke E-Katalog |
| `GET` | `/guests` | `guests.index` | `GuestController@index` | Menampilkan daftar tamu (`$guests`) |

### Form `POST /guests` (`guests.create`)
- **Action**: `{{ route('guests.store') }}`
- **Method**: `POST` (wajib sertakan `@csrf`)
- **Input fields** (atribut `name` harus persis):
  - `nama`: `required`, `string`, `max:100`
  - `telp`: `required`, `string`, `max:20` (disimpan sebagai string agar angka `0` di depan tidak hilang)
  - `alamat`: `required`, `string`, `max:255`
- **Error & Old Input**: Gunakan `old('nama')`, `old('telp')`, `old('alamat')` dan `@error('nama')`, `@error('telp')`, `@error('alamat')` untuk menampilkan pesan validasi.
- **Response sukses**: HTTP 302 redirect ke URL eksternal `config('services.ekatalog_url')` (via `redirect()->away(...)`).

### Halaman Daftar Tamu `GET /guests` (`guests.index`)
Controller mengirimkan variabel `$guests` (Eloquent Collection dari `App\Models\Guest`, diurutkan terbaru `latest()->get()`).
Properti tiap item `$guest`:
- `$guest->id` (integer)
- `$guest->nama` (string)
- `$guest->telp` (string)
- `$guest->alamat` (string)
- `$guest->created_at` (Carbon instance)

## 3. File yang Boleh Diubah untuk Frontend
- `resources/views/guests/create.blade.php` — Tampilan form buku tamu (mobile-first, karena pengunjung scan QR dari HP).
- `resources/views/guests/index.blade.php` — Tampilan daftar tamu untuk panitia.
- `resources/css/` & `resources/js/` — Jika ingin menggunakan Vite / Tailwind CSS (saat ini view masih memakai inline CSS agar berjalan tanpa build step).

> **Catatan:** Jangan ubah nama field (`nama`, `telp`, `alamat`), route names (`guests.create`, `guests.store`, `guests.index`), atau alur redirect di `GuestController::store()` tanpa menyelaraskan tes di `tests/Feature/GuestBookTest.php`.

## 4. Menjalankan Lokal & Testing
```bash
composer install
cp .env.example .env
php artisan key:generate
# Atur koneksi DB & EKATALOG_URL di .env
php artisan migrate
php artisan serve
```

Jalankan tes otomatis (menggunakan SQLite in-memory sesuai `phpunit.xml`):
```bash
php artisan test
```
