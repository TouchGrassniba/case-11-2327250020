# SeminarHub: Case 11 Pendaftaran Seminar

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8  
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Valentino Juanito |
| NPM | 2327250020 |
| Case | [11]: Pendaftaran Seminar |

## Deskripsi Aplikasi

SeminarHub adalah aplikasi berbasis web untuk mengelola proses pendaftaran seminar secara digital. Aplikasi ini memudahkan peserta mencari seminar, mengajukan pendaftaran, memantau status verifikasi, melakukan konfirmasi pembayaran dengan mengunggah bukti transfer, memperoleh tiket digital, serta membaca pengumuman dari penyelenggara.

Aplikasi memiliki dua aktor, yaitu peserta (pelanggan) dan admin. Admin bertugas mengelola data seminar, memverifikasi akun peserta, pendaftaran seminar, dan pembayaran, serta mengelola pengumuman. Tiket digital tersedia setelah pendaftaran dan pembayaran disetujui oleh admin.

SeminarHub dibangun menggunakan Laravel, MySQL, Blade, dan Tailwind CSS dengan antarmuka responsif serta pembatasan hak akses berdasarkan role pengguna.

## Fitur Utama

**Peserta (Pelanggan)**
- Pendaftaran akun dan melihat status verifikasi akun.
- Login dan logout.
- Melihat dashboard peserta dan rekomendasi seminar.
- Melihat katalog dan detail seminar, termasuk poster dan video pendukung.
- Mencari, memfilter, dan mengurutkan seminar.
- Melakukan pendaftaran seminar.
- Melihat riwayat dan status pendaftaran seminar.
- Melakukan konfirmasi pembayaran dengan mengunggah bukti transfer.
- Melihat status pembayaran dan melakukan konfirmasi ulang apabila ditolak.
- Melihat tiket digital setelah pendaftaran dan pembayaran disetujui.
- Melihat pengumuman.
- Melihat notifikasi status pendaftaran dan pembayaran.

**Admin**
- Login dan logout.
- Melihat dashboard dan ringkasan aktivitas aplikasi.
- Verifikasi pendaftaran akun peserta (terima/tolak).
- Kelola data seminar (tambah, lihat, ubah, hapus sesuai aturan relasi data).
- Verifikasi pendaftaran seminar (terima/tolak).
- Verifikasi pembayaran dan melihat bukti transfer (terima/tolak).
- Kelola pengumuman (tambah, lihat, ubah, hapus).
- Mencari data pendaftaran berdasarkan kode tiket untuk verifikasi manual.

> Daftar fitur menunjukkan fitur yang telah mendapatkan implementasi kode; pengujian menyeluruh perlu diselesaikan sebelum asesmen. Pembayaran menggunakan transfer manual, bukan payment gateway. Tiket digital menggunakan kode pendaftaran unik dan diverifikasi secara manual oleh petugas; belum terdapat fitur QR scanner atau pencatatan check-in.

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | [Isi versi aktual: `php -v`] |
| Laravel | [Isi versi aktual: `php artisan --version`] |
| Database | MySQL [isi versi server], database `db_seminar`, 5 tabel utama |
| Template Engine | Blade |
| Framework CSS | Tailwind CSS v4 |
| JavaScript | Vanilla JavaScript |
| Frontend Build Tool | Vite |
| Library tambahan | Blade Heroicons, Blade Icons, Laravel Vite Plugin |
| Font | Instrument Sans (Bunny Fonts) |
| Version Control | Git dan GitHub |

## Struktur Database

Aplikasi menggunakan lima tabel utama sebagai berikut. Tabel bawaan Laravel untuk kebutuhan framework tidak termasuk dalam jumlah tersebut.

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan akun pengguna, identitas, role admin/peserta, dan status verifikasi akun. |
| `seminars` | Menyimpan informasi seminar, pembicara, jadwal, deadline, lokasi, harga, kuota, poster, video, dan status seminar. |
| `registrations` | Menyimpan pendaftaran peserta, kode pendaftaran unik, nominal tagihan, status verifikasi, dan alasan penolakan. |
| `payments` | Menyimpan detail transaksi, nominal, nama pengirim, metode, tanggal, bukti transfer, status verifikasi, dan alasan penolakan. |
| `announcements` | Menyimpan judul, isi, gambar pengumuman, dan admin pembuat pengumuman. |

### Relasi Antar Tabel

| Relasi | Kardinalitas | Foreign Key |
|---|---|---|
| `users` → `registrations` | One-to-Many | `registrations.user_id` |
| `seminars` → `registrations` | One-to-Many | `registrations.seminar_id` |
| `registrations` → `payments` | One-to-Zero-or-One | `payments.registration_id` |
| `users` → `announcements` | One-to-Many | `announcements.user_id` |

