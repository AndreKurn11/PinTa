# Changelog — PinTa

## Rilis v1.0

Changelog ini merangkum proses pengembangan aplikasi PinTa berdasarkan tahapan pekerjaan Programmer pada pertemuan P13, P14, dan P15.

---

## P13 — Fondasi dan Struktur Aplikasi

**Fokus:** Menyiapkan struktur proyek, pola aplikasi, autentikasi, dan pengaturan akses pengguna agar aplikasi dapat dijalankan secara lokal.

### Inisialisasi dan konfigurasi proyek

- `chore(project): inisialisasi proyek PinTa`
- `chore(deps): pasang dependensi npm`
- `chore(database): tambahkan migrasi tabel cache dan antrean pekerjaan`
- `chore(config): atur zona waktu dan bahasa aplikasi ke Indonesia`

### Struktur database dan autentikasi

- `feat(auth): tambahkan model dan migrasi peran serta perbarui model pengguna`
- `fix(database): perbesar panjang kolom kata sandi menjadi 255 karakter`
- `feat(database): tambahkan seeder peran dan pengguna dengan relasi peran`
- `feat(database): tambahkan tabel relasi pengguna dan peran beserta informasi tambahan`
- `refactor(auth): perbarui model pengguna dan peran`
- `refactor(database): rapikan seeder pengguna dan peran`
- `refactor(auth): sesuaikan model peran dan pengguna`
- `chore(database): perjelas deskripsi peran pada seeder`
- `feat(auth): tambahkan rute login dan dasbor`
- `feat(ui): tambahkan tampilan halaman login dan dasbor`
- `feat(auth): tambahkan middleware pemeriksaan akses berdasarkan peran`
- `feat(auth): atur pengalihan login dan rute dasbor berdasarkan peran`
- `feat(dashboard): tambahkan dasbor untuk admin, pembeli, pengunjung, dan penjual`
- `feat(auth): selesaikan autentikasi dan pengaturan akses berbasis peran`
- `refactor(project): hapus middleware dan tampilan dasbor yang tidak digunakan`

### Dokumentasi dan panduan proyek

- `docs(readme): perbarui panduan penggunaan, pengujian login, dan manajemen peran`

---

## P14 — Implementasi Fitur Must dan Integrasi

**Fokus:** Mengimplementasikan fitur utama secara end-to-end, mulai dari antarmuka pengguna, logika aplikasi, hingga database. Melakukan integrasi kode melalui penggabungan perubahan antarcabang.

### Implementasi manajemen toko dan produk

- `feat(store): tambahkan persetujuan pendaftaran toko`
- `feat(dashboard): tambahkan tata letak dan dasbor penjual`
- `feat(product): tambahkan fitur pembuatan dan pengelolaan produk penjual`
- `feat(product): tambahkan pengendali detail produk`
- `feat(product): tambahkan pengubahan dan validasi produk`

### Implementasi sistem barter

- `feat(barter): tambahkan pengendali proses checkout barter`
- `feat(barter): tambahkan pengendali penawaran barter`
- `feat(barter): tambahkan pengelolaan barter untuk penjual`
- `feat(barter): tambahkan validasi checkout barter`
- `feat(barter): tambahkan validasi penawaran barter`
- `feat(audit): tambahkan pencatatan aktivitas pengguna`
- `feat(barter): tambahkan penyimpanan draf checkout`
- `feat(barter): implementasikan modul barter tahap pertama hingga keempat`
- `feat(barter): selesaikan implementasi modul barter`
- `merge(barter): gabungkan fitur barter`

### Implementasi sistem lelang

- `feat(auction): tambahkan migrasi dan logika awal lelang`
- `feat(auction): tambahkan tampilan detail lelang dan penghitung waktu`
- `feat(auction): aktifkan tombol lelang dan konfirmasi penawaran`
- `feat(auction): tambahkan menu pengelolaan dan detail lelang untuk penjual`
- `feat(auction): tambahkan penentuan pemenang dan penutupan lelang`
- `feat(auction): tambahkan detail lelang untuk pembeli`
- `merge(auction): sinkronkan cabang utama ke fitur lelang`
- `merge(auction): gabungkan fitur lelang ke cabang utama`

