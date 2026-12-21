<?php
/**
 * Model User
 * Mengelola operasi database untuk tabel users dan roles.
 */

class UserModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mencari pengguna berdasarkan username untuk proses login.
     * Menyertakan informasi role.
     *
     * @param string $username Username yang dicari
     * @return array|false     Data pengguna atau false jika tidak ditemukan
     */
    public function findByUsername(string $username): array|false
    {
        return $this->db->fetchOne(
            "SELECT u.*, r.nama_role, r.kode_role 
             FROM users u 
             JOIN roles r ON u.id_role = r.id 
             WHERE u.username = ? AND u.status = 1",
            [$username]
        );
    }

    /**
     * Mencari pengguna berdasarkan ID.
     *
     * @param int $id ID pengguna
     * @return array|false Data pengguna atau false
     */
    public function findById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT u.*, r.nama_role, r.kode_role 
             FROM users u 
             JOIN roles r ON u.id_role = r.id 
             WHERE u.id = ?",
            [$id]
        );
    }

    /**
     * Mendapatkan semua pengguna beserta role-nya.
     *
     * @return array Daftar pengguna
     */
    public function getAll(): array
    {
        return $this->db->fetchAll(
            "SELECT u.id, u.nama, u.username, u.email, u.foto, u.status, u.last_login,
                    r.nama_role, r.kode_role
             FROM users u 
             JOIN roles r ON u.id_role = r.id
             ORDER BY r.id, u.nama"
        );
    }

    /**
     * Menyimpan pengguna baru ke database.
     *
     * @param array $data Data pengguna (id_role, nama, username, email, password, no_identitas, telepon)
     * @return string     ID pengguna yang baru dibuat
     */
    public function create(array $data): string
    {
        return $this->db->insert(
            "INSERT INTO users (id_role, nama, username, email, password, no_identitas, telepon)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['id_role'],
                $data['nama'],
                $data['username'],
                $data['email'] ?: null,
                SecurityHelper::hashPassword($data['password']),
                $data['no_identitas'] ?? null,
                $data['telepon'] ?? null,
            ]
        );
    }

    /**
     * Memperbarui data pengguna.
     *
     * @param int   $id   ID pengguna
     * @param array $data Data yang akan diperbarui
     * @return int        Jumlah baris yang terpengaruh
     */
    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE users SET id_role=?, nama=?, username=?, email=?, no_identitas=?, telepon=?, status=?
             WHERE id=?",
            [
                $data['id_role'],
                $data['nama'],
                $data['username'],
                $data['email'] ?: null,
                $data['no_identitas'] ?? null,
                $data['telepon'] ?? null,
                $data['status'] ?? 1,
                $id,
            ]
        );
    }

    /**
     * Memperbarui foto profil pengguna.
     *
     * @param int    $id   ID pengguna
     * @param string $foto Path foto baru
     * @return int         Jumlah baris yang terpengaruh
     */
    public function updateFoto(int $id, string $foto): int
    {
        return $this->db->execute(
            "UPDATE users SET foto=? WHERE id=?",
            [$foto, $id]
        );
    }

    /**
     * Memperbarui tanda tangan digital pengguna.
     *
     * @param int    $id          ID pengguna
     * @param string $tandaTangan Path tanda tangan baru
     * @return int                Jumlah baris yang terpengaruh
     */
    public function updateTandaTangan(int $id, string $tandaTangan): int
    {
        return $this->db->execute(
            "UPDATE users SET tanda_tangan=? WHERE id=?",
            [$tandaTangan, $id]
        );
    }

    /**
     * Mereset password pengguna.
     *
     * @param int    $id          ID pengguna
     * @param string $newPassword Password baru (plaintext, akan di-hash)
     * @return int                Jumlah baris yang terpengaruh
     */
    public function resetPassword(int $id, string $newPassword): int
    {
        return $this->db->execute(
            "UPDATE users SET password=? WHERE id=?",
            [SecurityHelper::hashPassword($newPassword), $id]
        );
    }

    /**
     * Mengubah status aktif/nonaktif pengguna.
     *
     * @param int $id     ID pengguna
     * @param int $status Status baru (1=aktif, 0=nonaktif)
     * @return int        Jumlah baris yang terpengaruh
     */
    public function toggleStatus(int $id, int $status): int
    {
        return $this->db->execute(
            "UPDATE users SET status=? WHERE id=?",
            [$status, $id]
        );
    }

    /**
     * Menghapus pengguna (soft delete dengan menonaktifkan).
     * Pengguna dengan ID 1 (admin utama) tidak dapat dihapus.
     *
     * @param int $id ID pengguna
     * @return int    Jumlah baris yang terpengaruh
     */
    public function delete(int $id): int
    {
        if ($id === 1) return 0; // Lindungi admin utama
        return $this->db->execute("DELETE FROM users WHERE id=? AND id != 1", [$id]);
    }

    /**
     * Memperbarui data last login.
     *
     * @param int    $id    ID pengguna
     * @param string $ip    IP address login
     */
    public function updateLastLogin(int $id, string $ip): void
    {
        $this->db->execute(
            "UPDATE users SET last_login=NOW(), last_ip=? WHERE id=?",
            [$ip, $id]
        );
    }

    /**
     * Mengecek apakah username sudah digunakan (untuk validasi form).
     *
     * @param string   $username Username yang diperiksa
     * @param int|null $excludeId ID pengguna yang dikecualikan (saat edit)
     * @return bool               True jika username sudah digunakan
     */
    public function isUsernameExists(string $username, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $count = $this->db->count(
                "SELECT COUNT(*) FROM users WHERE username=? AND id != ?",
                [$username, $excludeId]
            );
        } else {
            $count = $this->db->count(
                "SELECT COUNT(*) FROM users WHERE username=?",
                [$username]
            );
        }
        return $count > 0;
    }

    /**
     * Mendapatkan semua role yang tersedia.
     *
     * @return array Daftar role
     */
    public function getAllRoles(): array
    {
        // Instalasi lama belum punya peran Anggota: tambahkan sekali
        $ada = $this->db->fetchOne("SELECT id FROM roles WHERE kode_role = 'anggota'");
        if (!$ada) {
            $this->db->execute(
                "INSERT INTO roles (nama_role, kode_role, deskripsi) VALUES (?, ?, ?)",
                ['Anggota', 'anggota', 'Anggota koperasi, hanya melihat rekap keuangan']
            );
        }
        return $this->db->fetchAll("SELECT * FROM roles ORDER BY id");
    }
}
