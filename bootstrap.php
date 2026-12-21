<?php
/**
 * Bootstrap Aplikasi
 * File ini dimuat pertama kali oleh index.php dan setiap controller.
 * Bertugas memuat konfigurasi, inisialisasi sesi, dan autoload kelas.
 */

// Muat konfigurasi utama. config.php tidak disimpan di Git (lihat .gitignore).
if (!file_exists(__DIR__ . '/config/config.php')) {
    if (file_exists(__DIR__ . '/installer/.installed')
        && @copy(__DIR__ . '/config/config.example.php', __DIR__ . '/config/config.php')) {
        // Instalasi lama yang kehilangan config.php setelah git pull: pakai nilai bawaan
    } else {
        // Instalasi baru: jalankan installer untuk membuat config.php
        $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
        header('Location: ' . $base . '/installer/');
        exit;
    }
}
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';

// ============================================================
// KONFIGURASI SESSION YANG AMAN
// ============================================================
ini_set('session.name', SESSION_NAME);
ini_set('session.cookie_httponly', '1');           // Cegah akses cookie via JavaScript
ini_set('session.cookie_secure', '0');             // Set 1 jika menggunakan HTTPS
ini_set('session.cookie_samesite', 'Strict');      // Cegah CSRF lintas situs
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
ini_set('session.use_strict_mode', '1');           // Cegah session fixation

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Regenerasi session ID setiap 30 menit untuk mencegah session hijacking
if (!isset($_SESSION['last_regenerate'])) {
    $_SESSION['last_regenerate'] = time();
} elseif (time() - $_SESSION['last_regenerate'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['last_regenerate'] = time();
}

// ============================================================
// AUTOLOADER SEDERHANA
// Memuat kelas secara otomatis dari folder models, controllers, helpers
// ============================================================
spl_autoload_register(function (string $className) {
    $paths = [
        BASE_PATH . '/models/' . $className . '.php',
        BASE_PATH . '/controllers/' . $className . '.php',
        BASE_PATH . '/helpers/' . $className . '.php',
        BASE_PATH . '/libraries/' . $className . '.php',
        BASE_PATH . '/config/' . $className . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// ============================================================
// MUAT HELPER GLOBAL
// ============================================================
require_once BASE_PATH . '/helpers/functions.php';
require_once BASE_PATH . '/helpers/SecurityHelper.php';
require_once BASE_PATH . '/helpers/TerbilangHelper.php';
require_once BASE_PATH . '/helpers/NomorHelper.php';