### Implementasi pembelian langsung dan pesanan

- `feat(order): tambahkan pengendali dan daftar pesanan pembeli`
- `feat(checkout): tambahkan halaman checkout pembelian langsung`
- `feat(checkout): implementasikan proses checkout pembelian langsung`
- `feat(direct-buy): sesuaikan modul pembelian langsung tahap pertama`
- `feat(direct-buy): sesuaikan alur pembelian langsung tahap kedua dan ketiga`
- `feat(direct-buy): sesuaikan alur pembelian langsung tahap keempat`

### Integrasi pembayaran

- `chore(deps): tambahkan dependensi Midtrans untuk integrasi pembayaran`
- `feat(payment): integrasikan pembayaran Midtrans dan penanganan notifikasi`

### Pengembangan akun pengguna

- `feat(user): tambahkan pengaturan akun, pembaruan profil, dan unggah avatar`

---

## P15 — Penyelesaian, Pengujian, dan Rilis v1.0

**Fokus:** Menyelesaikan seluruh fitur Must, menyempurnakan implementasi, memperbaiki masalah, dan menyiapkan aplikasi untuk rilis.

### Penyempurnaan sistem lelang

- `style(auction): sesuaikan tampilan lelang tahap pertama`
- `feat(auction): tingkatkan alur dan tampilan detail lelang`
- `refactor(auction): sempurnakan penyesuaian akhir modul lelang`
- `feat(auction): tambahkan fitur simulasi penyelesaian lelang`
- `merge(auction): sinkronkan cabang utama ke fitur lelang`
- `merge(auction): gabungkan fitur lelang ke cabang utama`
- `merge(project): sinkronkan perubahan dari cabang utama`
- `feat(auction): tambahkan modul pembayaran hasil lelang`

### Penyempurnaan sistem barter

- `feat(barter): sesuaikan modul barter tahap pertama`
- `feat(barter): sesuaikan modul barter tahap kedua`
- `refactor(barter): sempurnakan penyesuaian modul barter`

### Penyempurnaan pembelian dan pembayaran

- `feat(payment): implementasikan pembayaran langsung dan tingkatkan tampilan detail pesanan`

### Optimasi dan perbaikan

- `perf(dashboard): optimalkan penyaringan produk yang telah dipesan dan struktur kueri`
- `refactor(pagination): sesuaikan mekanisme pagination`
- `chore(database): perbarui seeder kategori`
- `fix(form): perbaiki validasi dan batas input nomor telepon`

### Penyempurnaan autentikasi

- `feat(auth): implementasikan verifikasi email dan tampilan konfirmasi`
- `chore(database): atur verifikasi email otomatis pada seeder pengguna`
- `feat(auth): implementasikan verifikasi login OTP melalui email`

### Penyempurnaan tampilan dan identitas aplikasi

- `style(ui): perbarui tampilan footer pada kartu kampus`
- `style(branding): perbarui logo dan identitas visual aplikasi`
- `style(branding): perbarui desain logo aplikasi`
- `style(branding): seragamkan identitas visual di seluruh tampilan aplikasi`
- `style(auction): perbarui logo navbar dan elemen visual halaman lelang pembeli`
- `style(auction): sesuaikan logo navbar halaman lelang saya`

### Dokumentasi akhir

- `chore(config): perbarui konfigurasi lingkungan dan hapus dokumentasi yang tidak digunakan`
- `docs(readme): tambahkan dokumentasi sistem, instalasi, dan pemecahan masalah`

---

## Ringkasan Rilis

**Versi:** v1.0  
**Nama Proyek:** PinTa  
**Status:** Rilis awal

Rilis v1.0 mencakup fondasi aplikasi, autentikasi dan manajemen role, pengelolaan toko dan produk, sistem barter, sistem lelang, pembelian langsung, serta integrasi pembayaran. Pengembangan juga mencakup penyempurnaan antarmuka, optimasi, perbaikan validasi, dan dokumentasi penggunaan aplikasi.
