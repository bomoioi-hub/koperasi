<?php
/**
 * Model Transaksi
 * Mengelola operasi database untuk transaksi pemasukan, pengeluaran,
 * approval, dan kwitansi.
 */

class TransaksiModel
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ============================================================
    // PEMASUKAN
    // ============================================================

    /**
     * Menyimpan transaksi pemasukan baru.
     * Juga memperbarui saldo rekening secara atomik dalam satu transaksi DB.
     *
     * @param array $data Data transaksi pemasukan
     * @return string     ID transaksi yang baru dibuat
     */
    public function createPemasukan(array $data): string
    {
        $this->db->beginTransaction();
        try {
            $noTransaksi = NomorHelper::generate('pemasukan');

            $id = $this->db->insert(
                "INSERT INTO transaksi_pemasukan 
                    (no_transaksi, id_rekening, id_kategori, id_sumber_dana, id_anggota, 
                     id_unit_usaha, id_user, tanggal, nominal, keterangan, bukti, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $noTransaksi,
                    $data['id_rekening'],
                    $data['id_kategori'],
                    $data['id_sumber_dana'] ?: null,
                    $data['id_anggota'] ?: null,
                    $data['id_unit_usaha'] ?: null,
                    $_SESSION['user_id'],
                    $data['tanggal'],
                    $data['nominal'],
                    $data['keterangan'] ?? null,
                    $data['bukti'] ?? null,
                    'Dikonfirmasi',
                ]
            );

            // Tambah saldo rekening
            $this->db->execute(
                "UPDATE rekening_kas SET saldo_sekarang = saldo_sekarang + ? WHERE id = ?",
                [$data['nominal'], $data['id_rekening']]
            );

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Mendapatkan semua transaksi pemasukan dengan JOIN ke tabel terkait.
     * Mendukung filter berdasarkan tanggal, kategori, status, dan pencarian.
     *
     * @param array $filter Parameter filter opsional
     * @return array        Daftar transaksi pemasukan
     */
    public function getAllPemasukan(array $filter = []): array
    {
        $where  = ['tp.status != "Batal"'];
        $params = [];

        if (!empty($filter['tanggal_dari'])) {
            $where[]  = 'tp.tanggal >= ?';
            $params[] = $filter['tanggal_dari'];
        }
        if (!empty($filter['tanggal_sampai'])) {
            $where[]  = 'tp.tanggal <= ?';
            $params[] = $filter['tanggal_sampai'];
        }
        if (!empty($filter['id_kategori'])) {
            $where[]  = 'tp.id_kategori = ?';
            $params[] = $filter['id_kategori'];
        }
        if (!empty($filter['status'])) {
            $where[]  = 'tp.status = ?';
            $params[] = $filter['status'];
        }
        if (!empty($filter['search'])) {
            $where[]  = '(tp.no_transaksi LIKE ? OR tp.keterangan LIKE ? OR a.nama LIKE ?)';
            $term     = '%' . $filter['search'] . '%';
            $params   = array_merge($params, [$term, $term, $term]);
        }

        $whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        return $this->db->fetchAll(
            "SELECT tp.*, 
                    k.nama AS nama_kategori,
                    r.nama_rekening,
                    a.nama AS nama_anggota,
                    u.nama AS nama_user
             FROM transaksi_pemasukan tp
             LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
             LEFT JOIN rekening_kas r ON tp.id_rekening = r.id
             LEFT JOIN anggota a ON tp.id_anggota = a.id
             LEFT JOIN users u ON tp.id_user = u.id
             $whereStr
             ORDER BY tp.tanggal DESC, tp.id DESC",
            $params
        );
    }

    /**
     * Mendapatkan detail satu transaksi pemasukan berdasarkan ID.
     *
     * @param int $id ID transaksi
     * @return array|false Data transaksi atau false
     */
    public function getPemasukanById(int $id): array|false
    {
        return $this->db->fetchOne(
            "SELECT tp.*, 
                    k.nama AS nama_kategori, k.kode AS kode_kategori,
                    r.nama_rekening,
                    sd.nama AS nama_sumber_dana,
                    a.nama AS nama_anggota, a.no_anggota,
                    uu.nama AS nama_unit_usaha,
                    u.nama AS nama_user
             FROM transaksi_pemasukan tp
             LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
             LEFT JOIN rekening_kas r ON tp.id_rekening = r.id
             LEFT JOIN sumber_dana sd ON tp.id_sumber_dana = sd.id
             LEFT JOIN anggota a ON tp.id_anggota = a.id
             LEFT JOIN unit_usaha uu ON tp.id_unit_usaha = uu.id
             LEFT JOIN users u ON tp.id_user = u.id
             WHERE tp.id = ?",
            [$id]
        );
    }

    // ============================================================
    // PENGELUARAN
    // ============================================================

    /**
     * Menyimpan transaksi pengeluaran baru dalam status Draft.
     *
     * @param array $data Data pengeluaran
     * @return string     ID pengeluaran baru
     */
    public function createPengeluaran(array $data): string
    {
        $noPengeluaran = NomorHelper::generate('pengeluaran');

        return $this->db->insert(
            "INSERT INTO transaksi_pengeluaran 
                (no_pengeluaran, id_rekening, id_kategori, id_unit_usaha, id_user,
                 tanggal, tujuan, nominal, keterangan, bukti, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $noPengeluaran,
                $data['id_rekening'],
                $data['id_kategori'],
                $data['id_unit_usaha'] ?: null,
                $_SESSION['user_id'],
                $data['tanggal'],
                $data['tujuan'],
                $data['nominal'],
                $data['keterangan'] ?? null,
                $data['bukti'] ?? null,
                'Draft',
            ]
        );
    }

    /**
     * Mendapatkan semua transaksi pengeluaran dengan filter.
     *
     * @param array $filter Parameter filter opsional
     * @return array        Daftar transaksi pengeluaran
     */
    public function getAllPengeluaran(array $filter = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filter['tanggal_dari'])) {
            $where[]  = 'tp.tanggal >= ?';
            $params[] = $filter['tanggal_dari'];
        }
        if (!empty($filter['tanggal_sampai'])) {
            $where[]  = 'tp.tanggal <= ?';
            $params[] = $filter['tanggal_sampai'];
        }
        if (!empty($filter['id_kategori'])) {
            $where[]  = 'tp.id_kategori = ?';
            $params[] = $filter['id_kategori'];
        }
        if (!empty($filter['status'])) {
            $where[]  = 'tp.status = ?';
            $params[] = $filter['status'];
        }
        if (!empty($filter['search'])) {
            $where[]  = '(tp.no_pengeluaran LIKE ? OR tp.tujuan LIKE ? OR tp.keterangan LIKE ?)';
            $term     = '%' . $filter['search'] . '%';
            $params   = array_merge($params, [$term, $term, $term]);
        }

        $whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        return $this->db->fetchAll(
            "SELECT tp.*,
                    k.nama AS nama_kategori,
                    r.nama_rekening,
                    uu.nama AS nama_unit_usaha,
                    u.nama AS nama_user
             FROM transaksi_pengeluaran tp
             LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
             LEFT JOIN rekening_kas r ON tp.id_rekening = r.id
             LEFT JOIN unit_usaha uu ON tp.id_unit_usaha = uu.id
             LEFT JOIN users u ON tp.id_user = u.id
             $whereStr
             ORDER BY tp.tanggal DESC, tp.id DESC",
            $params
        );
    }

    /**
     * Mendapatkan detail satu transaksi pengeluaran beserta riwayat approval-nya.
     *
     * @param int $id ID pengeluaran
     * @return array|false Data pengeluaran atau false
     */
    public function getPengeluaranById(int $id): array|false
    {
        $data = $this->db->fetchOne(
            "SELECT tp.*,
                    k.nama AS nama_kategori,
                    r.nama_rekening,
                    uu.nama AS nama_unit_usaha,
                    u.nama AS nama_user
             FROM transaksi_pengeluaran tp
             LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
             LEFT JOIN rekening_kas r ON tp.id_rekening = r.id
             LEFT JOIN unit_usaha uu ON tp.id_unit_usaha = uu.id
             LEFT JOIN users u ON tp.id_user = u.id
             WHERE tp.id = ?",
            [$id]
        );

        if ($data) {
            $data['riwayat_approval'] = $this->getRiwayatApproval($id);
        }

        return $data;
    }

    // ============================================================
    // APPROVAL
    // ============================================================

    /**
     * Menyimpan satu langkah approval pengeluaran dan memperbarui status.
     * Jika disetujui hingga level Ketua, status berubah menjadi Disetujui
     * dan saldo rekening dikurangi secara atomik.
     *
     * @param int    $idPengeluaran ID transaksi pengeluaran
     * @param int    $levelApproval Level (1=Bendahara, 2=Sekretaris, 3=Ketua)
     * @param string $status        Status approval (Disetujui/Ditolak)
     * @param string $catatan       Catatan approval
     * @return bool                 True jika berhasil
     */
    public function prosesApproval(int $idPengeluaran, int $levelApproval, string $status, string $catatan = ''): bool
    {
        $this->db->beginTransaction();
        try {
            // Simpan riwayat approval
            $this->db->execute(
                "INSERT INTO approval_pengeluaran (id_pengeluaran, id_approver, level_approval, status, catatan)
                 VALUES (?, ?, ?, ?, ?)",
                [$idPengeluaran, $_SESSION['user_id'], $levelApproval, $status, $catatan]
            );

            if ($status === 'Ditolak') {
                // Tolak → kembalikan ke Draft
                $this->db->execute(
                    "UPDATE transaksi_pengeluaran SET status='Draft' WHERE id=?",
                    [$idPengeluaran]
                );
            } else {
                // Tentukan status berikutnya berdasarkan level
                $statusBaru = match ($levelApproval) {
                    1 => 'Menunggu Sekretaris',
                    2 => 'Menunggu Ketua',
                    3 => 'Disetujui',
                    default => throw new InvalidArgumentException('Level approval tidak valid.')
                };

                $this->db->execute(
                    "UPDATE transaksi_pengeluaran SET status=? WHERE id=?",
                    [$statusBaru, $idPengeluaran]
                );

                // Jika disetujui oleh Ketua, kurangi saldo rekening
                if ($levelApproval === 3) {
                    $pengeluaran = $this->db->fetchOne(
                        "SELECT id_rekening, nominal FROM transaksi_pengeluaran WHERE id=?",
                        [$idPengeluaran]
                    );
                    $this->db->execute(
                        "UPDATE rekening_kas SET saldo_sekarang = saldo_sekarang - ? WHERE id=?",
                        [$pengeluaran['nominal'], $pengeluaran['id_rekening']]
                    );

                    // Buat kwitansi otomatis
                    $this->buatKwitansi($idPengeluaran);
                }
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    /**
     * Mendapatkan riwayat approval untuk satu pengeluaran.
     *
     * @param int $idPengeluaran ID pengeluaran
     * @return array             Daftar riwayat approval
     */
    public function getRiwayatApproval(int $idPengeluaran): array
    {
        return $this->db->fetchAll(
            "SELECT ap.*, u.nama AS nama_approver, r.nama_role AS jabatan_approver
             FROM approval_pengeluaran ap
             JOIN users u ON ap.id_approver = u.id
             JOIN roles r ON u.id_role = r.id
             WHERE ap.id_pengeluaran = ?
             ORDER BY ap.tanggal_approval ASC",
            [$idPengeluaran]
        );
    }

    // ============================================================
    // KWITANSI
    // ============================================================

    /**
     * Membuat kwitansi otomatis setelah pengeluaran disetujui Ketua.
     *
     * @param int $idPengeluaran ID pengeluaran yang sudah disetujui
     * @return string            ID kwitansi yang dibuat
     */
    private function buatKwitansi(int $idPengeluaran): string
    {
        self::pastikanKolomKodeVerifikasi($this->db);

        $noKwitansi = NomorHelper::generate('kwitansi');
        // Token acak 20 karakter: QR tidak bisa ditebak dari nomor urut kwitansi
        $kode       = bin2hex(random_bytes(10));
        $qrData     = json_encode([
            'no_kwitansi' => $noKwitansi,
            'id'          => $idPengeluaran,
            'url'         => self::urlVerifikasi($noKwitansi, $kode),
        ]);

        return $this->db->insert(
            "INSERT INTO kwitansi (no_kwitansi, id_pengeluaran, id_user, qr_data, kode_verifikasi)
             VALUES (?, ?, ?, ?, ?)",
            [$noKwitansi, $idPengeluaran, $_SESSION['user_id'], $qrData, $kode]
        );
    }

    /** URL verifikasi publik yang dicetak sebagai QR di kwitansi */
    public static function urlVerifikasi(string $noKwitansi, ?string $kode): string
    {
        return $kode
            ? url('verifikasi?no=' . urlencode($noKwitansi) . '&kode=' . urlencode($kode))
            : url('verifikasi?kode=' . urlencode($noKwitansi)); // format lama
    }

    /**
     * Menambahkan kolom kode_verifikasi pada instalasi lama (sekali saja).
     * Memakai information_schema agar jalan di MySQL maupun MariaDB.
     */
    public static function pastikanKolomKodeVerifikasi(Database $db): void
    {
        static $sudah = false;
        if ($sudah) return;
        $ada = $db->fetchOne(
            "SELECT COUNT(*) AS n FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'kwitansi' AND COLUMN_NAME = 'kode_verifikasi'"
        );
        if (empty($ada['n'])) {
            $db->execute("ALTER TABLE kwitansi ADD COLUMN kode_verifikasi CHAR(20) DEFAULT NULL AFTER barcode");
        }
        $sudah = true;
    }

    /**
     * Mencari kwitansi untuk halaman verifikasi publik.
     * - Kwitansi baru: wajib nomor + token yang cocok; data lengkap ditampilkan.
     * - Kwitansi lama (token NULL, QR hanya berisi nomor): tetap diakui,
     *   tetapi hanya data dasar yang ditampilkan.
     *
     * @return array|false Data kwitansi dengan kunci 'terbatas' (bool), atau false
     */
    public function cariUntukVerifikasi(?string $no, string $kode): array|false
    {
        self::pastikanKolomKodeVerifikasi($this->db);
        $nomor = $no ?: $kode; // format lama: ?kode=KWT-...
        $k = $this->db->fetchOne(
            "SELECT k.no_kwitansi, k.kode_verifikasi, k.created_at, k.jumlah_cetak,
                    tp.tanggal, tp.tujuan, tp.nominal, tp.status,
                    u.nama AS nama_kasir
             FROM kwitansi k
             JOIN transaksi_pengeluaran tp ON k.id_pengeluaran = tp.id
             JOIN users u ON k.id_user = u.id
             WHERE k.no_kwitansi = ?",
            [$nomor]
        );
        if (!$k) return false;

        if ($k['kode_verifikasi'] !== null) {
            // Kwitansi bertoken: tolak bila token tidak ada atau tidak cocok
            if (!$no || !hash_equals($k['kode_verifikasi'], $kode)) return false;
            $k['terbatas'] = false;
        } else {
            $k['terbatas'] = true;
        }
        unset($k['kode_verifikasi']);
        return $k;
    }

    /**
     * Mendapatkan detail kwitansi untuk ditampilkan atau dicetak.
     * Menyertakan data pengeluaran, pengurus, dan profil koperasi.
     *
     * @param string $noKwitansi Nomor kwitansi
     * @return array|false       Data lengkap kwitansi atau false
     */
    public function getKwitansiByNomor(string $noKwitansi): array|false
    {
        $kwitansi = $this->db->fetchOne(
            "SELECT k.*, tp.no_pengeluaran, tp.tanggal, tp.tujuan, tp.nominal, tp.keterangan,
                    tp.id_rekening,
                    r.nama_rekening,
                    u.nama AS nama_kasir
             FROM kwitansi k
             JOIN transaksi_pengeluaran tp ON k.id_pengeluaran = tp.id
             JOIN rekening_kas r ON tp.id_rekening = r.id
             JOIN users u ON k.id_user = u.id
             WHERE k.no_kwitansi = ?",
            [$noKwitansi]
        );

        if ($kwitansi) {
            // Tambah terbilang
            $kwitansi['terbilang'] = TerbilangHelper::convert($kwitansi['nominal']);

            // Data profil koperasi
            $kwitansi['profil'] = $this->db->fetchOne(
                "SELECT * FROM profil_koperasi LIMIT 1"
            );

            // Data pengurus aktif untuk tanda tangan
            $kwitansi['pengurus'] = $this->db->fetchAll(
                "SELECT * FROM pengurus WHERE status = 1 ORDER BY FIELD(jabatan,'Ketua','Sekretaris','Bendahara','Kasir')"
            );
        }

        return $kwitansi;
    }

    /**
     * Mendapatkan kwitansi berdasarkan ID pengeluaran.
     *
     * @param int $idPengeluaran ID pengeluaran
     * @return array|false       Data kwitansi atau false
     */
    public function getKwitansiByPengeluaran(int $idPengeluaran): array|false
    {
        $row = $this->db->fetchOne(
            "SELECT no_kwitansi FROM kwitansi WHERE id_pengeluaran=?",
            [$idPengeluaran]
        );
        return $row ? $this->getKwitansiByNomor($row['no_kwitansi']) : false;
    }

    /**
     * Mencatat aktivitas cetak kwitansi.
     *
     * @param string $noKwitansi Nomor kwitansi yang dicetak
     */
    public function recordCetak(string $noKwitansi): void
    {
        $this->db->execute(
            "UPDATE kwitansi SET tanggal_cetak=NOW(), jumlah_cetak=jumlah_cetak+1 WHERE no_kwitansi=?",
            [$noKwitansi]
        );
    }

    // ============================================================
    // STATISTIK UNTUK DASHBOARD
    // ============================================================

    /**
     * Mengambil ringkasan statistik keuangan untuk tampilan dashboard.
     *
     * @return array Data statistik keuangan
     */
    public function getSummary(): array
    {
        $bulanIni  = date('Y-m');
        $tahunIni  = date('Y');
        $hariIni   = date('Y-m-d');

        return [
            'total_pemasukan_bulan' => $this->db->fetchOne(
                "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pemasukan 
                 WHERE DATE_FORMAT(tanggal,'%Y-%m')=? AND status='Dikonfirmasi'",
                [$bulanIni]
            )['total'],

            'total_pengeluaran_bulan' => $this->db->fetchOne(
                "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pengeluaran 
                 WHERE DATE_FORMAT(tanggal,'%Y-%m')=? AND status IN ('Disetujui','Selesai')",
                [$bulanIni]
            )['total'],

            'transaksi_hari_ini' => $this->db->count(
                "SELECT COUNT(*) FROM transaksi_pemasukan WHERE tanggal=? AND status='Dikonfirmasi'
                 UNION ALL 
                 SELECT COUNT(*) FROM transaksi_pengeluaran WHERE tanggal=? AND status NOT IN ('Draft','Batal')",
                [$hariIni, $hariIni]
            ),

            'menunggu_approval' => $this->db->count(
                "SELECT COUNT(*) FROM transaksi_pengeluaran 
                 WHERE status IN ('Menunggu Bendahara','Menunggu Sekretaris','Menunggu Ketua')"
            ),

            'total_saldo' => $this->db->fetchOne(
                "SELECT COALESCE(SUM(saldo_sekarang),0) AS total FROM rekening_kas WHERE status=1"
            )['total'],

            'total_anggota' => $this->db->count(
                "SELECT COUNT(*) FROM anggota WHERE status='Aktif'"
            ),

            // Data grafik bulanan untuk Chart.js (12 bulan terakhir)
            'grafik_bulanan' => $this->db->fetchAll(
                "SELECT 
                    DATE_FORMAT(tanggal,'%Y-%m') AS bulan,
                    COALESCE(SUM(nominal),0) AS total_pemasukan
                 FROM transaksi_pemasukan
                 WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 12 MONTH) AND status='Dikonfirmasi'
                 GROUP BY DATE_FORMAT(tanggal,'%Y-%m')
                 ORDER BY bulan"
            ),
        ];
    }
}