Tabel `registrations` menjadi penghubung antara peserta dan seminar. Setiap peserta hanya dapat mendaftar satu kali pada seminar yang sama. Satu pendaftaran memiliki paling banyak satu data pembayaran; konfirmasi ulang memperbarui data pembayaran yang ditolak. Tiket digital tidak memerlukan tabel tambahan karena menggunakan `registration_code` dan status persetujuan pendaftaran serta pembayaran.

Poster seminar dan gambar pengumuman disimpan pada public storage, sedangkan bukti pembayaran disimpan pada private storage dan hanya dapat diakses oleh pihak yang berwenang.

## Instalasi

Pastikan PHP, Composer, MySQL, Node.js, npm, dan Git telah terpasang. Pastikan layanan MySQL sudah berjalan.

Terdapat dua cara setup: membuat proyek dari awal (seperti proses pengembangan SeminarHub) atau menjalankan proyek yang sudah tersedia di repository GitHub. Pilih salah satu sesuai kebutuhan.

### A. Setup Proyek dari Awal

#### 1. Instal Laravel Installer dan buat proyek

```bash
composer global require laravel/installer
laravel new LSP
cd LSP
```

Gunakan Laravel tanpa starter kit karena autentikasi dan antarmuka SeminarHub dibangun secara manual. Pilih MySQL sebagai database. Apabila installer menanyakan apakah migration akan langsung dijalankan, migration dapat ditunda sampai konfigurasi database dan file migration aplikasi siap. Jika perintah `laravel` tidak dikenali, pastikan direktori binary Composer global sudah berada pada PATH.

#### 2. Instal dependensi frontend dan library ikon

```bash
npm install
npm install -D tailwindcss@4 @tailwindcss/vite@4
composer require blade-ui-kit/blade-heroicons
php artisan vendor:publish --tag=blade-icons
```

Tailwind CSS v4 diintegrasikan melalui plugin `@tailwindcss/vite` pada `vite.config.js` dan `@import 'tailwindcss';` pada `resources/css/app.css`. Heroicons Outline digunakan melalui komponen Blade `x-icon`. Konfigurasi Blade Icons, Vite, font, dan aset frontend mengikuti file konfigurasi SeminarHub.

#### 3. Siapkan kode aplikasi

Masukkan seluruh source code SeminarHub, termasuk migration, model, seeder, controller, middleware, routing, komponen Blade, view, JavaScript, serta konfigurasi aplikasi yang telah dibuat. Perintah `laravel new LSP` hanya menghasilkan proyek Laravel awal, bukan aplikasi SeminarHub yang sudah lengkap.

Pastikan file `.env` tersedia dan `APP_KEY` telah terisi. Apabila `APP_KEY` masih kosong, jalankan:

```bash
php artisan key:generate
```

Lanjutkan ke bagian **C. Konfigurasi Database dan Aplikasi**, kemudian bagian **D. Menyiapkan dan Menjalankan Aplikasi**.

### B. Instalasi dari Repository GitHub

Untuk asesor atau pengguna yang ingin langsung menjalankan SeminarHub tanpa membuat ulang proyek Laravel:

```bash
git clone URL_REPOSITORY LSP
cd LSP
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Ganti `URL_REPOSITORY` dengan URL GitHub proyek. Pada Windows Command Prompt, gunakan `copy .env.example .env` sebagai pengganti perintah `cp`.

Tidak perlu menjalankan `laravel new LSP`, `composer require`, atau instalasi Tailwind secara terpisah apabila seluruh dependensi sudah tercatat pada `composer.json` dan `package.json`. File konfigurasi Blade Icons yang sudah disesuaikan juga tidak perlu dipublikasikan ulang apabila telah disertakan dalam repository.

### C. Konfigurasi Database dan Aplikasi

Buat database MySQL bernama `db_seminar` melalui phpMyAdmin atau MySQL:

```sql
CREATE DATABASE IF NOT EXISTS db_seminar;
```

Sesuaikan konfigurasi database pada file `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_seminar
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username, password, dan port dengan konfigurasi MySQL pada perangkat masing-masing.

Untuk informasi rekening tujuan pembayaran, isi konfigurasi berikut sesuai rekening penyelenggara (atau data contoh yang jelas ditandai sebagai simulasi untuk asesmen):

```dotenv
SEMINAR_BANK_NAME=""
SEMINAR_BANK_ACCOUNT=""
SEMINAR_BANK_ACCOUNT_NAME=""
```

Informasi tersebut dibaca melalui `config/seminar.php`. Sistem tetap menggunakan konfirmasi pembayaran manual dengan upload bukti transfer, bukan payment gateway.

### D. Menyiapkan dan Menjalankan Aplikasi

Setelah kode aplikasi dan konfigurasi database siap, jalankan:

```bash
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
```

