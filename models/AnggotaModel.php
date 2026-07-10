<?php
/**
 * Model Anggota
 * Mengelola seluruh operasi database untuk tabel anggota koperasi.
 * Digunakan oleh AnggotaController dan modul laporan.
 */

class AnggotaModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Mendapatkan semua anggota dengan filter opsional.
     * Filter yang didukung: pencarian nama/nik/no_hp, dan status.
     *
     * @param  array  $filter Array dengan kunci 'search' dan/atau 'status'
     * @return array  Daftar anggota
     */
    public function getAll(array $filter = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filter['search'])) {
            $term     = '%' . $filter['search'] . '%';
            $where[]  = '(a.nama LIKE ? OR a.no_anggota LIKE ? OR a.nik LIKE ? OR a.no_hp LIKE ?)';
            $params   = array_merge($params, [$term, $term, $term, $term]);
        }

        if (!empty($filter['status'])) {
            $where[]  = 'a.status = ?';
            $params[] = $filter['status'];
        }

        $whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        return $this->db->fetchAll(
            "SELECT a.* FROM anggota a $whereStr ORDER BY a.nama ASC",
            $params
        );
    }

    /**
     * Mendapatkan satu anggota berdasarkan ID.
     *
     * @param  int         $id ID anggota
     * @return array|false Data anggota atau false jika tidak ditemukan
     */
    public function findById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM anggota WHERE id = ?",
            [$id]
        );
    }

    /**
     * Mendapatkan satu anggota berdasarkan nomor anggota.
     *
     * @param  string      $noAnggota Nomor anggota (format AGT-YYYY-XXXXXX)
     * @return array|false Data anggota atau false
     */
    public function findByNomor(string $noAnggota): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM anggota WHERE no_anggota = ?",
            [$noAnggota]
        );
    }

    /**
     * Mendapatkan statistik ringkasan anggota.
     * Menghitung total, aktif, tidak aktif, dan keluar.
     *
     * @return array Statistik anggota
     */
    public function getStatistik(): array
    {
        return $this->db->fetchOne(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'Aktif'       THEN 1 ELSE 0 END) AS aktif,
                SUM(CASE WHEN status = 'Tidak Aktif' THEN 1 ELSE 0 END) AS tidak_aktif,
                SUM(CASE WHEN status = 'Keluar'      THEN 1 ELSE 0 END) AS keluar
             FROM anggota"
        );
    }

    /**
     * Menyimpan anggota baru ke database.
     * Nomor anggota dihasilkan otomatis oleh NomorHelper.
     *
     * @param  array  $data Data anggota
     * @return string ID anggota yang baru dibuat
     */
    public function create(array $data): string
    {
        $noAnggota = NomorHelper::generate('anggota');

        return $this->db->insert(
            "INSERT INTO anggota
                (no_anggota, nama, nik, alamat, no_hp, email,
                 tanggal_masuk, tanggal_keluar, status, keterangan, foto)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $noAnggota,
                $data['nama'],
                $data['nik']            ?? null,
                $data['alamat']         ?? null,
                $data['no_hp']          ?? null,
                $data['email']          ?? null,
                $data['tanggal_masuk'],
                $data['tanggal_keluar'] ?? null,
                $data['status']         ?? 'Aktif',
                $data['keterangan']     ?? null,
                $data['foto']           ?? null,
            ]
        );
    }

    /**
     * Memperbarui data anggota yang sudah ada.
     *
     * @param  int   $id   ID anggota
     * @param  array $data Data yang diperbarui
     * @return int         Jumlah baris yang terpengaruh
     */
    public function update(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE anggota SET
                nama=?, nik=?, alamat=?, no_hp=?, email=?,
                tanggal_masuk=?, tanggal_keluar=?, status=?, keterangan=?, foto=?
             WHERE id = ?",
            [
                $data['nama'],
                $data['nik']            ?? null,
                $data['alamat']         ?? null,
                $data['no_hp']          ?? null,
                $data['email']          ?? null,
                $data['tanggal_masuk'],
                $data['tanggal_keluar'] ?? null,
                $data['status']         ?? 'Aktif',
                $data['keterangan']     ?? null,
                $data['foto']           ?? null,
                $id,
            ]
        );
    }

    /**
     * Menghapus anggota berdasarkan ID.
     * Sebaiknya periksa dulu apakah anggota punya transaksi sebelum memanggil ini.
     *
     * @param  int $id ID anggota
     * @return int     Jumlah baris yang dihapus
     */
    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM anggota WHERE id = ?", [$id]);
    }

    /**
     * Mengubah status anggota menjadi Keluar dan mencatat tanggal keluarnya.
     *
     * @param  int    $id            ID anggota
     * @param  string $tanggalKeluar Tanggal keluar (format Y-m-d)
     * @return int                   Jumlah baris yang terpengaruh
     */
    public function setKeluar(int $id, string $tanggalKeluar): int
    {
        return $this->db->execute(
            "UPDATE anggota SET status = 'Keluar', tanggal_keluar = ? WHERE id = ?",
            [$tanggalKeluar, $id]
        );
    }

    /**
     * Mengecek apakah NIK sudah terdaftar untuk anggota lain.
     * Berguna untuk validasi form agar tidak ada duplikat NIK.
     *
     * @param  string   $nik       NIK yang diperiksa
     * @param  int|null $excludeId ID anggota yang dikecualikan (saat edit)
     * @return bool                True jika NIK sudah dipakai
     */
    public function isNikExists(string $nik, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $count = $this->db->count(
                "SELECT COUNT(*) FROM anggota WHERE nik = ? AND id != ?",
                [$nik, $excludeId]
            );
        } else {
            $count = $this->db->count(
                "SELECT COUNT(*) FROM anggota WHERE nik = ?",
                [$nik]
            );
        }
        return $count > 0;
    }

    /**
     * Mengambil riwayat transaksi pemasukan untuk satu anggota.
     *
     * @param  int $idAnggota ID anggota
     * @param  int $limit     Maksimal jumlah transaksi yang diambil
     * @return array          Daftar transaksi
     */
    public function getRiwayatTransaksi(int $idAnggota, int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT tp.no_transaksi, tp.tanggal, tp.nominal, tp.status,
                    k.nama AS nama_kategori
             FROM transaksi_pemasukan tp
             LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
             WHERE tp.id_anggota = ?
             ORDER BY tp.tanggal DESC, tp.id DESC
             LIMIT ?",
            [$idAnggota, $limit]
        );
    }

    /**
     * Menghitung total nominal setoran seorang anggota.
     *
     * @param  int   $idAnggota ID anggota
     * @return float            Total setoran dalam rupiah
     */
    public function getTotalSetoran(int $idAnggota): float
    {
        $result = $this->db->fetchOne(
            "SELECT COALESCE(SUM(nominal), 0) AS total
             FROM transaksi_pemasukan
             WHERE id_anggota = ? AND status = 'Dikonfirmasi'",
            [$idAnggota]
        );
        return (float)($result['total'] ?? 0);
    }

    /**
     * Mendapatkan daftar anggota aktif untuk dropdown form transaksi.
     * Hanya mengembalikan kolom yang dibutuhkan untuk efisiensi.
     *
     * @return array Daftar anggota aktif
     */
    public function getForDropdown(): array
    {
        return $this->db->fetchAll(
            "SELECT id, no_anggota, nama FROM anggota
             WHERE status = 'Aktif'
             ORDER BY nama ASC"
        );
    }
}
