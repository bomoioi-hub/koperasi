<?php
/**
 * Controller Pengurus
 * Mengelola data pengurus aktif koperasi beserta tanda tangan digital.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole(['admin', 'ketua', 'sekretaris']);

$db     = Database::getInstance();
$action = $_GET['action'] ?? 'list';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'list') {
    $daftarPengurus = $db->fetchAll(
        "SELECT p.*, u.username, u.email AS email_user
         FROM pengurus p
         LEFT JOIN users u ON p.id_user = u.id
         ORDER BY FIELD(p.jabatan,'Ketua','Sekretaris','Bendahara','Kasir','Pengawas'), p.nama"
    );

    $pageTitle   = 'Data Pengurus';
    $activePage  = 'pengurus';
    $breadcrumbs = [['label' => 'Data Pengurus', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pengurus/list.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

} elseif ($action === 'form') {
    requireRole(['admin']);
    $pengurus   = $id ? $db->fetchOne("SELECT * FROM pengurus WHERE id=?", [$id]) : null;
    $daftarUser = $db->fetchAll(
        "SELECT u.id, u.nama, r.nama_role FROM users u
         JOIN roles r ON u.id_role = r.id WHERE u.status=1 ORDER BY r.id, u.nama"
    );

    $pageTitle   = $id ? 'Edit Pengurus' : 'Tambah Pengurus';
    $activePage  = 'pengurus';
    $breadcrumbs = [
        ['label' => 'Data Pengurus', 'url' => 'pengurus'],
        ['label' => $pageTitle,      'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/pengurus/form.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

} elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    requireRole(['admin']);
    SecurityHelper::verifyCsrf();

    $nama    = SecurityHelper::sanitizeString($_POST['nama']    ?? '');
    $jabatan = $_POST['jabatan'] ?? '';
    $jabList = ['Ketua','Sekretaris','Bendahara','Kasir','Pengawas'];

    if (empty($nama) || !in_array($jabatan, $jabList)) {
        setFlash('danger', 'Nama dan jabatan wajib diisi dengan benar.');
        redirect('pengurus?action=form' . ($id ? "&id={$id}" : ''));
    }

    // Upload foto
    $fotoLama = $id ? ($db->fetchOne("SELECT foto FROM pengurus WHERE id=?", [$id])['foto'] ?? null) : null;
    $foto = $fotoLama;
    if (!empty($_FILES['foto']['name'])) {
        $up = uploadFile($_FILES['foto'], 'foto_user');
        if ($up['success']) {
            $foto = basename($up['filename']);
        }
    }

    // Upload tanda tangan
    $ttdLama = $id ? ($db->fetchOne("SELECT tanda_tangan FROM pengurus WHERE id=?", [$id])['tanda_tangan'] ?? null) : null;
    $ttd = $ttdLama;
    if (!empty($_FILES['tanda_tangan']['name'])) {
        $up = uploadFile($_FILES['tanda_tangan'], 'tanda_tangan');
        if ($up['success']) {
            $ttd = basename($up['filename']);
        }
    }

    $data = [
        'id_user'       => SecurityHelper::sanitizeInt($_POST['id_user'] ?? '') ?: null,
        'nama'          => $nama,
        'nip_nik'       => SecurityHelper::sanitizeString($_POST['nip_nik']       ?? ''),
        'jabatan'       => $jabatan,
        'periode_mulai' => $_POST['periode_mulai'] ?: null,
        'periode_akhir' => $_POST['periode_akhir'] ?: null,
        'status'        => (int)($_POST['status'] ?? 1),
        'foto'          => $foto,
        'tanda_tangan'  => $ttd,
    ];

    if ($id) {
        $lama = $db->fetchOne("SELECT * FROM pengurus WHERE id=?", [$id]);
        $db->execute(
            "UPDATE pengurus SET id_user=?,nama=?,nip_nik=?,jabatan=?,periode_mulai=?,
             periode_akhir=?,status=?,foto=?,tanda_tangan=? WHERE id=?",
            array_merge(array_values($data), [$id])
        );
        AuditHelper::log('edit', 'pengurus', (string)$id, $lama, $data);
        setFlash('success', 'Data pengurus berhasil diperbarui.');
    } else {
        $newId = $db->insert(
            "INSERT INTO pengurus (id_user,nama,nip_nik,jabatan,periode_mulai,periode_akhir,status,foto,tanda_tangan)
             VALUES (?,?,?,?,?,?,?,?,?)",
            array_values($data)
        );
        AuditHelper::log('tambah', 'pengurus', (string)$newId, null, $data);
        setFlash('success', 'Pengurus berhasil ditambahkan.');
    }

    redirect('pengurus');

} elseif ($action === 'hapus') {
    requireRole(['admin']);
    $pengurus = $db->fetchOne("SELECT * FROM pengurus WHERE id=?", [$id]);
    if (!$pengurus) { setFlash('danger', 'Data tidak ditemukan.'); redirect('pengurus'); }

    $db->execute("DELETE FROM pengurus WHERE id=?", [$id]);
    AuditHelper::log('hapus', 'pengurus', (string)$id, $pengurus);
    setFlash('success', 'Data pengurus berhasil dihapus.');
    redirect('pengurus');

} else {
    redirect('pengurus');
}