| Perintah | Fungsi |
|---|---|
| `php artisan optimize:clear` | Membersihkan cache konfigurasi dan aplikasi. |
| `php artisan migrate` | Membuat tabel berdasarkan migration aplikasi. |
| `php artisan db:seed` | Mengisi data awal sesuai seeder yang tersedia. |
| `php artisan storage:link` | Menghubungkan public storage agar poster seminar dan gambar pengumuman dapat ditampilkan. |

Bukti pembayaran tetap disimpan di private storage dan tidak dipublikasikan melalui symbolic link tersebut.

#### Menjalankan aplikasi untuk pengembangan

Buka dua terminal pada direktori proyek `LSP`.

Terminal 1 — Laravel:

```bash
php artisan serve
```

Terminal 2 — Vite:

```bash
npm run dev
```

Akses aplikasi melalui `http://localhost:8000`.

#### Alternatif: menjalankan aplikasi dengan aset yang sudah dibangun

```bash
npm run build
php artisan serve
```

Jika menggunakan hasil build frontend, Vite development server tidak perlu dijalankan secara bersamaan.

> Jalankan seeder untuk setup awal sesuai kebutuhan. Jangan menggunakan `php artisan migrate:fresh --seed` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel sebelum membuatnya kembali.

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | `admin@seminar.com` | `Admin123!` |
| Peserta | `valent@gmail.com` | `12345678` |

Akun di atas digunakan untuk demo lokal. Jika akun peserta belum tersedia setelah menjalankan seeder, lakukan registrasi dengan akun demo tersebut dan setujui akun melalui admin. Jangan gunakan kredensial demo pada lingkungan produksi.

## Dependensi

| Package | Jenis | Fungsi |
|---|---|---|
| `laravel/installer` | Composer global (setup awal) | Membuat proyek Laravel melalui perintah `laravel new`. |
| `laravel/framework` | Composer | Framework utama aplikasi, routing, middleware, Eloquent ORM, validasi, dan autentikasi. |
| `blade-ui-kit/blade-heroicons` | Composer | Menyediakan ikon Heroicons Outline untuk antarmuka. |
| `blade-ui-kit/blade-icons` | Composer (dependensi transitif) | Mendukung penggunaan ikon melalui Blade. |
| `tailwindcss` | NPM | Framework utility-first untuk styling responsif. |
| `@tailwindcss/vite` | NPM | Integrasi Tailwind CSS dengan Vite. |
| `vite` | NPM | Development server dan build aset frontend. |
| `laravel-vite-plugin` | NPM | Integrasi aset frontend Vite dengan Laravel. |

Aplikasi juga menggunakan Instrument Sans melalui Bunny Fonts, native HTML dialog untuk modal, dan YouTube Embed untuk video pendukung seminar tanpa API key.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| ChatGPT | Penyusunan migration, model, controller, middleware, routing, komponen Blade, desain UI/UX, serta penyusunan dokumentasi. | [https://chatgpt.com/share/6b0eec41-41a0-83ec-b3e7-0d19d4fabc52] |

## Screenshot

Dokumentasi tampilan aplikasi dikelompokkan berdasarkan alur pengguna berikut.

### Landing Page dan Autentikasi

| Landing Page | Login |
|---|---|
| ![Landing Page](screenshots/landing-page.png) | ![Halaman Login](screenshots/login.png) |

| Register |
|---|
| ![Halaman Register](screenshots/register.png) |

### Halaman Admin

| Dashboard | Akun Peserta |
|---|---|
| ![Dashboard Admin](screenshots/admin-dashboard.png) | ![Verifikasi Akun Peserta](screenshots/admin-users.png) |

| Seminar | Pendaftaran |
|---|---|
| ![Kelola Seminar](screenshots/admin-seminars.png) | ![Verifikasi Pendaftaran](screenshots/admin-registrations.png) |

| Pembayaran | Pengumuman |
|---|---|
| ![Verifikasi Pembayaran](screenshots/admin-payments.png) | ![Kelola Pengumuman](screenshots/admin-announcements.png) |

### Halaman Peserta

| Dashboard | Katalog Seminar |
|---|---|
| ![Dashboard Peserta](screenshots/peserta-dashboard.png) | ![Katalog Seminar](screenshots/peserta-seminars.png) |

| Detail Seminar | Pendaftaran Saya |
|---|---|
| ![Detail Seminar](screenshots/peserta-seminar-detail.png) | ![Pendaftaran Saya](screenshots/peserta-registrations.png) |

| Konfirmasi Pembayaran | Tiket Digital |
|---|---|
| ![Konfirmasi Pembayaran](screenshots/peserta-payments.png) | ![Tiket Digital](screenshots/peserta-ticket.png) |

| Pengumuman |
|---|
| ![Pengumuman Peserta](screenshots/peserta-announcements.png) |
