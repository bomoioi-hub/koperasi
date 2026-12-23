# SiKUAN — Sistem Informasi Keuangan Koperasi

<p align="center">
  <strong>Sistem Informasi Keuangan Koperasi berbasis Web</strong><br>
  Dibangun dengan PHP 8.x · MySQL · Bootstrap 5 · MVC tanpa Framework
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white">
  <img src="https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white">
  <img src="https://img.shields.io/badge/License-MIT-green">
</p>

<p align="center">
  <img src="docs/screenshots/dashboard.jpg" alt="Dashboard SiKUAN: ringkasan saldo, arus kas 12 bulan, dan antrean persetujuan" width="100%">
</p>

---

## Daftar Isi

- [Tentang SiKUAN](#tentang-sikuan)
- [Fitur Utama](#fitur-utama)
- [Tampilan](#tampilan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi](#konfigurasi)
- [Deploy ke Hosting](#deploy-ke-hosting)
- [Akun Default](#akun-default)
- [Struktur Folder](#struktur-folder)
- [Hak Akses Role Anggota](#hak-akses-role-anggota)
- [Alur Approval](#alur-approval-pengeluaran)
- [Library yang Digunakan](#library-yang-digunakan)
- [Panduan Pengembangan](#panduan-pengembangan)
- [Keamanan](#keamanan)
- [Riwayat Perubahan](#riwayat-perubahan)
- [Lisensi](#lisensi)

---

## Tentang SiKUAN

**SiKUAN** adalah sistem informasi keuangan koperasi berbasis web yang dirancang untuk membantu koperasi mencatat, mengelola, dan melaporkan seluruh transaksi keuangan secara profesional, transparan, dan akuntabel.

Sistem ini dibangun dengan pola **MVC sederhana tanpa framework** menggunakan PHP murni, sehingga mudah dipelajari, dikembangkan, dan dideploy di lingkungan XAMPP/hosting standar.

---

## Fitur Utama

### Autentikasi & Keamanan
- Login multi-role dengan session yang aman
- Perlindungan CSRF, XSS, dan SQL Injection (PDO Prepared Statement)
- Password hashing bcrypt (cost 12)
- Session timeout otomatis
- Log aktivitas lengkap (audit trail)

### Manajemen Pengguna
- 6 role: Administrator, Ketua, Sekretaris, Bendahara, Kasir, Anggota
- Role Anggota hanya melihat rekap keuangan (laporan bulanan dan tahunan) serta mengelola akunnya sendiri
- Hak akses berbasis peran
- Upload foto profil dan tanda tangan digital

### Transaksi Keuangan
- **Pemasukan**: Simpanan pokok/wajib/sukarela, angsuran, dan lain-lain
- **Pengeluaran**: Disimpan sebagai draf, lalu diajukan dan disetujui 3 tingkat (Bendahara → Sekretaris → Ketua)
- Nomor dokumen otomatis (TRM-2026-000001 untuk pemasukan, KLR-… untuk pengeluaran, KWT-… untuk kwitansi)
- Upload bukti pembayaran

### Kwitansi Digital
- Kwitansi otomatis setelah pengeluaran disetujui Ketua
- Format kwitansi profesional A4 (siap cetak)
- QR Code verifikasi keaslian dokumen (nomor kwitansi + token acak, dapat dibuka tanpa login)
- Konversi nominal ke terbilang otomatis dalam Bahasa Indonesia
- Tanda tangan digital pengurus (Ketua, Sekretaris, Bendahara, Kasir)

### Laporan Keuangan
- Laporan Harian, Bulanan, Tahunan, dan Buku Besar
- Laporan Arus Kas dengan running balance
- Laporan per kategori
- Preview di browser + cetak (Print CSS)

### Dashboard
- Statistik ringkasan keuangan real-time
- Grafik arus kas 12 bulan dengan bulan berjalan disorot (Chart.js)
- Surplus/defisit bertanda +/− dan proporsi pemasukan terhadap pengeluaran
- Antrean pengeluaran yang menunggu persetujuan, dengan notifikasi di lonceng navbar
- Daftar saldo per rekening

### Master Data
- Kategori transaksi (pemasukan & pengeluaran)
- Rekening dan kas
- Sumber dana, unit usaha, data anggota
- Pengaturan sistem

### Backup & Restore
- Backup database ke file SQL
- Restore dari file backup tersimpan atau upload file
- Riwayat backup dengan download

### Antarmuka
- Netral slate sejuk dengan satu aksen biru; biru muda untuk menu aktif dan seleksi
- Huruf IBM Plex Sans untuk antarmuka, IBM Plex Mono untuk angka dan nomor dokumen
- Mode terang dan gelap
- Responsive (mobile-friendly)
- Sidebar collapsible
- Toast notification, SweetAlert2, DataTables

---

## Tampilan

| Dashboard (mode terang) | Dashboard (mode gelap) |
|---|---|
| <img src="docs/screenshots/dashboard.jpg" alt="Dashboard mode terang"> | <img src="docs/screenshots/dashboard-gelap.jpg" alt="Dashboard mode gelap"> |
| **Daftar pemasukan** | **Halaman masuk** |
| <img src="docs/screenshots/pemasukan.jpg" alt="Daftar transaksi pemasukan"> | <img src="docs/screenshots/login.jpg" alt="Halaman masuk"> |
| **Akun Anggota: rekap bulanan** | |
| <img src="docs/screenshots/anggota.jpg" alt="Akun Anggota hanya melihat laporan bulanan dan tahunan"> | |

Tangkapan layar memakai data contoh koperasi, bukan data nyata.

---

## Persyaratan Sistem

| Komponen | Minimum | Disarankan |
|----------|---------|------------|
| PHP      | 8.0     | 8.2+       |
| MySQL    | 5.7     | 8.0 / MariaDB 10.5+ |
| Apache   | 2.4 dengan `mod_rewrite` dan `AllowOverride All` | 2.4+ |
| RAM      | 256 MB  | 512 MB+    |

**Ekstensi PHP yang diperlukan:**
`pdo`, `pdo_mysql`, `mbstring`, `json`, `fileinfo`, `gd`, `zip`

---

## Instalasi

### Metode 1: Installer Otomatis (Direkomendasikan)

```bash
# 1. Clone repository
git clone https://github.com/bomoioi-hub/koperasi.git

# 2. Pindah ke folder htdocs XAMPP
cp -r koperasi /xampp/htdocs/koperasi

# 3. Pastikan Apache & MySQL aktif di XAMPP Control Panel

# 4. Buka browser dan akses installer
http://localhost/koperasi/installer
```

Installer membuat `config/config.php` dari `config/config.example.php`, termasuk `APP_URL` yang dideteksi dari alamat installer. Ikuti panduan 4 langkah:
1. Pemeriksaan prasyarat sistem
2. Konfigurasi database
3. Import database otomatis
4. Selesai

---

### Metode 2: Instalasi Manual

**Langkah 1 — Clone/Download**
```bash
git clone https://github.com/bomoioi-hub/koperasi.git /xampp/htdocs/koperasi
```

**Langkah 2 — Buat Database**
```sql
CREATE DATABASE db_koperasi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

**Langkah 3 — Import Schema**
```bash
mysql -u root -p db_koperasi < database/koperasi.sql
```

**Langkah 4 — Konfigurasi**

Salin template, lalu sesuaikan isinya. `config/config.php` tidak disimpan di Git karena berisi kredensial database.
```bash
cp config/config.example.php config/config.php
```

Edit file `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_koperasi');
define('DB_USER', 'root');
define('DB_PASS', '');          // Sesuaikan dengan password MySQL Anda
define('APP_URL', 'http://localhost/koperasi');
```

**Langkah 5 — Permission Folder**
```bash
chmod 755 uploads/ logs/ database/ reports/
```

Pastikan `mod_rewrite` Apache aktif dan `AllowOverride All` diizinkan untuk folder aplikasi (bawaan XAMPP sudah begitu). Tanpa itu, semua menu selain beranda akan menampilkan 404.

**Langkah 6 — Buka Aplikasi**
```
http://localhost/koperasi
```

---

## Deploy ke Hosting

Langkah berikut berlaku untuk hosting bersama berbasis Apache, termasuk hosting gratis seperti InfinityFree. Nama menu di panel bisa berbeda antar penyedia.

1. **Buat database** lewat panel hosting. Catat host MySQL, nama database, username, dan password yang ditampilkan panel. Di hosting bersama nama database biasanya berawalan akun (mis. `if0_…`), dan pengguna tidak diizinkan membuat database sendiri; installer menyesuaikan dengan itu.
2. **Unggah semua berkas** ke folder web (mis. `htdocs/`) lewat FTP (FileZilla) atau file manager. Pastikan berkas yang namanya diawali titik ikut terunggah: `.htaccess` di root dan di folder `config/`, `controllers/`, `models/`, `helpers/`, `views/`, `database/`, `logs/`, `reports/`, `uploads/`. Di FileZilla, aktifkan *Server → Force showing hidden files* bila berkas itu tidak terlihat.
3. **Buka `https://domain-anda/installer/`** dan isi data database dari langkah 1. Installer mengimpor tabel ke database tersebut, menulis `config/config.php`, mengisi `APP_URL` dari alamat yang sedang dibuka, lalu mengunci dirinya. Bila impor sebelumnya gagal di tengah jalan, centang **Kosongkan tabel SiKUAN** agar impor diulang dari awal; installer hanya menghapus 17 tabel milik SiKUAN. Bila impor gagal, pesan error menyebut nomor perintah SQL dan pesan dari server.
4. **Ubah `APP_ENV` menjadi `production`** di `config/config.php` agar pesan error PHP tidak tampil ke pengunjung. Bila situs memakai HTTPS, ubah juga `session.cookie_secure` menjadi `1` di `bootstrap.php`.
5. **Masuk sebagai `admin`** dan segera ganti password semua akun bawaan.

Untuk memperbarui instalasi yang sudah berjalan, timpa berkas aplikasi kecuali `config/config.php`, `uploads/`, dan `database/backups/`. Perubahan skema (kolom `kode_verifikasi`, role Anggota) diterapkan otomatis saat fitur terkait pertama kali dipakai.

Alamat CSS dan JavaScript diberi penanda versi dari waktu berkas diubah (`app.js?v=…`), sehingga pembaruan langsung terpakai walaupun hosting menyuruh browser menyimpan berkas statis hingga 30 hari. Pengguna tidak perlu menekan Ctrl+F5 setelah pembaruan, kecuali satu kali bila browser masih memakai halaman dari versi sebelum penanda ini ada.

---

## Konfigurasi

File konfigurasi utama: `config/config.php` (dibuat installer atau disalin dari `config/config.example.php`, dan diabaikan oleh Git)

```php
// Database
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'db_koperasi');
define('DB_USER',    'root');
define('DB_PASS',    '');

// Aplikasi
define('APP_URL',    'http://localhost/koperasi');
define('APP_ENV',    'development');  // Ganti 'production' saat live (installer tidak mengubahnya)

// Session
define('SESSION_LIFETIME', 3600);    // Timeout 1 jam

// Upload
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // Maks 5 MB
```

---

## Akun Default

> **Segera ganti semua password setelah instalasi pertama.**

| Username     | Password    | Role         |
|--------------|-------------|--------------|
| `admin`      | `Admin@123` | Administrator |
| `ketua`      | `Admin@123` | Ketua        |
| `sekretaris` | `Admin@123` | Sekretaris   |
| `bendahara`  | `Admin@123` | Bendahara    |
| `kasir`      | `Admin@123` | Kasir        |
| `anggota`    | `Admin@123` | Anggota (hanya rekap keuangan) |

---

## Struktur Folder

```
koperasi/
├── assets/
│   ├── css/app.css          # CSS kustom utama
│   └── js/app.js            # JavaScript utama
├── config/
│   ├── config.example.php   # Template konfigurasi (disalin menjadi config.php)
│   └── Database.php         # Kelas koneksi PDO (Singleton)
├── controllers/             # Controller tiap modul
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── PemasukanController.php
│   ├── PengeluaranController.php
│   ├── KwitansiController.php
│   ├── AnggotaController.php
│   ├── LaporanController.php
│   ├── BackupController.php
│   └── ...
├── database/
│   ├── koperasi.sql         # Schema + data awal
│   └── backups/             # File backup tersimpan
├── helpers/
│   ├── functions.php        # Fungsi utilitas global
│   ├── SecurityHelper.php   # CSRF, sanitasi, hashing
│   ├── TerbilangHelper.php  # Konversi angka ke kata
│   ├── NomorHelper.php      # Auto-increment nomor dokumen
│   └── AuditHelper.php      # Pencatatan audit trail
├── installer/               # Installer otomatis (terkunci oleh installer/.installed)
├── logs/                    # Error log aplikasi
├── models/
│   ├── UserModel.php
│   └── TransaksiModel.php
├── reports/                 # File laporan yang digenerate
├── uploads/                 # File yang diunggah pengguna
├── views/
│   ├── layouts/             # Header dan footer template
│   ├── auth/                # Halaman login
│   ├── dashboard/           # Dashboard
│   ├── pemasukan/           # CRUD pemasukan
│   ├── pengeluaran/         # CRUD + approval pengeluaran
│   ├── kwitansi/            # Tampil & cetak kwitansi
│   ├── laporan/             # Halaman laporan
│   └── ...
├── docs/screenshots/        # Tangkapan layar untuk README
├── bootstrap.php            # Loader utama; mengarahkan ke installer bila config.php belum ada
├── index.php                # Front controller (router)
├── .htaccess                # URL rewrite dan proteksi folder
├── .gitignore               # config.php, backup, log, unggahan
└── README.md
```

---

## Hak Akses Role Anggota

Akun Anggota dibuat Administrator lewat **Manajemen user** dengan memilih role *Anggota*. Pada instalasi lama, role ini ditambahkan otomatis saat formulir pengguna dibuka.

| Boleh | Tidak boleh |
|---|---|
| Laporan bulanan dan tahunan (rekap per kategori dan per bulan), termasuk cetak | Dashboard, laporan harian, arus kas, buku besar (berisi transaksi per anggota) |
| Profil sendiri dan ganti password | Pemasukan, pengeluaran, persetujuan, kwitansi, data anggota, master data, administrasi |
| Verifikasi QR kwitansi (publik) | API selain notifikasi |

Pembatasan diterapkan terpusat di `index.php` (`aksesAnggota()` di `helpers/functions.php`), sehingga berlaku juga untuk permintaan POST dan URL yang diketik langsung.

## Alur Approval Pengeluaran

```
Kasir/Admin                 Bendahara             Sekretaris             Ketua
     │                          │                     │                     │
  [Simpan] → Draft              │                     │                     │
  [Ajukan] ──────────► Menunggu Bendahara ──► Menunggu Sekretaris ──► Menunggu Ketua
                         Setuju / Tolak         Setuju / Tolak       Setuju → Disetujui,
                                                                       saldo dikurangi,
                                                                       kwitansi dibuat
```

Penolakan di tingkat mana pun mengembalikan pengeluaran ke **Draft**, sehingga bisa diperbaiki lalu diajukan ulang. Setiap keputusan tercatat beserta catatannya di riwayat persetujuan.

---

## Library yang Digunakan

| Library           | Versi    | Lisensi | Kegunaan                      |
|-------------------|----------|---------|-------------------------------|
| Bootstrap         | 5.3.3    | MIT     | Framework CSS/UI              |
| Bootstrap Icons   | 1.11.3   | MIT     | Ikon vektor                   |
| jQuery            | 3.7.1    | MIT     | Manipulasi DOM & AJAX         |
| DataTables        | 1.13.8   | MIT     | Tabel interaktif              |
| Chart.js          | 4.4.2    | MIT     | Grafik keuangan               |
| SweetAlert2       | 11.10.6  | MIT     | Dialog konfirmasi             |
| QRCode.js         | 1.5.3    | MIT     | Generator QR Code             |
| IBM Plex Sans/Mono | —       | OFL     | Huruf antarmuka (Google Fonts) |

Seluruh library dimuat dari CDN publik (jsDelivr, Google Fonts). Tanpa koneksi internet, tampilan memakai huruf sistem.

---

## Panduan Pengembangan

### Menambah Modul Baru

1. Buat controller di `controllers/NamaModulController.php`
2. Buat folder view di `views/namamodul/`
3. Daftarkan route di `index.php` dalam array `$routes`
4. Tambahkan menu di `views/layouts/header.php`

Catatan:
- URL bersih seperti `modul/aksi` tidak mengisi `$_GET['action']`. Baca aksi dari `$_GET['action'] ?? ($segments[1] ?? '')`, seperti di `ProfilController` dan `MasterController`; `$segments` disiapkan oleh `index.php`.
- Aksi `hapus` dan `toggle` otomatis wajib POST bertoken CSRF (penjaga di `index.php`). Tautan `<a href="...action=hapus...">` di view tetap bisa dipakai: `assets/js/app.js` mengirimnya sebagai POST, dengan dialog konfirmasi bila tautan memiliki atribut `data-confirm-delete`.
- Role Anggota hanya bisa membuka rute yang diizinkan `aksesAnggota()` di `helpers/functions.php`. Modul baru otomatis tertutup bagi Anggota.

### Menambah Laporan Baru

Tambahkan kondisi baru di `controllers/LaporanController.php` dengan variabel `$segment` yang sesuai, lalu buat view di `views/laporan/namalaporan.php`. Sertakan `<input type="hidden" name="tipe" value="namalaporan">` di form filternya. Bila laporan boleh dilihat Anggota, tambahkan namanya ke `LAPORAN_ANGGOTA`.

---

## Keamanan

- Semua query menggunakan PDO Prepared Statement
- Input disanitasi menggunakan `SecurityHelper::sanitizeString()`
- Output di-escape menggunakan `e()` (wrapper `htmlspecialchars`)
- CSRF protection pada setiap form POST
- Session timeout dan regenerasi ID berkala
- Upload file divalidasi tipe MIME (bukan hanya ekstensi)
- `.htaccess` di root mengarahkan URL bersih ke `index.php` dan menolak akses langsung ke folder kode dan data (`config/`, `controllers/`, `models/`, `helpers/`, `views/`, `database/`, `logs/`, `reports/`) serta berkas `.sql`, `.log`, dan berkas tersembunyi
- Setiap folder tersebut juga memiliki `.htaccess` sendiri sebagai lapis kedua
- Folder `uploads/` hanya melayani gambar dan PDF; skrip PHP di dalamnya tidak dijalankan
- Installer terkunci setelah instalasi selesai (berkas `installer/.installed`)
- Aksi yang mengubah data hanya lewat POST bertoken CSRF: simpan, pengajuan, persetujuan, serta seluruh aksi `hapus` dan `toggle` (dijaga terpusat di `index.php`)
- Role Anggota dibatasi terpusat di `index.php`, termasuk untuk permintaan POST dan API
- QR kwitansi memuat token acak 20 karakter, sehingga keabsahan kwitansi tidak bisa ditebak dari nomor urut. Kwitansi yang dibuat sebelum fitur ini tetap bisa diverifikasi, tetapi halaman verifikasinya hanya menampilkan nomor, tanggal, nominal, dan status

---

## Riwayat Perubahan

### v2.1.0 — Desember 2026

Diuji ujung ke ujung pada Apache 2.4, PHP 8.3, dan MariaDB 10.11, termasuk kondisi hosting bersama (database sudah dibuat, pengguna tanpa hak `CREATE DATABASE`).

**Baru**
- Role Anggota yang hanya melihat rekap keuangan ([#7](https://github.com/bomoioi-hub/koperasi/pull/7))
- Token acak pada QR kwitansi ([#6](https://github.com/bomoioi-hub/koperasi/pull/6))
- Tampilan baru: tema biru, IBM Plex, grafik arus kas, mode gelap yang dirapikan ([#1](https://github.com/bomoioi-hub/koperasi/pull/1), [#2](https://github.com/bomoioi-hub/koperasi/pull/2))
- `.htaccess` untuk URL bersih dan proteksi folder ([#3](https://github.com/bomoioi-hub/koperasi/pull/3)); `config.php` keluar dari Git ([#4](https://github.com/bomoioi-hub/koperasi/pull/4))

**Diperbaiki**
- Tidak ada akun bawaan yang bisa login (hash password rusak) ([#5](https://github.com/bomoioi-hub/koperasi/pull/5))
- Impor database mengabaikan nama database pilihan dan gagal di hosting bersama ([#5](https://github.com/bomoioi-hub/koperasi/pull/5))
- Setiap pemasukan baru gagal disimpan karena transaksi database bersarang ([#5](https://github.com/bomoioi-hub/koperasi/pull/5))
- Semua menu selain beranda 404 tanpa `.htaccess`; berkas SQL, konfigurasi, dan backup bisa diunduh; skrip di `uploads/` ikut dijalankan ([#3](https://github.com/bomoioi-hub/koperasi/pull/3))
- Installer tidak pernah terkunci ([#3](https://github.com/bomoioi-hub/koperasi/pull/3)); kata sandi berisi tanda kutip merusak `config.php` ([#4](https://github.com/bomoioi-hub/koperasi/pull/4))
- Menu master, profil, dan laporan selalu membuka halaman yang salah ([#5](https://github.com/bomoioi-hub/koperasi/pull/5), [#7](https://github.com/bomoioi-hub/koperasi/pull/7))
- Notifikasi tidak pernah dimuat dan menghentikan skrip lain ([#5](https://github.com/bomoioi-hub/koperasi/pull/5))
- Surplus/defisit tanpa tanda; nama bulan berbahasa Inggris ([#1](https://github.com/bomoioi-hub/koperasi/pull/1))
- Cetak kwitansi dari daftar pengeluaran selalu "tidak ditemukan" ([#6](https://github.com/bomoioi-hub/koperasi/pull/6))
- Aksi hapus/toggle bisa dipicu lewat tautan tanpa token CSRF; hapus backup selalu gagal (403); satu pustaka CDN yang gagal menghentikan semua skrip halaman

**Perbaikan setelah deploy ke InfinityFree**
- Impor database di installer gagal tanpa keterangan di hosting bersama; kini impor dijalankan per perintah dengan pesan error yang jelas, menangani database yang belum dibuat di panel, dan bisa mengosongkan sisa impor yang gagal ([#9](https://github.com/bomoioi-hub/koperasi/pull/9))
- Peringatan DataTables *Incorrect column count* setiap membuka tabel kosong, misalnya Data anggota; jarak kontrol tabel dirapikan ([#10](https://github.com/bomoioi-hub/koperasi/pull/10))
- CSS dan JavaScript versi lama tertahan cache browser hingga 30 hari setelah pembaruan ([#11](https://github.com/bomoioi-hub/koperasi/pull/11))

---

## Lisensi

Proyek ini dilisensikan di bawah **MIT License**.

```
MIT License

Copyright (c) 2026 SiKUAN Contributors

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.
```

---

<p align="center">
  Dibuat untuk koperasi Indonesia<br>
  <strong>SiKUAN v2.1</strong> · Open source · Lisensi MIT
</p>
