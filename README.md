# Sistem Pendaftaran Seminar & Webinar

Aplikasi web berbasis **Laravel** untuk mengelola jadwal seminar dan webinar (online maupun offline), pendaftaran peserta dengan validasi kuota dan jadwal, pencatatan metode/status pembayaran, presensi peserta, serta penerbitan e-sertifikat PDF otomatis.

## Penjelasan Singkat Aplikasi
Aplikasi ini dirancang untuk mempermudah penyelenggaraan seminar atau webinar secara terpusat—mulai dari publikasi jadwal acara, pengelolaan kuota dan biaya tiket, pencatatan pendaftaran peserta, rekap kehadiran oleh panitia/admin, hingga pembuatan e-sertifikat PDF bagi peserta yang dinyatakan hadir.

## Fitur Utama
- **Manajemen Seminar & Webinar (`Admin` & `Panitia`):** Tambah, ubah, dan hapus data acara (judul, deskripsi, pemateri, tanggal, tipe acara `online`/`offline`, lokasi atau link meeting, kuota peserta, dan harga).
- **Katalog & Pendaftaran Seminar (`Peserta`):** Melihat daftar seminar/webinar beserta badge tipe acara (`ONLINE`/`OFFLINE`), status harga/gratis, dan ketersediaan kuota, serta mendaftar dengan validasi otomatis (cek kuota penuh, tanggal acara, dan duplikasi pendaftaran).
- **Pilihan Metode & Status Pembayaran:** Untuk acara berbayar, peserta dapat memilih metode pembayaran (`loket_kampus`, `kolektif`, `virtual_account`) dan memperoleh kode pembayaran/VA beserta status pembayarannya.
- **Presensi & E-Sertifikat PDF:** Admin/panitia dapat menandai kehadiran peserta (`Tandai Hadir`) untuk men-generate kode sertifikat unik, dan peserta yang berstatus hadir dapat mengunduh e-sertifikat format PDF.

## Alur Status Sistem
1. **Status Pendaftaran & Kehadiran Peserta:**
   - **Terdaftar:** Peserta berhasil mendaftar ke seminar/webinar dan kuota/data pendaftaran tercatat di sistem.
   - **Hadir:** Admin/panitia melakukan verifikasi presensi (`Tandai Hadir`), status kehadiran berubah menjadi hadir, dan kode sertifikat otomatis diterbitkan.
2. **Alur Pembayaran Acara:**
   - **Gratis (`harga = 0`):** Peserta langsung terdaftar tanpa proses pembayaran tiket.
   - **Berbayar (`harga > 0`):** Peserta memilih metode pembayaran (`loket_kampus`, `kolektif`, atau `virtual_account`), sistem mencatat kode pembayaran serta status pembayarannya, lalu peserta tetap mengikuti alur presensi dan sertifikat setelah hadir.
3. **Alur E-Sertifikat:**
   - Selama status kehadiran masih terdaftar, sertifikat belum tersedia untuk diunduh.
   - Setelah status kehadiran menjadi hadir dan kode sertifikat terbentuk, peserta dapat mengunduh e-sertifikat PDF.

## Teknologi
- **Framework Backend:** Laravel (PHP)
- **Database:** MySQL / MariaDB
- **Frontend & Tampilan:** Blade Template, HTML, CSS (Bootstrap / Tailwind sesuai view yang digunakan)
- **PDF Generator:** DomPDF (`barryvdh/laravel-dompdf`)

## Kebutuhan Sistem
- **PHP** (sesuai versi proyek Laravel, disarankan PHP 8.2+)
- **Composer**
- **MySQL / MariaDB** (misalnya melalui Laragon atau XAMPP)
- **Ekstensi PHP umum Laravel** (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, serta `gd`/`dom` untuk kebutuhan PDF)
- **Node.js & NPM** (opsional, jika diperlukan untuk compile aset frontend)

## Instalasi
1. Masuk ke folder proyek:
   ```bash
   cd sistem-seminar
   ```
2. Install dependensi PHP:
   ```bash
   composer install
   ```
3. Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   *(Pada Windows CMD gunakan `copy .env.example .env`.)*
4. Generate application key:
   ```bash
   php artisan key:generate
   ```
5. Buat database kosong di MySQL/MariaDB, lalu sesuaikan pengaturan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada file `.env`.
6. Jalankan migrasi dan seeder database:
   ```bash
   php artisan migrate --seed
   ```
7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Demo
Sesuaikan email dan password di bawah ini dengan data yang terdaftar pada file `DatabaseSeeder.php` / seeder di proyekmu:

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@seminar.test` | `password123` | Kelola seminar (CRUD), lihat peserta, tandai hadir |
| **Panitia** | `panitia@seminar.test` | `password123` | Kelola seminar (CRUD), lihat peserta, tandai hadir |
| **Peserta** | `jelitaputriarianie27@gmail.com`,`dapina@gmail.com`, `caca@gmail.com`, `mareta@gmail.com`  | `123456` | Lihat jadwal, daftar seminar, pilih metode bayar, unduh e-sertifikat PDF |

## Struktur Penting
- `app/Http/Controllers/` — Logika pengendali utama (manajemen seminar, pendaftaran, presensi, dan unduh sertifikat PDF).
- `app/Models/` — Model Eloquent dan relasi data (`User`, `Seminar`, `Registration`, dll.).
- `database/migrations/` — Skema struktur tabel database (`users`, `seminars`, `registrations`, dan tabel pendukung lainnya).
- `database/seeders/` — Data awal / akun contoh untuk pengujian (`php artisan migrate --seed`).
- `resources/views/` — Tampilan Blade (halaman depan, daftar/form seminar, halaman peserta & presensi, serta template e-sertifikat PDF).
- `routes/web.php` — Definisi route aplikasi web dan hak aksesnya.
- `.env.example` — Contoh konfigurasi lingkungan (tanpa data sensitif lokal).
- `README.md` — Dokumentasi aplikasi, instalasi, dan akun demo.