<?php
/**
 * Controller Kwitansi
 * Mengelola tampilan, cetak PDF, dan verifikasi kwitansi melalui QR code.
 */

require_once BASE_PATH . '/bootstrap.php';

$action = $_GET['action'] ?? 'list';

// ============================================================
// LIST KWITANSI
// ============================================================
if ($action === 'list') {
    requireLogin();

    $db       = Database::getInstance();
    $search   = SecurityHelper::sanitizeString($_GET['search'] ?? '');
    $dari     = $_GET['dari']   ?? '';
    $sampai   = $_GET['sampai'] ?? '';

    $where  = [];
    $params = [];

    if ($search) {
        $where[]  = '(k.no_kwitansi LIKE ? OR tp.tujuan LIKE ? OR tp.no_pengeluaran LIKE ?)';
        $term     = '%' . $search . '%';
        $params   = array_merge($params, [$term, $term, $term]);
    }
    if ($dari) {
        $where[]  = 'tp.tanggal >= ?';
        $params[] = $dari;
    }
    if ($sampai) {
        $where[]  = 'tp.tanggal <= ?';
        $params[] = $sampai;
    }

    $whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $daftarKwitansi = $db->fetchAll(
        "SELECT k.*, tp.no_pengeluaran, tp.tanggal, tp.tujuan, tp.nominal,
                u.nama AS nama_kasir
         FROM kwitansi k
         JOIN transaksi_pengeluaran tp ON k.id_pengeluaran = tp.id
         JOIN users u ON k.id_user = u.id
         $whereStr
         ORDER BY k.created_at DESC",
        $params
    );

    $pageTitle   = 'Daftar Kwitansi';
    $activePage  = 'kwitansi';
    $breadcrumbs = [['label' => 'Kwitansi', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/kwitansi/list.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// CETAK KWITANSI (HTML + Print CSS)
// ============================================================
} elseif ($action === 'cetak') {
    requireLogin();

    $no = SecurityHelper::sanitizeString($_GET['no'] ?? '');
    if (empty($no)) {
        setFlash('danger', 'Nomor kwitansi tidak valid.');
        redirect('kwitansi');
    }

    $transaksiModel = new TransaksiModel();
    $kwitansi       = $transaksiModel->getKwitansiByNomor($no);

    // Tombol cetak di daftar pengeluaran mengirim nomor pengeluaran (KLR-...)
    if (!$kwitansi) {
        $row = Database::getInstance()->fetchOne(
            "SELECT k.no_kwitansi FROM kwitansi k
             JOIN transaksi_pengeluaran tp ON k.id_pengeluaran = tp.id
             WHERE tp.no_pengeluaran = ?",
            [$no]
        );
        if ($row) {
            $no       = $row['no_kwitansi'];
            $kwitansi = $transaksiModel->getKwitansiByNomor($no);
        }
    }

    if (!$kwitansi) {
        setFlash('danger', 'Kwitansi tidak ditemukan.');
        redirect('kwitansi');
    }

    // Catat aktivitas cetak
    $transaksiModel->recordCetak($no);
    AuditHelper::log('cetak', 'kwitansi', $no, null, null, 'Cetak kwitansi ' . $no);

    // Tampilkan halaman cetak kwitansi
    require_once BASE_PATH . '/views/kwitansi/cetak.php';

// ============================================================
// VERIFIKASI QR CODE (akses publik tanpa login)
// ============================================================
} elseif ($action === 'verifikasi') {
    $kode = trim((string)($_GET['kode'] ?? ''));
    $no   = isset($_GET['no']) ? trim((string)$_GET['no']) : null;

    if ($kode === '' || strlen($kode) > 40 || ($no !== null && strlen($no) > 40)) {
        http_response_code(400);
        require_once BASE_PATH . '/views/kwitansi/verifikasi_invalid.php';
        exit;
    }

    $kwitansi = (new TransaksiModel())->cariUntukVerifikasi($no, $kode);

    require_once BASE_PATH . '/views/kwitansi/verifikasi.php';

} else {
    redirect('kwitansi');
}
