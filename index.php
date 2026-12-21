<?php
/**
 * Front Controller — index.php
 * Titik masuk tunggal seluruh aplikasi SiKUAN.
 * Menerima semua request, mem-parse URI, dan mendelegasikan ke controller yang tepat.
 */

// Muat bootstrap aplikasi
require_once __DIR__ . '/bootstrap.php';

// ============================================================
// ROUTER SEDERHANA
// Mengurai URI menjadi segmen controller dan action
// ============================================================

// Hapus base path dari URI agar relative
$requestUri  = $_SERVER['REQUEST_URI'] ?? '/';
$basePath    = parse_url(APP_URL, PHP_URL_PATH) ?? '';
$uri         = substr($requestUri, strlen($basePath));
$uri         = parse_url($uri, PHP_URL_PATH) ?? '/';
$uri         = trim($uri, '/');

// Pisah URI ke segmen pertama sebagai nama controller
$segments    = explode('/', $uri);
$controllerName = $segments[0] ?: 'dashboard';

// Peta URI ke file controller
$routes = [
    ''             => 'DashboardController',
    'dashboard'    => 'DashboardController',
    'login'        => 'AuthController',
    'auth'         => 'AuthController',
    'pemasukan'    => 'PemasukanController',
    'pengeluaran'  => 'PengeluaranController',
    'kwitansi'     => 'KwitansiController',
    'anggota'      => 'AnggotaController',
    'users'        => 'UserController',
    'pengurus'     => 'PengurusController',
    'profil'       => 'ProfilController',
    'master'       => 'MasterController',
    'laporan'      => 'LaporanController',
    'backup'       => 'BackupController',
    'audit'        => 'AuditController',
    'api'          => 'ApiController',
    'verifikasi'   => 'KwitansiController', // Alias untuk QR code verifikasi
    'installer'    => 'InstallerController',
];

// Resolusi halaman 404 jika controller tidak ditemukan
if (!array_key_exists($controllerName, $routes)) {
    http_response_code(404);

    // Jika sudah login, tampilkan 404 dalam layout
    if (isLoggedIn()) {
        $pageTitle   = 'Halaman Tidak Ditemukan';
        $activePage  = '';
        $breadcrumbs = [['label' => '404', 'url' => '']];
        require_once __DIR__ . '/views/layouts/header.php';
        echo '<div class="text-center py-5">
                <div class="display-1 text-muted mb-3">404</div>
                <h4>Halaman tidak ditemukan</h4>
                <p class="text-muted">URL yang Anda akses tidak tersedia.</p>
                <a href="' . url('dashboard') . '" class="btn btn-primary">Kembali ke Dashboard</a>
              </div>';
        require_once __DIR__ . '/views/layouts/footer.php';
    } else {
        require_once __DIR__ . '/views/auth/login.php';
    }
    exit;
}

// Alihkan khusus 'verifikasi' ke KwitansiController dengan action verifikasi
if ($controllerName === 'verifikasi') {
    $_GET['action'] = 'verifikasi';
}

// Aksi hapus/toggle mengubah data: wajib POST bertoken CSRF.
// Tautan di halaman dikirim sebagai POST oleh assets/js/app.js.
if (isLoggedIn() && in_array($_GET['action'] ?? '', ['hapus', 'toggle'], true)) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        setFlash('warning', 'Aksi ini hanya bisa dijalankan dari tombol di halaman.');
        $kembali = $controllerName . (isset($_GET['modul']) ? '?modul=' . urlencode((string)$_GET['modul']) : '');
        redirect($kembali ?: 'dashboard');
    }
    SecurityHelper::verifyCsrf();
}

// Peran Anggota: hanya rekap keuangan dan akun sendiri
if (isLoggedIn() && isAnggota() && !aksesAnggota($controllerName, $segments)) {
    if ($controllerName === 'api') {
        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    redirect('laporan/bulanan');
}

// Muat dan jalankan controller
$controllerFile = __DIR__ . '/controllers/' . $routes[$controllerName] . '.php';

if (!file_exists($controllerFile)) {
    // File controller belum diimplementasikan → tampilkan pesan placeholder
    if (isLoggedIn()) {
        $pageTitle   = 'Segera Hadir';
        $activePage  = $controllerName;
        $breadcrumbs = [['label' => ucfirst($controllerName), 'url' => '']];
        require_once __DIR__ . '/views/layouts/header.php';
        echo '<div class="text-center py-5">
                <div class="display-1 text-muted mb-3"><i class="bi bi-gear-fill"></i></div>
                <h4>Modul <strong>' . e(ucfirst($controllerName)) . '</strong> sedang dalam pengembangan</h4>
                <p class="text-muted">Fitur ini akan segera tersedia.</p>
                <a href="' . url('dashboard') . '" class="btn btn-primary">Kembali ke Dashboard</a>
              </div>';
        require_once __DIR__ . '/views/layouts/footer.php';
    } else {
        redirect('login');
    }
    exit;
}

require_once $controllerFile;
