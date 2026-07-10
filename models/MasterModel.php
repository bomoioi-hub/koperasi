<?php
/**
 * Model Master Data
 * Mengelola semua tabel referensi: kategori transaksi, rekening kas,
 * sumber dana, unit usaha, dan pengaturan sistem.
 * Digunakan oleh MasterController dan berbagai controller lain yang
 * membutuhkan data master untuk dropdown form.
 */

class MasterModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ============================================================
    // KATEGORI TRANSAKSI
    // ============================================================

    /**
     * Mendapatkan semua kategori transaksi, opsional filter berdasarkan jenis.
     * Menyertakan jumlah transaksi terkait sebagai informasi tambahan.
     *
     * @param  string|null $jenis 'Pemasukan', 'Pengeluaran', atau null untuk semua
     * @param  bool        $aktif true = hanya yang aktif, false = semua
     * @return array              Daftar kategori
     */
    public function getAllKategori(?string $jenis = null, bool $aktif = false): array
    {
        $where  = [];
        $params = [];

        if ($jenis !== null) {
            $where[]  = 'k.jenis = ?';
            $params[] = $jenis;
        }
        if ($aktif) {
            $where[] = 'k.status = 1';
        }

        $whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        return $this->db->fetchAll(
            "SELECT k.*,
                (SELECT COUNT(*) FROM transaksi_pemasukan   WHERE id_kategori = k.id) +
                (SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_kategori = k.id) AS jml_transaksi
             FROM kategori_transaksi k
             $whereStr
             ORDER BY k.jenis, k.nama",
            $params
        );
    }

    /**
     * Mendapatkan satu kategori berdasarkan ID.
     *
     * @param  int         $id ID kategori
     * @return array|false
     */
    public function getKategoriById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT * FROM kategori_transaksi WHERE id = ?",
            [$id]
        );
    }

    /**
     * Menyimpan kategori baru.
     *
     * @param  array  $data ['nama', 'jenis', 'kode', 'deskripsi']
     * @return string       ID kategori baru
     */
    public function createKategori(array $data): string
    {
        return $this->db->insert(
            "INSERT INTO kategori_transaksi (nama, jenis, kode, deskripsi) VALUES (?, ?, ?, ?)",
            [$data['nama'], $data['jenis'], $data['kode'] ?? null, $data['deskripsi'] ?? null]
        );
    }

    /**
     * Memperbarui kategori.
     *
     * @param  int   $id   ID kategori
     * @param  array $data Data baru
     * @return int         Baris terpengaruh
     */
    public function updateKategori(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE kategori_transaksi SET nama=?, jenis=?, kode=?, deskripsi=? WHERE id=?",
            [$data['nama'], $data['jenis'], $data['kode'] ?? null, $data['deskripsi'] ?? null, $id]
        );
    }

    /**
     * Mengubah status aktif/nonaktif kategori.
     *
     * @param  int $id     ID kategori
     * @param  int $status 1 = aktif, 0 = nonaktif
     * @return int
     */
    public function toggleKategori(int $id, int $status): int
    {
        return $this->db->execute(
            "UPDATE kategori_transaksi SET status = ? WHERE id = ?",
            [$status, $id]
        );
    }

    /**
     * Menghapus kategori. Hanya berhasil jika tidak ada transaksi yang menggunakannya.
     *
     * @param  int $id ID kategori
     * @return int     Baris yang dihapus (0 jika masih dipakai)
     */
    public function deleteKategori(int $id): int
    {
        $jml = $this->db->count(
            "SELECT (SELECT COUNT(*) FROM transaksi_pemasukan   WHERE id_kategori = ?) +
                    (SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_kategori = ?) AS total",
            [$id, $id]
        );

        if ($jml > 0) return 0;

        return $this->db->execute("DELETE FROM kategori_transaksi WHERE id = ?", [$id]);
    }

    // ============================================================
    // REKENING KAS
    // ============================================================

    /**
     * Mendapatkan semua rekening kas.
     *
     * @param  bool $aktifOnly Hanya rekening aktif
     * @return array
     */
    public function getAllRekening(bool $aktifOnly = false): array
    {
        $where = $aktifOnly ? 'WHERE status = 1' : '';
        return $this->db->fetchAll(
            "SELECT * FROM rekening_kas $where ORDER BY jenis, nama_rekening"
        );
    }

    /**
     * Mendapatkan satu rekening berdasarkan ID.
     *
     * @param  int         $id
     * @return array|false
     */
    public function getRekeningById(int $id): array|false
    {
        return $this->db->fetchOne("SELECT * FROM rekening_kas WHERE id = ?", [$id]);
    }

    /**
     * Membuat rekening baru.
     *
     * @param  array  $data Data rekening
     * @return string       ID rekening baru
     */
    public function createRekening(array $data): string
    {
        $saldo = (float)($data['saldo_awal'] ?? 0);
        return $this->db->insert(
            "INSERT INTO rekening_kas
                (nama_rekening, jenis, nama_bank, no_rekening, atas_nama, saldo_awal, saldo_sekarang)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $data['nama_rekening'],
                $data['jenis']        ?? 'Kas',
                $data['nama_bank']    ?? null,
                $data['no_rekening']  ?? null,
                $data['atas_nama']    ?? null,
                $saldo,
                $saldo,
            ]
        );
    }

    /**
     * Memperbarui data rekening (tidak termasuk saldo — saldo diatur otomatis oleh transaksi).
     *
     * @param  int   $id
     * @param  array $data
     * @return int
     */
    public function updateRekening(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE rekening_kas SET nama_rekening=?, jenis=?, nama_bank=?, no_rekening=?, atas_nama=? WHERE id=?",
            [
                $data['nama_rekening'],
                $data['jenis']       ?? 'Kas',
                $data['nama_bank']   ?? null,
                $data['no_rekening'] ?? null,
                $data['atas_nama']   ?? null,
                $id,
            ]
        );
    }

    /**
     * Menghapus rekening. Gagal jika rekening sudah dipakai dalam transaksi.
     *
     * @param  int $id
     * @return int     0 jika tidak bisa dihapus
     */
    public function deleteRekening(int $id): int
    {
        $jml = $this->db->count(
            "SELECT (SELECT COUNT(*) FROM transaksi_pemasukan   WHERE id_rekening = ?) +
                    (SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_rekening = ?) AS total",
            [$id, $id]
        );

        if ($jml > 0) return 0;

        return $this->db->execute("DELETE FROM rekening_kas WHERE id = ?", [$id]);
    }

    // ============================================================
    // SUMBER DANA
    // ============================================================

    /**
     * Mendapatkan semua sumber dana.
     *
     * @return array
     */
    public function getAllSumberDana(): array
    {
        return $this->db->fetchAll("SELECT * FROM sumber_dana WHERE status = 1 ORDER BY nama");
    }

    /**
     * Mendapatkan satu sumber dana berdasarkan ID.
     *
     * @param  int         $id
     * @return array|false
     */
    public function getSumberDanaById(int $id): array|false
    {
        return $this->db->fetchOne("SELECT * FROM sumber_dana WHERE id = ?", [$id]);
    }

    /**
     * Membuat sumber dana baru.
     *
     * @param  array  $data ['nama', 'deskripsi']
     * @return string       ID baru
     */
    public function createSumberDana(array $data): string
    {
        return $this->db->insert(
            "INSERT INTO sumber_dana (nama, deskripsi) VALUES (?, ?)",
            [$data['nama'], $data['deskripsi'] ?? null]
        );
    }

    /**
     * Memperbarui sumber dana.
     *
     * @param  int   $id
     * @param  array $data
     * @return int
     */
    public function updateSumberDana(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE sumber_dana SET nama=?, deskripsi=? WHERE id=?",
            [$data['nama'], $data['deskripsi'] ?? null, $id]
        );
    }

    /**
     * Menghapus sumber dana berdasarkan ID.
     *
     * @param  int $id
     * @return int
     */
    public function deleteSumberDana(int $id): int
    {
        return $this->db->execute("DELETE FROM sumber_dana WHERE id = ?", [$id]);
    }

    // ============================================================
    // UNIT USAHA
    // ============================================================

    /**
     * Mendapatkan semua unit usaha aktif.
     *
     * @param  bool $aktifOnly
     * @return array
     */
    public function getAllUnitUsaha(bool $aktifOnly = false): array
    {
        $where = $aktifOnly ? 'WHERE status = 1' : '';
        return $this->db->fetchAll("SELECT * FROM unit_usaha $where ORDER BY nama");
    }

    /**
     * Mendapatkan satu unit usaha berdasarkan ID.
     *
     * @param  int         $id
     * @return array|false
     */
    public function getUnitUsahaById(int $id): array|false
    {
        return $this->db->fetchOne("SELECT * FROM unit_usaha WHERE id = ?", [$id]);
    }

    /**
     * Membuat unit usaha baru.
     *
     * @param  array  $data
     * @return string
     */
    public function createUnitUsaha(array $data): string
    {
        return $this->db->insert(
            "INSERT INTO unit_usaha (nama, kode, deskripsi, penanggung) VALUES (?, ?, ?, ?)",
            [$data['nama'], $data['kode'] ?? null, $data['deskripsi'] ?? null, $data['penanggung'] ?? null]
        );
    }

    /**
     * Memperbarui unit usaha.
     *
     * @param  int   $id
     * @param  array $data
     * @return int
     */
    public function updateUnitUsaha(int $id, array $data): int
    {
        return $this->db->execute(
            "UPDATE unit_usaha SET nama=?, kode=?, deskripsi=?, penanggung=? WHERE id=?",
            [$data['nama'], $data['kode'] ?? null, $data['deskripsi'] ?? null, $data['penanggung'] ?? null, $id]
        );
    }

    /**
     * Menghapus unit usaha.
     *
     * @param  int $id
     * @return int
     */
    public function deleteUnitUsaha(int $id): int
    {
        return $this->db->execute("DELETE FROM unit_usaha WHERE id = ?", [$id]);
    }

    // ============================================================
    // PENGATURAN SISTEM
    // ============================================================

    /**
     * Mendapatkan satu nilai pengaturan berdasarkan kunci.
     *
     * @param  string      $kunci   Kunci pengaturan
     * @param  mixed       $default Nilai default jika kunci tidak ditemukan
     * @return mixed                Nilai pengaturan
     */
    public function getSetting(string $kunci, mixed $default = null): mixed
    {
        $row = $this->db->fetchOne(
            "SELECT nilai FROM pengaturan WHERE kunci = ?",
            [$kunci]
        );
        return $row ? $row['nilai'] : $default;
    }

    /**
     * Mendapatkan semua pengaturan sebagai array asosiatif kunci => nilai.
     *
     * @return array
     */
    public function getAllSettings(): array
    {
        $rows = $this->db->fetchAll("SELECT kunci, nilai FROM pengaturan ORDER BY kunci");
        return array_column($rows, 'nilai', 'kunci');
    }

    /**
     * Menyimpan atau memperbarui satu nilai pengaturan (upsert).
     *
     * @param  string $kunci  Kunci pengaturan
     * @param  mixed  $nilai  Nilai yang disimpan
     * @return int            Baris terpengaruh
     */
    public function setSetting(string $kunci, mixed $nilai): int
    {
        return $this->db->execute(
            "INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE nilai = ?",
            [$kunci, $nilai, $nilai]
        );
    }

    /**
     * Menyimpan banyak pengaturan sekaligus (batch upsert).
     * Efisien untuk form pengaturan yang menyimpan banyak kunci sekaligus.
     *
     * @param  array $settings Array asosiatif kunci => nilai
     * @return void
     */
    public function setManySettings(array $settings): void
    {
        foreach ($settings as $kunci => $nilai) {
            $this->setSetting($kunci, $nilai);
        }
    }
}
