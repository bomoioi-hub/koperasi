<?php
/**
 * TEMPLATE KONFIGURASI — config.example.php
 *
 * CARA PENGGUNAAN:
 *   1. Salin file ini: cp config.example.php config.php
 *   2. Isi nilai sesuai lingkungan Anda
 *   3. JANGAN commit config.php ke GitHub (sudah ada di .gitignore)
 *
 * File ini AMAN untuk dipush ke repository publik.
 */

// ============================================================
// KONFIGURASI DATABASE
// Sesuaikan dengan pengaturan MySQL/MariaDB XAMPP Anda
// ============================================================
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'db_koperasi');   // Ganti jika nama database berbeda
define('DB_USER', 'root');          // Username MySQL (default XAMPP: root)
define('DB_PASS', '');              // Password MySQL (default XAMPP: kosong)
define('DB_CHARSET', 'utf8mb4');

// ============================================================
// KONFIGURASI APLIKASI
// Sesuaikan APP_URL dengan path instalasi Anda di XAMPP
// Contoh: http://localhost/koperasi  atau  http://localhost/sikuan
// ============================================================
define('APP_NAME',      'SiKUAN');
define('APP_FULL_NAME', 'Sistem Informasi Keuangan Koperasi');
define('APP_VERSION',   '2.0.0');
define('APP_URL',       'http://localhost/koperasi');  // <-- GANTI SESUAI PATH ANDA
define('APP_ENV',       'development');  // Ganti ke 'production' saat deploy ke server

// ============================================================
// KONFIGURASI PATH (tidak perlu diubah)
// ============================================================
define('BASE_PATH',   dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('LOG_PATH',    BASE_PATH . '/logs');
define('REPORT_PATH', BASE_PATH . '/reports');

// ============================================================
// KONFIGURASI SESSION
// ============================================================
define('SESSION_LIFETIME', 3600);   // Timeout session: 1 jam (3600 detik)
define('SESSION_NAME',     'sikuan_sess');

// ============================================================
// KONFIGURASI UPLOAD FILE
// ============================================================
define('MAX_UPLOAD_SIZE',    5 * 1024 * 1024);  // Maks 5 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES',   ['application/pdf', 'image/jpeg', 'image/png']);

// ============================================================
// KONFIGURASI KEAMANAN
// ============================================================
define('CSRF_TOKEN_LENGTH', 32);
define('PASSWORD_COST',     12);  // bcrypt cost — semakin besar semakin aman tapi lebih lambat

// ============================================================
// TIMEZONE
// ============================================================
date_default_timezone_set('Asia/Jakarta');

// ============================================================
// PELAPORAN ERROR
// development: tampilkan error | production: sembunyikan error
// ============================================================
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
