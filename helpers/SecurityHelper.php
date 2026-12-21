<?php
/**
 * Helper Keamanan
 * Menyediakan fungsi untuk perlindungan CSRF, sanitasi input,
 * dan validasi keamanan lainnya.
 */

class SecurityHelper
{
    /**
     * Menghasilkan CSRF token baru dan menyimpannya di session.
     * Token diregenerasi setiap permintaan form baru untuk keamanan optimal.
     *
     * @return string CSRF token
     */
    public static function generateCsrfToken(): string
    {
        $token = bin2hex(random_bytes(CSRF_TOKEN_LENGTH));
        $_SESSION['csrf_token'] = $token;
        $_SESSION['csrf_token_time'] = time();
        return $token;
    }

    /**
     * Mendapatkan CSRF token yang aktif, atau membuatnya jika belum ada.
     *
     * @return string CSRF token aktif
     */
    public static function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            return self::generateCsrfToken();
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Memvalidasi CSRF token dari form POST.
     * Token diperiksa kecocokan dan masa berlakunya (maksimal 2 jam).
     *
     * @param string $token Token yang dikirim dari form
     * @return bool         True jika token valid
     */
    public static function validateCsrfToken(string $token): bool
    {
        if (empty($_SESSION['csrf_token']) || empty($_SESSION['csrf_token_time'])) {
            return false;
        }

        // Periksa masa berlaku token (2 jam)
        if (time() - $_SESSION['csrf_token_time'] > 7200) {
            unset($_SESSION['csrf_token'], $_SESSION['csrf_token_time']);
            return false;
        }

        // Bandingkan token menggunakan perbandingan waktu-konstan (mencegah timing attack)
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Membuat field hidden input CSRF untuk formulir HTML.
     *
     * @return string HTML input hidden berisi CSRF token
     */
    public static function csrfField(): string
    {
        $token = self::getCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES) . '">';
    }

    /**
     * Memvalidasi CSRF dari request POST dan terminate jika tidak valid.
     * Dipanggil di awal setiap handler form POST.
     */
    public static function verifyCsrf(): void
    {
        // Sudah diverifikasi pada permintaan ini (mis. oleh penjaga di index.php):
        // jangan periksa ulang, karena token baru sudah dibuat setelah pemeriksaan pertama
        static $terverifikasi = false;
        if ($terverifikasi) {
            return;
        }

        $token = $_POST['csrf_token'] ?? '';
        if (!self::validateCsrfToken($token)) {
            http_response_code(403);
            die(json_encode(['status' => 'error', 'message' => 'Token keamanan tidak valid. Muat ulang halaman dan coba lagi.']));
        }
        // Regenerasi token setelah digunakan
        self::generateCsrfToken();
        $terverifikasi = true;
    }

    /**
     * Membersihkan string dari karakter berbahaya.
     * Menghilangkan tag HTML dan spasi berlebih.
     *
     * @param string $input String input
     * @return string       String yang bersih
     */
    public static function sanitizeString(string $input): string
    {
        return trim(strip_tags($input));
    }

    /**
     * Memvalidasi dan membersihkan nilai integer.
     *
     * @param mixed $input Nilai input
     * @return int|null    Integer yang valid atau null
     */
    public static function sanitizeInt(mixed $input): ?int
    {
        $filtered = filter_var($input, FILTER_VALIDATE_INT);
        return $filtered !== false ? (int)$filtered : null;
    }

    /**
     * Memvalidasi dan membersihkan nilai desimal (untuk nominal uang).
     *
     * @param mixed $input Nilai input (boleh berformat "1.250.000" atau "1250000")
     * @return float|null  Float yang valid atau null
     */
    public static function sanitizeDecimal(mixed $input): ?float
    {
        // Hapus titik ribuan (format Indonesia) dan konversi koma desimal ke titik
        $clean = str_replace(['.', ','], ['', '.'], (string)$input);
        $filtered = filter_var($clean, FILTER_VALIDATE_FLOAT);
        return $filtered !== false ? (float)$filtered : null;
    }

    /**
     * Memvalidasi format email.
     *
     * @param string $email Email yang akan divalidasi
     * @return string|false Email yang valid atau false
     */
    public static function validateEmail(string $email): string|false
    {
        return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
    }

    /**
     * Memvalidasi format tanggal (Y-m-d).
     *
     * @param string $tanggal String tanggal
     * @return bool           True jika format dan nilai valid
     */
    public static function validateDate(string $tanggal): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $tanggal);
        return $d && $d->format('Y-m-d') === $tanggal;
    }

    /**
     * Meng-hash password menggunakan bcrypt.
     *
     * @param string $password Password plaintext
     * @return string          Password yang sudah di-hash
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
    }

    /**
     * Memverifikasi password terhadap hash yang tersimpan.
     *
     * @param string $password Password plaintext dari input
     * @param string $hash     Hash yang tersimpan di database
     * @return bool            True jika password cocok
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
}
