<?php
/**
 * Controller Pengeluaran
 * Mengelola transaksi pengeluaran dengan alur approval multi-level:
 *   Draft → Menunggu Bendahara → Menunggu Sekretaris → Menunggu Ketua → Disetujui
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole(['admin', 'ketua', 'sekretaris', 'bendahara', 'kasir']);

$transaksiModel = new TransaksiModel();
$db             = Database::getInstance();
$action         = $_GET['action'] ?? 'list';
$id             = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================================
// LIST PENGELUARAN
// ============================================================
if ($action === 'list') {
    $filter = [
        'tanggal_dari'   => $_GET['dari']     ?? '',
        'tanggal_sampai' => $_GET['sampai']   ?? '',
        'id_kategori'    => $_GET['kategori'] ?? '',
        'status'         => $_GET['status']   ?? '',
        'search'         => $_GET['search']   ?? '',
    ];

    $daftarPengeluaran = $transaksiModel->getAllPengeluaran($filter);
    $kategoris         = $db->fetchAll("SELECT * FROM kategori_transaksi WHERE jenis='Pengeluaran' AND status=1");
    $totalNominal      = array_sum(array_column($daftarPengeluaran, 'nominal'));

    $pageTitle   = 'Daftar Pengeluaran';
    $activePage  = 'pengeluaran';
    $breadcrumbs = [['label' => 'Pengeluaran', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pengeluaran/list.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// FORM TAMBAH PENGELUARAN
// ============================================================
} elseif ($action === 'form') {
    requireRole(['admin', 'kasir']);

    $pengeluaran = $id ? $transaksiModel->getPengeluaranById($id) : null;
    if ($id && !$pengeluaran) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('pengeluaran');
    }

    $kategoris   = $db->fetchAll("SELECT * FROM kategori_transaksi WHERE jenis='Pengeluaran' AND status=1");
    $rekenings   = $db->fetchAll("SELECT * FROM rekening_kas WHERE status=1");
    $unitUsahas  = $db->fetchAll("SELECT * FROM unit_usaha WHERE status=1");

    $pageTitle   = $id ? 'Edit Pengeluaran' : 'Ajukan Pengeluaran';
    $activePage  = 'pengeluaran';
    $breadcrumbs = [
        ['label' => 'Pengeluaran', 'url' => 'pengeluaran'],
        ['label' => $pageTitle,    'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pengeluaran/form.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// SIMPAN PENGELUARAN
// ============================================================
} elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireRole(['admin', 'kasir']);
    SecurityHelper::verifyCsrf();

    $tanggal  = $_POST['tanggal']     ?? '';
    $nominal  = SecurityHelper::sanitizeDecimal($_POST['nominal'] ?? '');
    $rekening = SecurityHelper::sanitizeInt($_POST['id_rekening'] ?? '');
    $kategori = SecurityHelper::sanitizeInt($_POST['id_kategori'] ?? '');
    $tujuan   = SecurityHelper::sanitizeString($_POST['tujuan'] ?? '');

    $errors = [];
    if (!SecurityHelper::validateDate($tanggal))  $errors[] = 'Tanggal tidak valid.';
    if (!$nominal || $nominal <= 0)               $errors[] = 'Nominal harus lebih dari nol.';
    if (!$rekening)                               $errors[] = 'Rekening wajib dipilih.';
    if (!$kategori)                               $errors[] = 'Kategori wajib dipilih.';
    if (empty($tujuan))                           $errors[] = 'Tujuan pembayaran wajib diisi.';

    if ($errors) {
        setFlash('danger', implode(' ', $errors));
        redirect('pengeluaran?action=form');
    }

    // Upload bukti
    $buktiPath = null;
    if (!empty($_FILES['bukti']['name'])) {
        $upload = uploadFile($_FILES['bukti'], 'bukti_pembayaran', ALLOWED_DOC_TYPES);
        if (!$upload['success']) {
            setFlash('danger', $upload['error']);
            redirect('pengeluaran?action=form');
        }
        $buktiPath = $upload['filename'];
    }

    $data = [
        'tanggal'       => $tanggal,
        'nominal'       => $nominal,
        'id_rekening'   => $rekening,
        'id_kategori'   => $kategori,
        'tujuan'        => $tujuan,
        'id_unit_usaha' => SecurityHelper::sanitizeInt($_POST['id_unit_usaha'] ?? ''),
        'keterangan'    => SecurityHelper::sanitizeString($_POST['keterangan'] ?? ''),
        'bukti'         => $buktiPath,
    ];

    try {
        $newId = $transaksiModel->createPengeluaran($data);
        AuditHelper::log('tambah', 'pengeluaran', (string)$newId, null, $data);
        setFlash('success', 'Pengeluaran tersimpan sebagai draf. Tekan "Ajukan" untuk mengirimkannya ke Bendahara.');
    } catch (Throwable $e) {
        error_log('[PengeluaranController] ' . $e->getMessage());
        setFlash('danger', 'Gagal menyimpan pengeluaran.');
    }

    redirect('pengeluaran');

// ============================================================
// DETAIL PENGELUARAN + RIWAYAT APPROVAL
// ============================================================
} elseif ($action === 'detail') {
    $pengeluaran = $transaksiModel->getPengeluaranById($id);
    if (!$pengeluaran) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('pengeluaran');
    }

    $kwitansi = null;
    if (in_array($pengeluaran['status'], ['Disetujui', 'Selesai'])) {
        $kwitansi = $transaksiModel->getKwitansiByPengeluaran($id);
    }

    $pageTitle   = 'Detail Pengeluaran';
    $activePage  = 'pengeluaran';
    $breadcrumbs = [
        ['label' => 'Pengeluaran',               'url' => 'pengeluaran'],
        ['label' => $pengeluaran['no_pengeluaran'],'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pengeluaran/detail.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// PROSES APPROVAL
// ============================================================
} elseif ($action === 'approval' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    SecurityHelper::verifyCsrf();

    $roleUser    = $_SESSION['user_role'];
    $levelMap    = ['bendahara' => 1, 'sekretaris' => 2, 'ketua' => 3];
    $statusMap   = [
        1 => 'Menunggu Bendahara',
        2 => 'Menunggu Sekretaris',
        3 => 'Menunggu Ketua',
    ];

    if (!isset($levelMap[$roleUser])) {
        setFlash('danger', 'Anda tidak berwenang melakukan approval.');
        redirect('pengeluaran');
    }

    $level     = $levelMap[$roleUser];
    $status    = $_POST['status_approval'] === 'setuju' ? 'Disetujui' : 'Ditolak';
    $catatan   = SecurityHelper::sanitizeString($_POST['catatan'] ?? '');

    $pengeluaran = $transaksiModel->getPengeluaranById($id);
    if (!$pengeluaran || $pengeluaran['status'] !== $statusMap[$level]) {
        setFlash('danger', 'Transaksi ini tidak dalam antrian approval Anda.');
        redirect('pengeluaran');
    }

    try {
        $transaksiModel->prosesApproval($id, $level, $status, $catatan);
        AuditHelper::log('approval', 'pengeluaran', (string)$id, null, compact('level', 'status', 'catatan'));

        $msg = $status === 'Disetujui'
            ? 'Pengeluaran berhasil disetujui' . ($level === 3 ? ' dan kwitansi telah dibuat.' : '.')
            : 'Pengeluaran telah ditolak dan dikembalikan ke Draft.';
        setFlash('success', $msg);
    } catch (Throwable $e) {
        error_log('[PengeluaranController Approval] ' . $e->getMessage());
        setFlash('danger', 'Gagal memproses approval.');
    }

    redirect('pengeluaran?action=detail&id=' . $id);

// ============================================================
// AJUKAN KE APPROVAL (Draft → Menunggu Bendahara)
// ============================================================
} elseif ($action === 'ajukan') {
    requireRole(['admin', 'kasir']);
    // Mengubah status: hanya lewat form POST bertoken CSRF, bukan tautan biasa
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('pengeluaran?action=detail&id=' . $id);
    }
    SecurityHelper::verifyCsrf();

    $pengeluaran = $transaksiModel->getPengeluaranById($id);
    if (!$pengeluaran || $pengeluaran['status'] !== 'Draft') {
        setFlash('danger', 'Hanya pengeluaran berstatus Draft yang dapat diajukan.');
        redirect('pengeluaran');
    }

    $db->execute(
        "UPDATE transaksi_pengeluaran SET status='Menunggu Bendahara' WHERE id=?",
        [$id]
    );
    AuditHelper::log('edit', 'pengeluaran', (string)$id, null, ['status' => 'Menunggu Bendahara'], 'Diajukan ke Bendahara');

    // Kirim notifikasi ke semua Bendahara
    $bendaharas = $db->fetchAll(
        "SELECT u.id FROM users u JOIN roles r ON u.id_role=r.id WHERE r.kode_role='bendahara' AND u.status=1"
    );
    foreach ($bendaharas as $b) {
        $db->execute(
            "INSERT INTO notifikasi (id_user, judul, pesan, tipe, url) VALUES (?,?,?,?,?)",
            [
                $b['id'],
                'Pengeluaran Menunggu Persetujuan',
                "Pengeluaran {$pengeluaran['no_pengeluaran']} sebesar " . rupiahFormat((float)$pengeluaran['nominal']) . " menunggu persetujuan Anda.",
                'warning',
                url('pengeluaran?action=detail&id=' . $id),
            ]
        );
    }

    setFlash('success', 'Pengeluaran berhasil diajukan ke Bendahara untuk persetujuan.');
    redirect('pengeluaran?action=detail&id=' . $id);

} else {
    redirect('pengeluaran');
}
