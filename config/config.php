<?php
/**
 * Konfigurasi Koneksi Database
 * Sistem Informasi Keuangan Koperasi (SiKUAN)
 * 
 * File ini berisi pengaturan koneksi database menggunakan PDO.
 * Ubah nilai sesuai konfigurasi XAMPP lokal Anda.
 */

// ============================================================
// KONFIGURASI DATABASE
// ============================================================
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'db_koperasi');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ============================================================
// KONFIGURASI APLIKASI
// ============================================================
define('APP_NAME', 'SiKUAN');
define('APP_FULL_NAME', 'Sistem Informasi Keuangan Koperasi');
define('APP_VERSION', '2.0.0');
define('APP_URL', 'http://localhost/koperasi');
define('APP_ENV', 'development'); // development | production

// ============================================================
// KONFIGURASI PATH
// ============================================================
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('LOG_PATH', BASE_PATH . '/logs');
define('REPORT_PATH', BASE_PATH . '/reports');

// ============================================================
// KONFIGURASI SESSION
// ============================================================
define('SESSION_LIFETIME', 3600);  // 1 jam dalam detik
define('SESSION_NAME', 'sikuan_sess');

// ============================================================
// KONFIGURASI UPLOAD
// ============================================================
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB dalam bytes
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_DOC_TYPES', ['application/pdf', 'image/jpeg', 'image/png']);

// ============================================================
// KONFIGURASI KEAMANAN
// ============================================================
define('CSRF_TOKEN_LENGTH', 32);
define('PASSWORD_COST', 12);      // bcrypt cost factor

// ============================================================
// TIMEZONE
// ============================================================
date_default_timezone_set('Asia/Jakarta');

// ============================================================
// PELAPORAN ERROR (matikan di production)
// ============================================================
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
