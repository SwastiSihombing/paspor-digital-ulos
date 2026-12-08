# Paspor Digital Ulos

Website verifikasi keaslian ulos tenun tangan dan booking kunjungan wisata ke
penenun mandiri di kawasan Danau Toba.

Setiap helai ulos tenun tangan mendapat paspor digital dengan kode unik dan QR code.
Pembeli cukup memindai QR pada label untuk melihat status keaslian, foto proses
menenun, makna motif, dan profil penenunnya, lalu dapat memesan kunjungan langsung
ke rumah tenun.

**Live demo:** https://paspor-digital-ulos.wasmer.app

## Fitur Utama

- Cek keaslian ulos lewat QR code atau kode paspor
- Halaman paspor: status, detail ulos, foto proses menenun, makna motif, profil penenun
- Profil penenun terverifikasi dan ensiklopedia motif dengan sumber referensi
- Booking kunjungan ke penenun (satu booking aktif per penenun per tanggal, batas 5 booking per jam per IP)
- Dashboard admin: penenun, jenis ulos, ulos, QR code dan label, foto proses, booking
- Dua peran: admin dan verifikator; hanya admin yang dapat menerbitkan, mencabut paspor, dan menghapus data

## Teknologi

Laravel 13, PHP 8.3, MySQL 8, Blade, Tailwind CSS 4, Alpine.js, Vite, bacon/bacon-qr-code

## Persyaratan

- PHP 8.3 atau lebih baru (ekstensi pdo_mysql, mbstring, openssl, fileinfo)
- Composer 2
- Node.js 20.19+ atau 22+ dan npm
- MySQL 8 / MariaDB

## Instalasi Lokal

1. Clone repositori

   ```bash
   git clone https://github.com/SwastiSihombing/paspor-digital-ulos.git
   cd paspor-digital-ulos
   ```

2. Pasang dependensi dan build aset

   ```bash
   composer install
   npm install
   npm run build
   ```

3. Salin file konfigurasi

   ```bash
   cp .env.example .env      # Windows: copy .env.example .env
   php artisan key:generate
   ```

   `.env.example` berisi pengaturan produksi. Untuk instalasi lokal, ubah nilai berikut di `.env`:

   ```env
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://localhost:8000
   SESSION_SECURE_COOKIE=false
   ```

4. Buat database `paspor_ulos`, lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

5. Buat tabel dan data contoh

   ```bash
   php artisan migrate --seed
   ```

   Atau impor `database/paspor_ulos.sql`, lalu pulihkan foto contohnya:

   ```bash
   php artisan db:seed --class=PulihkanFotoContohSeeder
   ```

6. Hubungkan folder upload dan jalankan aplikasi

   ```bash
   php artisan storage:link
   php artisan serve
   ```

   Buka http://localhost:8000. Panel admin ada di http://localhost:8000/login.

## Akun Demo (instalasi lokal)

| Peran       | Email                       | Password |
| ----------- | --------------------------- | -------- |
| Admin       | admin@pasporulos.test       | password |
| Verifikator | verifikator@pasporulos.test | password |

Password akun di live demo berbeda dan tercantum di proposal.

Kode paspor contoh: `PDU-2026-0001` (terverifikasi). Coba juga kode yang tidak terdaftar,
misalnya `PDU-2026-9999`.

## Menjalankan Test

Buat database `paspor_ulos_test`, lalu jalankan:

```bash
php artisan test
```

Tanpa MySQL, test bisa dijalankan dengan SQLite di memori:

```bash
DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test
```

## Struktur Folder Penting

| Folder                                   | Isi                                                 |
| ---------------------------------------- | --------------------------------------------------- |
| `app/Http/Controllers/Admin`             | Controller panel admin                              |
| `app/Http/Controllers/Publik`            | Controller halaman pengunjung                       |
| `app/Models`                             | Model Eloquent (Penenun, JenisUlos, Ulos, dll.)     |
| `app/Services`                           | `QrCodeService` untuk membuat QR code SVG           |
| `database/migrations`, `database/seeders` | Struktur tabel dan data contoh                     |
| `resources/views`                        | Tampilan Blade                                      |
| `routes/web.php`                         | Daftar rute                                         |
| `tests/`                                 | Test otomatis (PHPUnit)                             |

## Catatan

Data penenun adalah data contoh fiktif untuk demo.
