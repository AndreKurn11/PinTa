# PinTa

Marketplace barang bekas untuk mahasiswa, dengan pembelian langsung, COD, lelang, dan barter. Dibangun dengan Laravel 12, MySQL, dan Midtrans.

## Kebutuhan Sistem

| Perangkat lunak            | Versi               |
| -------------------------- | ------------------- |
| PHP                        | 8.2 atau lebih baru |
| Composer                   | 2.x                 |
| MySQL / MariaDB            | MySQL 8 disarankan  |
| Git                        | Versi terbaru       |
| Node.js dan npm (opsional) | 20.19+ atau 22.12+  |

Ekstensi PHP yang perlu aktif: `ctype`, `curl`, `dom`, `fileinfo`, `filter`, `hash`, `iconv`, `json`, `libxml`, `mbstring`, `openssl`, `pcre`, `pdo_mysql`, `session`, `tokenizer`.

Pengguna Windows dapat memakai Laragon atau XAMPP. Pastikan versi PHP-nya minimal 8.2.

## Instalasi

### 1. Ambil kode proyek

```bash
git clone https://github.com/AndreKurn11/PinTa.git
cd PinTa
```

### 2. Pasang dependensi PHP

```bash
composer install
```

### 3. Buat file `.env`

Linux, macOS, atau Git Bash:

```bash
cp .env.example .env
```

Windows (Command Prompt):

```bat
copy .env.example .env
```

Lalu buat application key:

```bash
php artisan key:generate
```

### 4. Siapkan database

Jalankan MySQL, lalu buat database:

```sql
CREATE DATABASE pinta CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pinta
DB_USERNAME=root
DB_PASSWORD=
```

Isi `DB_PASSWORD` sesuai kata sandi MySQL Anda (kosongkan jika tidak ada).

### 5. Atur email

Login memakai kode OTP yang dikirim lewat email. Untuk pengembangan lokal, ubah baris berikut di `.env` agar email ditulis ke log:

```env
MAIL_MAILER=log
```

Untuk mengirim email sungguhan:

```env
MAIL_MAILER=resend
RESEND_API_KEY=api_key_resend_anda
MAIL_FROM_ADDRESS=noreply@domain-anda.com
```

Domain pengirim harus sudah diverifikasi di Resend.

### 6. Atur Midtrans (untuk pembayaran online)

Ambil key dari dashboard Midtrans mode **Sandbox**:

```env
MIDTRANS_SERVER_KEY=server_key_sandbox
MIDTRANS_CLIENT_KEY=client_key_sandbox
MIDTRANS_IS_PRODUCTION=false
```

### 7. Migrasi dan data awal

```bash
php artisan migrate --seed
```

Perintah ini membuat tabel, role, kategori, dan akun uji. Akun uji hanya dibuat jika `APP_ENV=local` atau `testing`.

### 8. Hubungkan folder penyimpanan

```bash
php artisan storage:link
```

Tanpa langkah ini, foto produk dan avatar tidak tampil.

## Menjalankan Aplikasi

Terminal pertama:

```bash
php artisan serve
```

Terminal kedua (menutup lelang yang sudah berakhir, setiap menit):

```bash
php artisan schedule:work
```

Buka <http://localhost:8000>.

## Akun Uji

| Peran                  | Email                 | Kata sandi    |
| ---------------------- | --------------------- | ------------- |
| Admin                  | `admin@pinta.test`    | `Admin123!`   |
| Penjual (juga pembeli) | `penjual@pinta.test`  | `Penjual123!` |
| Pembeli                | `pembeli@pinta.test`  | `Pembeli123!` |
| Pembeli kedua          | `pembeli2@pinta.test` | `Pembeli123!` |

Setelah memasukkan email dan kata sandi, cari kode OTP di `storage/logs/laravel.log` (jika `MAIL_MAILER=log`). Kode berlaku 5 menit. Alamat `.test` tidak bisa menerima email sungguhan, jadi gunakan mode `log` untuk akun-akun ini.

> Akun ini hanya untuk pengembangan. Jangan dipakai di server publik.

## Webhook Midtrans (opsional)

Midtrans tidak dapat mengakses `localhost`. Untuk menguji notifikasi pembayaran, buka akses dengan tunnel seperti ngrok:

```bash
ngrok http 8000
```

Lalu isi **Payment Notification URL** di dashboard Midtrans Sandbox:

```
https://alamat-tunnel-anda/midtrans/notification
```

## Aset Frontend (opsional)

Tampilan saat ini belum memuat aset lewat Vite (`@vite`), sehingga aplikasi tidak memerlukan build frontend. Jika nanti dipakai:

```bash
npm install
npm run dev      # pengembangan
npm run build    # produksi
```

## Pemecahan Masalah

| Masalah                         | Solusi                                             |
| ------------------------------- | -------------------------------------------------- |
| `No application encryption key` | Jalankan `php artisan key:generate`                |
| `could not find driver`         | Aktifkan `pdo_mysql` di `php.ini`                  |
| `Access denied for user`        | Periksa `DB_USERNAME` dan `DB_PASSWORD`            |
| Perubahan `.env` tidak terbaca  | Jalankan `php artisan config:clear`                |
| Foto tidak tampil               | Jalankan `php artisan storage:link`                |
| OTP gagal dikirim               | Gunakan `MAIL_MAILER=log`, atau periksa key Resend |
| Status lelang tidak berubah     | Pastikan `php artisan schedule:work` berjalan      |

## Catatan Keamanan

- Jangan pernah commit atau membagikan file `.env`.
- Untuk produksi, gunakan `APP_ENV=production` dan `APP_DEBUG=false`.
