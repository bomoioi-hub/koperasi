<?php
/**
 * Controller Autentikasi
 * Menangani proses login, logout, dan manajemen sesi pengguna.
 */

require_once BASE_PATH . '/bootstrap.php';

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Menampilkan halaman login.
     * Redirect ke dashboard jika pengguna sudah login.
     */
    public function showLogin(): void
    {
        if (isLoggedIn()) {
            redirect(isAnggota() ? 'laporan/bulanan' : 'dashboard');
        }

        $csrfToken = SecurityHelper::getCsrfToken();
        $timeout   = isset($_GET['timeout']);

        require_once BASE_PATH . '/views/auth/login.php';
    }

    /**
     * Memproses form login.
     * Memvalidasi username, password, dan status akun.
     * Menyimpan data sesi setelah login berhasil.
     */
    public function processLogin(): void
    {
        // Hanya terima method POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('login');
        }

        // Validasi CSRF token
        SecurityHelper::verifyCsrf();

        $username = SecurityHelper::sanitizeString($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            setFlash('danger', 'Username dan password wajib diisi.');
            redirect('login');
        }

        // Cari pengguna di database
        $user = $this->userModel->findByUsername($username);

        // Rate limiting sederhana menggunakan session (mencegah brute force)
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 0;
        }

        if ($user && SecurityHelper::verifyPassword($password, $user['password'])) {
            // Login berhasil — reset percobaan login
            $_SESSION['login_attempts'] = 0;

            // Regenerasi session ID untuk mencegah session fixation
            session_regenerate_id(true);

            // Simpan data sesi pengguna
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_nama']     = $user['nama'];
            $_SESSION['user_username'] = $user['username'];
            $_SESSION['user_role']     = $user['kode_role'];
            $_SESSION['user_role_name']= $user['nama_role'];
            $_SESSION['user_foto']     = $user['foto'];
            $_SESSION['last_activity'] = time();
            $_SESSION['last_regenerate']= time();

            // Perbarui data last login
            $this->userModel->updateLastLogin($user['id'], getUserIP());

            // Catat ke audit trail
            require_once BASE_PATH . '/helpers/AuditHelper.php';
            AuditHelper::logLogin($user['id'], $username, true);

            // Redirect ke halaman yang semula dimaksud, atau dashboard
            $redirectUrl = $_SESSION['redirect_after_login'] ?? '';
            unset($_SESSION['redirect_after_login']);

            redirect($redirectUrl ?: (isAnggota() ? 'laporan/bulanan' : 'dashboard'));
        } else {
            // Login gagal
            $_SESSION['login_attempts']++;

            // Catat percobaan login gagal
            if ($user) {
                require_once BASE_PATH . '/helpers/AuditHelper.php';
                AuditHelper::logLogin($user['id'], $username, false);
            }

            // Blokir setelah 5 percobaan gagal berturut-turut
            if ($_SESSION['login_attempts'] >= 5) {
                setFlash('danger', 'Terlalu banyak percobaan login gagal. Silakan tunggu beberapa menit.');
                // Dalam produksi: implementasikan delay atau lockout berbasis waktu
            } else {
                setFlash('danger', 'Username atau password salah.');
            }

            redirect('login');
        }
    }

    /**
     * Menangani proses logout.
     * Mencatat aktivitas, menghancurkan sesi, dan redirect ke login.
     */
    public function logout(): void
    {
        if (isLoggedIn()) {
            require_once BASE_PATH . '/helpers/AuditHelper.php';
            AuditHelper::logLogout();
        }

        // Hapus semua data sesi
        $_SESSION = [];

        // Hapus cookie sesi jika ada
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        session_destroy();
        redirect('login');
    }
}

// ============================================================
// ROUTING SEDERHANA
// ============================================================
$controller = new AuthController();
$action     = $_GET['action'] ?? 'login';

match ($action) {
    'login'   => $controller->showLogin(),
    'process' => $controller->processLogin(),
    'logout'  => $controller->logout(),
    default   => $controller->showLogin(),
};
