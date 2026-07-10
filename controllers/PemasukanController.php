<?php
/**
 * Controller Pemasukan
 * Mengelola seluruh operasi CRUD transaksi pemasukan koperasi.
 * Hak akses: Kasir (input), Admin/Bendahara (kelola semua).
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole(['admin', 'ketua', 'sekretaris', 'bendahara', 'kasir']);

$transaksiModel = new TransaksiModel();
$db             = Database::getInstance();
$action         = $_GET['action'] ?? 'list';
$id             = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================================
// LIST PEMASUKAN
// ============================================================
if ($action === 'list') {
    $filter           = [
        'tanggal_dari'    => $_GET['dari']      ?? '',
        'tanggal_sampai'  => $_GET['sampai']    ?? '',
        'id_kategori'     => $_GET['kategori']  ?? '',
        'status'          => $_GET['status']    ?? '',
        'search'          => $_GET['search']    ?? '',
    ];

    $daftarPemasukan  = $transaksiModel->getAllPemasukan($filter);
    $kategoris        = $db->fetchAll("SELECT * FROM kategori_transaksi WHERE jenis='Pemasukan' AND status=1 ORDER BY nama");

    // Hitung total dari hasil yang ditampilkan
    $totalNominal = array_sum(array_column($daftarPemasukan, 'nominal'));

    $pageTitle   = 'Daftar Pemasukan';
    $activePage  = 'pemasukan';
    $breadcrumbs = [['label' => 'Pemasukan', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pemasukan/list.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// FORM TAMBAH / EDIT PEMASUKAN
// ============================================================
} elseif ($action === 'form') {
    // Hanya kasir dan admin yang bisa menginput
    requireRole(['admin', 'bendahara', 'kasir']);

    $pemasukan = $id ? $transaksiModel->getPemasukanById($id) : null;
    if ($id && !$pemasukan) {
        setFlash('danger', 'Data transaksi tidak ditemukan.');
        redirect('pemasukan');
    }

    $kategoris    = $db->fetchAll("SELECT * FROM kategori_transaksi WHERE jenis='Pemasukan' AND status=1 ORDER BY nama");
    $rekenings    = $db->fetchAll("SELECT * FROM rekening_kas WHERE status=1 ORDER BY nama_rekening");
    $sumberDanas  = $db->fetchAll("SELECT * FROM sumber_dana WHERE status=1 ORDER BY nama");
    $anggotas     = $db->fetchAll("SELECT * FROM anggota WHERE status='Aktif' ORDER BY nama");
    $unitUsahas   = $db->fetchAll("SELECT * FROM unit_usaha WHERE status=1 ORDER BY nama");

    $pageTitle   = $id ? 'Edit Pemasukan' : 'Tambah Pemasukan';
    $activePage  = 'pemasukan';
    $breadcrumbs = [
        ['label' => 'Pemasukan', 'url' => 'pemasukan'],
        ['label' => $pageTitle, 'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pemasukan/form.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// SIMPAN PEMASUKAN (POST)
// ============================================================
} elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireRole(['admin', 'bendahara', 'kasir']);
    SecurityHelper::verifyCsrf();

    // Validasi input
    $tanggal   = $_POST['tanggal']      ?? '';
    $nominal   = SecurityHelper::sanitizeDecimal($_POST['nominal'] ?? '');
    $rekening  = SecurityHelper::sanitizeInt($_POST['id_rekening'] ?? '');
    $kategori  = SecurityHelper::sanitizeInt($_POST['id_kategori'] ?? '');

    $errors = [];
    if (!SecurityHelper::validateDate($tanggal))       $errors[] = 'Tanggal tidak valid.';
    if (!$nominal || $nominal <= 0)                    $errors[] = 'Nominal harus lebih dari nol.';
    if (!$rekening)                                    $errors[] = 'Rekening wajib dipilih.';
    if (!$kategori)                                    $errors[] = 'Kategori wajib dipilih.';

    if ($errors) {
        setFlash('danger', implode(' ', $errors));
        redirect('pemasukan?action=form' . ($id ? "&id={$id}" : ''));
    }

    // Tangani upload bukti
    $buktiPath = null;
    if (!empty($_FILES['bukti']['name'])) {
        $upload = uploadFile($_FILES['bukti'], 'bukti_pembayaran', ALLOWED_DOC_TYPES);
        if (!$upload['success']) {
            setFlash('danger', $upload['error']);
            redirect('pemasukan?action=form');
        }
        $buktiPath = $upload['filename'];
    }

    $data = [
        'tanggal'        => $tanggal,
        'nominal'        => $nominal,
        'id_rekening'    => $rekening,
        'id_kategori'    => $kategori,
        'id_sumber_dana' => SecurityHelper::sanitizeInt($_POST['id_sumber_dana'] ?? ''),
        'id_anggota'     => SecurityHelper::sanitizeInt($_POST['id_anggota'] ?? ''),
        'id_unit_usaha'  => SecurityHelper::sanitizeInt($_POST['id_unit_usaha'] ?? ''),
        'keterangan'     => SecurityHelper::sanitizeString($_POST['keterangan'] ?? ''),
        'bukti'          => $buktiPath,
    ];

    try {
        $db->beginTransaction();

        if ($id) {
            // Edit: ambil data lama dulu untuk audit trail
            $lama = $transaksiModel->getPemasukanById($id);

            // Kembalikan saldo lama, tambah saldo baru
            $db->execute(
                "UPDATE rekening_kas SET saldo_sekarang = saldo_sekarang - ? WHERE id = ?",
                [$lama['nominal'], $lama['id_rekening']]
            );
            $db->execute(
                "UPDATE transaksi_pemasukan SET tanggal=?, nominal=?, id_rekening=?, id_kategori=?,
                 id_sumber_dana=?, id_anggota=?, id_unit_usaha=?, keterangan=?
                 " . ($buktiPath ? ", bukti='{$buktiPath}'" : '') . "
                 WHERE id=?",
                [
                    $data['tanggal'], $data['nominal'], $data['id_rekening'], $data['id_kategori'],
                    $data['id_sumber_dana'], $data['id_anggota'], $data['id_unit_usaha'],
                    $data['keterangan'], $id
                ]
            );
            $db->execute(
                "UPDATE rekening_kas SET saldo_sekarang = saldo_sekarang + ? WHERE id = ?",
                [$data['nominal'], $data['id_rekening']]
            );

            AuditHelper::log('edit', 'pemasukan', (string)$id, $lama, $data);
            $db->commit();
            setFlash('success', 'Transaksi pemasukan berhasil diperbarui.');
        } else {
            // Tambah baru
            $newId = $transaksiModel->createPemasukan($data);
            AuditHelper::log('tambah', 'pemasukan', (string)$newId, null, $data);
            $db->commit();
            setFlash('success', 'Transaksi pemasukan berhasil disimpan.');
        }
    } catch (Throwable $e) {
        $db->rollback();
        error_log('[PemasukanController] ' . $e->getMessage());
        setFlash('danger', 'Gagal menyimpan transaksi. Coba lagi.');
    }

    redirect('pemasukan');

// ============================================================
// DETAIL PEMASUKAN
// ============================================================
} elseif ($action === 'detail') {
    $pemasukan = $transaksiModel->getPemasukanById($id);
    if (!$pemasukan) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('pemasukan');
    }

    $pageTitle   = 'Detail Pemasukan';
    $activePage  = 'pemasukan';
    $breadcrumbs = [
        ['label' => 'Pemasukan', 'url' => 'pemasukan'],
        ['label' => $pemasukan['no_transaksi'], 'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pemasukan/detail.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// HAPUS PEMASUKAN
// ============================================================
} elseif ($action === 'hapus') {
    requireRole(['admin']);
    $pemasukan = $transaksiModel->getPemasukanById($id);
    if (!$pemasukan) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('pemasukan');
    }

    try {
        $db->beginTransaction();

        // Kembalikan saldo rekening
        $db->execute(
            "UPDATE rekening_kas SET saldo_sekarang = saldo_sekarang - ? WHERE id = ?",
            [$pemasukan['nominal'], $pemasukan['id_rekening']]
        );
        $db->execute("UPDATE transaksi_pemasukan SET status='Batal' WHERE id=?", [$id]);

        AuditHelper::log('hapus', 'pemasukan', (string)$id, $pemasukan, null, 'Transaksi dibatalkan');
        $db->commit();
        setFlash('success', 'Transaksi berhasil dibatalkan.');
    } catch (Throwable $e) {
        $db->rollback();
        setFlash('danger', 'Gagal membatalkan transaksi.');
    }

    redirect('pemasukan');

// ============================================================
// CETAK BUKTI PEMASUKAN (HTML yang bisa di-print)
// ============================================================
} elseif ($action === 'cetak') {
    $pemasukan = $transaksiModel->getPemasukanById($id);
    if (!$pemasukan) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('pemasukan');
    }

    $profil = $db->fetchOne("SELECT * FROM profil_koperasi LIMIT 1");
    $pemasukan['terbilang'] = TerbilangHelper::convert((float)$pemasukan['nominal']);

    AuditHelper::log('cetak', 'pemasukan', (string)$id, null, null, 'Cetak bukti pemasukan');

    require_once BASE_PATH . '/views/pemasukan/cetak.php';

} else {
    redirect('pemasukan');
}
