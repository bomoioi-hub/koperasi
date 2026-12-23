<?php
/**
 * Helper Fungsi Global
 * Berisi fungsi-fungsi utilitas yang digunakan di seluruh aplikasi.
 */

// ============================================================
// FUNGSI REDIRECT DAN URL
// ============================================================

/**
 * Redirect ke URL tertentu dan hentikan eksekusi.
 *
 * @param string $url URL tujuan (relatif terhadap APP_URL)
 */
function redirect(string $url): void
{
    header('Location: ' . APP_URL . '/' . ltrim($url, '/'));
    exit;
}

/**
 * Menghasilkan URL lengkap dari path relatif.
 *
 * @param string $path Path relatif
 * @return string      URL lengkap
 */
function url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Menghasilkan URL aset (CSS, JS, gambar).
 *
 * @param string $path Path relatif dalam folder assets
 * @return string      URL lengkap aset
 */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $url  = APP_URL . '/assets/' . $path;

    // Penanda versi dari waktu berkas diubah. Hosting seperti InfinityFree menyuruh
    // browser menyimpan CSS/JS selama 30 hari; tanpa penanda ini pembaruan tidak
    // terlihat sampai cache kedaluwarsa atau pengguna menekan Ctrl+F5.
    $file = BASE_PATH . '/assets/' . strtok($path, '?');
    if (is_file($file)) {
        $url .= (str_contains($path, '?') ? '&' : '?') . 'v=' . filemtime($file);
    }
    return $url;
}

// ============================================================
// FUNGSI FORMAT ANGKA DAN TANGGAL
// ============================================================

/**
 * Memformat angka menjadi format mata uang Rupiah.
 * Contoh: 1250000 → Rp 1.250.000
 *
 * @param float  $angka   Nilai numerik
 * @param bool   $prefix  Apakah menampilkan prefix "Rp"
 * @return string         String terformat
 */
function rupiahFormat(float $angka, bool $prefix = true): string
{
    $formatted = number_format($angka, 0, ',', '.');
    return $prefix ? 'Rp ' . $formatted : $formatted;
}

/**
 * Memformat tanggal ke format Indonesia yang panjang.
 * Contoh: 2026-06-29 → 29 Juni 2026
 *
 * @param string $tanggal Tanggal dalam format Y-m-d
 * @return string         Tanggal dalam format Indonesia
 */
