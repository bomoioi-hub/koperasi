<?php
/**
 * Helper Audit Trail
 * Mencatat seluruh aktivitas pengguna ke tabel audit_trail.
 * Dipanggil dari controller setelah setiap operasi penting.
 */

class AuditHelper
{
    /**
     * Mencatat satu entri aktivitas ke audit trail.
     *
     * @param string      $aksi         Jenis aktivitas (login, tambah, edit, hapus, cetak, dll)
     * @param string      $modul        Nama modul/halaman (pengeluaran, pemasukan, anggota, dll)
     * @param string|null $idReferensi  ID record yang terkait (opsional)
     * @param mixed       $dataLama     Data sebelum perubahan (untuk edit/hapus)
     * @param mixed       $dataBaru     Data setelah perubahan (untuk tambah/edit)
     * @param string|null $keterangan   Catatan tambahan
     */
    public static function log(
        string  $aksi,
        string  $modul,
        ?string $idReferensi = null,
        mixed   $dataLama    = null,
        mixed   $dataBaru    = null,
        ?string $keterangan  = null
    ): void {
        try {
            $db = Database::getInstance();

            $db->execute(
                "INSERT INTO audit_trail 
                    (id_user, aksi, modul, id_referensi, data_lama, data_baru, keterangan, ip_address, user_agent)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $_SESSION['user_id'] ?? null,
                    $aksi,
                    $modul,
                    $idReferensi,
                    $dataLama ? json_encode($dataLama, JSON_UNESCAPED_UNICODE) : null,
                    $dataBaru ? json_encode($dataBaru, JSON_UNESCAPED_UNICODE) : null,
                    $keterangan,
                    getUserIP(),
                    getUserAgent(),
                ]
            );
        } catch (Throwable $e) {
            // Jangan sampai kegagalan audit menghentikan operasi utama
            error_log('[AuditHelper] Gagal mencatat audit: ' . $e->getMessage());
        }
    }

    /**
     * Shortcut untuk mencatat aktivitas login.
     *
     * @param int    $userId   ID pengguna yang login
     * @param string $username Username yang digunakan
     * @param bool   $berhasil True jika login berhasil, false jika gagal
     */
    public static function logLogin(int $userId, string $username, bool $berhasil = true): void
    {
        self::log(
            aksi: $berhasil ? 'login' : 'login_gagal',
            modul: 'auth',
            idReferensi: (string)$userId,
            keterangan: ($berhasil ? 'Login berhasil' : 'Login gagal') . ': ' . $username
        );
    }

    /**
     * Shortcut untuk mencatat aktivitas logout.
     */
    public static function logLogout(): void
    {
        self::log(
            aksi: 'logout',
            modul: 'auth',
            keterangan: 'Pengguna logout'
        );
    }
}
