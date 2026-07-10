<?php
/**
 * Controller Anggota
 * Mengelola data anggota koperasi dengan penomoran otomatis.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole(['admin', 'ketua', 'sekretaris', 'bendahara', 'kasir']);

$db     = Database::getInstance();
$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================================
// LIST ANGGOTA
// ============================================================
if ($action === 'list') {
    $search = SecurityHelper::sanitizeString($_GET['search'] ?? '');
    $status = SecurityHelper::sanitizeString($_GET['status'] ?? '');

    $where  = [];
    $params = [];

    if ($search) {
        $where[]  = '(a.nama LIKE ? OR a.no_anggota LIKE ? OR a.nik LIKE ? OR a.no_hp LIKE ?)';
        $term     = '%' . $search . '%';
        $params   = array_merge($params, [$term, $term, $term, $term]);
    }
    if ($status) {
        $where[]  = 'a.status = ?';
        $params[] = $status;
    }

    $whereStr     = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $daftarAnggota = $db->fetchAll(
        "SELECT a.* FROM anggota a $whereStr ORDER BY a.nama ASC",
        $params
    );

    // Statistik cepat
    $statsAnggota = $db->fetchOne(
        "SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status='Aktif' THEN 1 ELSE 0 END) AS aktif,
            SUM(CASE WHEN status='Tidak Aktif' THEN 1 ELSE 0 END) AS tidak_aktif,
            SUM(CASE WHEN status='Keluar' THEN 1 ELSE 0 END) AS keluar
         FROM anggota"
    );

    $pageTitle   = 'Data Anggota';
    $activePage  = 'anggota';
    $breadcrumbs = [['label' => 'Data Anggota', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/anggota/list.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// FORM TAMBAH / EDIT ANGGOTA
// ============================================================
} elseif ($action === 'form') {
    requireRole(['admin', 'sekretaris']);

    $anggota = $id ? $db->fetchOne("SELECT * FROM anggota WHERE id=?", [$id]) : null;
    if ($id && !$anggota) {
        setFlash('danger', 'Data anggota tidak ditemukan.');
        redirect('anggota');
    }

    $pageTitle   = $id ? 'Edit Anggota' : 'Tambah Anggota';
    $activePage  = 'anggota';
    $breadcrumbs = [
        ['label' => 'Data Anggota', 'url' => 'anggota'],
        ['label' => $pageTitle,     'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/anggota/form.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// SIMPAN ANGGOTA
// ============================================================
} elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireRole(['admin', 'sekretaris']);
    SecurityHelper::verifyCsrf();

    $nama    = SecurityHelper::sanitizeString($_POST['nama'] ?? '');
    $tanggal = $_POST['tanggal_masuk'] ?? '';
    $status  = $_POST['status'] ?? 'Aktif';

    $errors = [];
    if (empty($nama))                           $errors[] = 'Nama anggota wajib diisi.';
    if (!SecurityHelper::validateDate($tanggal)) $errors[] = 'Tanggal masuk tidak valid.';

    // Cek NIK unik (jika diisi)
    $nik = SecurityHelper::sanitizeString($_POST['nik'] ?? '');
    if ($nik) {
        $nikExist = $db->count(
            "SELECT COUNT(*) FROM anggota WHERE nik=? AND id != ?",
            [$nik, $id ?: 0]
        );
        if ($nikExist) $errors[] = 'NIK sudah terdaftar untuk anggota lain.';
    }

    if ($errors) {
        setFlash('danger', implode(' ', $errors));
        redirect('anggota?action=form' . ($id ? "&id={$id}" : ''));
    }

    // Upload foto anggota
    $fotoPath = $id ? ($db->fetchOne("SELECT foto FROM anggota WHERE id=?", [$id])['foto'] ?? null) : null;
    if (!empty($_FILES['foto']['name'])) {
        $upload = uploadFile($_FILES['foto'], 'foto_anggota');
        if ($upload['success']) {
            $fotoPath = $upload['filename'];
        } else {
            setFlash('danger', $upload['error']);
            redirect('anggota?action=form' . ($id ? "&id={$id}" : ''));
        }
    }

    $data = [
        'nama'           => $nama,
        'nik'            => $nik ?: null,
        'alamat'         => SecurityHelper::sanitizeString($_POST['alamat'] ?? ''),
        'no_hp'          => SecurityHelper::sanitizeString($_POST['no_hp'] ?? ''),
        'email'          => SecurityHelper::sanitizeString($_POST['email'] ?? ''),
        'tanggal_masuk'  => $tanggal,
        'tanggal_keluar' => $_POST['tanggal_keluar'] ?: null,
        'status'         => in_array($status, ['Aktif','Tidak Aktif','Keluar']) ? $status : 'Aktif',
        'keterangan'     => SecurityHelper::sanitizeString($_POST['keterangan'] ?? ''),
        'foto'           => $fotoPath,
    ];

    try {
        if ($id) {
            $lama = $db->fetchOne("SELECT * FROM anggota WHERE id=?", [$id]);
            $db->execute(
                "UPDATE anggota SET nama=?,nik=?,alamat=?,no_hp=?,email=?,tanggal_masuk=?,
                 tanggal_keluar=?,status=?,keterangan=?,foto=? WHERE id=?",
                array_merge(array_values($data), [$id])
            );
            AuditHelper::log('edit', 'anggota', (string)$id, $lama, $data);
            setFlash('success', 'Data anggota berhasil diperbarui.');
        } else {
            $noAnggota = NomorHelper::generate('anggota');
            $db->insert(
                "INSERT INTO anggota (no_anggota,nama,nik,alamat,no_hp,email,tanggal_masuk,
                 tanggal_keluar,status,keterangan,foto)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)",
                array_merge([$noAnggota], array_values($data))
            );
            AuditHelper::log('tambah', 'anggota', null, null, $data);
            setFlash('success', "Anggota berhasil ditambahkan dengan nomor {$noAnggota}.");
        }
    } catch (Throwable $e) {
        error_log('[AnggotaController] ' . $e->getMessage());
        setFlash('danger', 'Gagal menyimpan data anggota.');
    }

    redirect('anggota');

// ============================================================
// DETAIL ANGGOTA
// ============================================================
} elseif ($action === 'detail') {
    $anggota = $db->fetchOne("SELECT * FROM anggota WHERE id=?", [$id]);
    if (!$anggota) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('anggota');
    }

    // Riwayat transaksi anggota ini
    $riwayatTransaksi = $db->fetchAll(
        "SELECT tp.no_transaksi, tp.tanggal, tp.nominal, tp.status,
                k.nama AS nama_kategori
         FROM transaksi_pemasukan tp
         LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
         WHERE tp.id_anggota = ?
         ORDER BY tp.tanggal DESC LIMIT 20",
        [$id]
    );

    $totalSetor = $db->fetchOne(
        "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pemasukan
         WHERE id_anggota=? AND status='Dikonfirmasi'",
        [$id]
    )['total'];

    $pageTitle   = 'Detail Anggota';
    $activePage  = 'anggota';
    $breadcrumbs = [
        ['label' => 'Data Anggota',         'url' => 'anggota'],
        ['label' => $anggota['nama'],        'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/anggota/detail.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// HAPUS ANGGOTA (soft delete → status Keluar)
// ============================================================
} elseif ($action === 'hapus') {
    requireRole(['admin']);

    $anggota = $db->fetchOne("SELECT * FROM anggota WHERE id=?", [$id]);
    if (!$anggota) {
        setFlash('danger', 'Data tidak ditemukan.');
        redirect('anggota');
    }

    // Periksa apakah anggota masih memiliki transaksi aktif
    $cekTransaksi = $db->count(
        "SELECT COUNT(*) FROM transaksi_pemasukan WHERE id_anggota=? AND status='Dikonfirmasi'",
        [$id]
    );

    if ($cekTransaksi > 0) {
        setFlash('warning', 'Anggota tidak dapat dihapus karena masih memiliki riwayat transaksi aktif. Status diubah menjadi Keluar.');
        $db->execute("UPDATE anggota SET status='Keluar', tanggal_keluar=? WHERE id=?", [date('Y-m-d'), $id]);
    } else {
        $db->execute("DELETE FROM anggota WHERE id=?", [$id]);
        setFlash('success', 'Data anggota berhasil dihapus.');
    }

    AuditHelper::log('hapus', 'anggota', (string)$id, $anggota, null);
    redirect('anggota');

} else {
    redirect('anggota');
}