function tanggalIndonesia(string $tanggal): string
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $ts = strtotime($tanggal);
    return date('j', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Nama bulan dalam Bahasa Indonesia.
 * Contoh: namaBulan(12) → Desember, namaBulan(12, true) → Des
 *
 * @param int  $bulan  Nomor bulan 1–12
 * @param bool $pendek Pakai singkatan tiga huruf
 * @return string      Nama bulan
 */
function namaBulan(int $bulan, bool $pendek = false): string
{
    $nama = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
             'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $n = $nama[max(1, min(12, $bulan))];
    return $pendek ? ($bulan === 8 ? 'Agu' : substr($n, 0, 3)) : $n;
}

/**
 * Memformat tanggal dan waktu.
 * Contoh: 2026-06-29 14:30:00 → 29 Juni 2026, 14:30 WIB
 *
 * @param string $datetime Datetime dalam format Y-m-d H:i:s
 * @return string          Datetime terformat
 */
function datetimeIndonesia(string $datetime): string
{
    return tanggalIndonesia(substr($datetime, 0, 10)) . ', ' . substr($datetime, 11, 5) . ' WIB';
}

// ============================================================
// FUNGSI KEAMANAN OUTPUT
// ============================================================

/**
 * Membersihkan output untuk mencegah XSS.
 * SELALU gunakan fungsi ini saat menampilkan data dari database ke HTML.
 *
 * @param mixed $value Nilai yang akan dibersihkan
 * @return string      String yang aman untuk ditampilkan di HTML
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// ============================================================
// FUNGSI SESSION DAN FLASH MESSAGE
// ============================================================

/**
 * Mengecek apakah pengguna sudah login.
 *
 * @return bool True jika sudah login
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Memaksa pengguna login jika belum.
 * Menyimpan URL yang dimaksud agar bisa diredirect setelah login.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '';
        redirect('login');
    }

    // Periksa timeout sesi
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
        session_destroy();
        redirect('login?timeout=1');
    }
    $_SESSION['last_activity'] = time();
}

/**
 * Mengecek apakah pengguna memiliki role tertentu.
 *
 * @param string|array $roles Role atau array role yang diizinkan
 * @return bool               True jika pengguna memiliki role yang diizinkan
 */
function hasRole(string|array $roles): bool
{
    if (!isLoggedIn()) return false;
    $userRole = $_SESSION['user_role'] ?? '';
    if (is_array($roles)) {
        return in_array($userRole, $roles);
    }
    return $userRole === $roles;
}

/**
 * Memaksa pengguna memiliki role tertentu, redirect jika tidak.
 *
 * @param string|array $roles Role yang diizinkan
 */
/**
 * Peran Anggota hanya boleh melihat rekap keuangan (laporan bulanan dan tahunan)
 * serta mengelola akunnya sendiri. Laporan harian, arus kas, dan buku besar
 * tidak termasuk karena menampilkan transaksi per anggota beserta keterangannya.
 */
const LAPORAN_ANGGOTA = ['bulanan', 'tahunan'];

function isAnggota(): bool
{
    return ($_SESSION['user_role'] ?? '') === 'anggota';
}

/**
 * Apakah peran Anggota boleh membuka rute ini.
 *
 * @param string $controller Segmen pertama URL (mis. laporan, profil, api)
 * @param array  $segments   Seluruh segmen URL
 */
function aksesAnggota(string $controller, array $segments): bool
{
    $sub = $segments[1] ?? '';
    return match ($controller) {
        'auth', 'login', 'logout', 'verifikasi' => true,
        'laporan' => in_array($_GET['tipe'] ?? ($sub ?: 'bulanan'), LAPORAN_ANGGOTA, true),
        'profil'  => in_array($_GET['action'] ?? $sub, ['akun', 'ganti-password'], true),
        'api'     => in_array($sub, ['notifikasi', 'notifikasi-baca'], true),
        'kwitansi' => ($_GET['action'] ?? '') === 'verifikasi',
        default   => false,
    };
}

function requireRole(string|array $roles): void
{
    requireLogin();
    if (!hasRole($roles)) {
        setFlash('danger', 'Anda tidak memiliki izin untuk mengakses halaman tersebut.');
        redirect('dashboard');
    }
}

/**
 * Menyimpan flash message ke session.
 *
 * @param string $type    Tipe pesan: success, danger, warning, info
 * @param string $message Isi pesan
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Mengambil dan menghapus flash message dari session.
 *
 * @return array|null Array ['type', 'message'] atau null jika tidak ada
 */
function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Menampilkan flash message sebagai alert Bootstrap 5.
 */
function showFlash(): void
{
    $flash = getFlash();
    if ($flash) {
        echo '<div class="alert alert-' . e($flash['type']) . ' alert-dismissible fade show" role="alert">';
        echo '<i class="bi bi-' . ($flash['type'] === 'success' ? 'check-circle' : 'exclamation-triangle') . '-fill me-2"></i>';
        echo e($flash['message']);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

// ============================================================
// FUNGSI UPLOAD FILE
// ============================================================

/**
 * Mengunggah file ke folder yang ditentukan dengan validasi keamanan.
 *
 * @param array  $file        Array $_FILES['nama_field']
 * @param string $folder      Subfolder tujuan di dalam /uploads/
 * @param array  $allowedTypes Array tipe MIME yang diizinkan
 * @return array              ['success' => bool, 'filename' => string, 'error' => string]
 */
function uploadFile(array $file, string $folder, array $allowedTypes = []): array
{
    // Default ke gambar jika tidak ditentukan
    if (empty($allowedTypes)) {
        $allowedTypes = ALLOWED_IMAGE_TYPES;
    }

    // Validasi ada file yang diunggah
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Gagal mengunggah file.'];
    }

    // Validasi ukuran file
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'error' => 'Ukuran file melebihi batas maksimal (5 MB).'];
    }

    // Validasi tipe MIME yang sebenarnya (bukan hanya ekstensi)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'error' => 'Tipe file tidak diizinkan.'];
    }

    // Buat nama file unik untuk mencegah collision dan menghindari path traversal
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('', true) . '_' . time() . '.' . strtolower($ext);

    // Pastikan folder tujuan ada
    $targetDir = UPLOAD_PATH . '/' . trim($folder, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $targetPath = $targetDir . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $folder . '/' . $filename];
    }

    return ['success' => false, 'error' => 'Gagal memindahkan file yang diunggah.'];
}

// ============================================================
// FUNGSI UTILITAS LAIN
// ============================================================

/**
 * Mendapatkan IP address pengguna yang sebenarnya,
 * termasuk jika menggunakan proxy.
 *
 * @return string IP address
 */
function getUserIP(): string
{
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($ipKeys as $key) {
        if (!empty($_SERVER[$key])) {
            // Ambil IP pertama jika ada beberapa (dari proxy chain)
            $ip = explode(',', $_SERVER[$key])[0];
            $ip = trim($ip);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

/**
 * Mendapatkan User Agent browser pengguna.
 *
 * @return string User agent string
 */
function getUserAgent(): string
{
    return $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
}

/**
 * Memotong teks panjang dan menambahkan ellipsis.
 *
 * @param string $text   Teks asli
 * @param int    $length Panjang maksimal
 * @return string        Teks yang sudah dipotong
 */
function truncate(string $text, int $length = 50): string
{
    return mb_strlen($text) > $length
        ? mb_substr($text, 0, $length) . '...'
        : $text;
}

/**
 * Menghasilkan badge Bootstrap berdasarkan status.
 *
 * @param string $status Nilai status
 * @param array  $map    Pemetaan status ke warna badge ['Draft' => 'secondary', ...]
 * @return string        HTML badge
 */
function statusBadge(string $status, array $map = []): string
{
    $defaultMap = [
        'Draft'              => 'secondary',
        'Aktif'              => 'success',
        'Dikonfirmasi'       => 'success',
        'Disetujui'          => 'success',
        'Selesai'            => 'primary',
        'Menunggu Bendahara' => 'warning',
        'Menunggu Sekretaris'=> 'warning',
        'Menunggu Ketua'     => 'warning',
        'Batal'              => 'danger',
        'Tidak Aktif'        => 'danger',
        'Keluar'             => 'dark',
    ];

    $colorMap = array_merge($defaultMap, $map);
    $color = $colorMap[$status] ?? 'secondary';

    return '<span class="badge bg-' . $color . '">' . e($status) . '</span>';
}
