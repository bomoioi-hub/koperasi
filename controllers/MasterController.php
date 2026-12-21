<?php
/**
 * Controller Master Data
 * Mengelola semua data referensi: kategori transaksi, rekening kas,
 * sumber dana, unit usaha, dan pengaturan sistem.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole(['admin', 'ketua', 'sekretaris']);

$db      = Database::getInstance();
// Modul dari ?modul=... atau dari URL bersih master/<modul> (dipakai sidebar)
$modulAlias = ['sumber-dana' => 'sumber', 'unit-usaha' => 'unit'];
$modul   = $_GET['modul'] ?? ($segments[1] ?? '') ?: 'kategori';
$modul   = $modulAlias[$modul] ?? $modul;
$action  = $_GET['action'] ?? 'list';
$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================================
// ROUTER MODUL MASTER DATA
// ============================================================
match ($modul) {
    'rekening'   => prosesRekening($db, $action, $id),
    'sumber'     => prosesSumberDana($db, $action, $id),
    'unit'       => prosesUnitUsaha($db, $action, $id),
    'pengaturan' => prosesPengaturan($db, $action),
    default      => prosesKategori($db, $action, $id),
};

// ============================================================
// KATEGORI TRANSAKSI
// ============================================================
function prosesKategori(Database $db, string $action, int $id): void
{
    if ($action === 'list') {
        $kategoris = $db->fetchAll(
            "SELECT *, (SELECT COUNT(*) FROM transaksi_pemasukan WHERE id_kategori=k.id) +
                       (SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_kategori=k.id) AS jml_transaksi
             FROM kategori_transaksi k ORDER BY jenis, nama"
        );
        tampilView('Kategori Transaksi', 'kategori', ['kategoris' => $kategoris]);

    } elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();
        $nama  = SecurityHelper::sanitizeString($_POST['nama'] ?? '');
        $jenis = $_POST['jenis'] ?? '';
        $kode  = SecurityHelper::sanitizeString($_POST['kode'] ?? '');

        if (empty($nama) || !in_array($jenis, ['Pemasukan','Pengeluaran'])) {
            setFlash('danger', 'Nama dan jenis wajib diisi dengan benar.');
            redirect('master?modul=kategori&action=form' . ($id ? "&id={$id}" : ''));
        }

        if ($id) {
            $lama = $db->fetchOne("SELECT * FROM kategori_transaksi WHERE id=?", [$id]);
            $db->execute(
                "UPDATE kategori_transaksi SET nama=?,jenis=?,kode=?,deskripsi=? WHERE id=?",
                [$nama, $jenis, $kode, SecurityHelper::sanitizeString($_POST['deskripsi'] ?? ''), $id]
            );
            AuditHelper::log('edit', 'master_kategori', (string)$id, $lama, compact('nama','jenis','kode'));
            setFlash('success', 'Kategori berhasil diperbarui.');
        } else {
            $newId = $db->insert(
                "INSERT INTO kategori_transaksi (nama,jenis,kode,deskripsi) VALUES (?,?,?,?)",
                [$nama, $jenis, $kode, SecurityHelper::sanitizeString($_POST['deskripsi'] ?? '')]
            );
            AuditHelper::log('tambah', 'master_kategori', (string)$newId, null, compact('nama','jenis','kode'));
            setFlash('success', 'Kategori berhasil ditambahkan.');
        }
        redirect('master?modul=kategori');

    } elseif ($action === 'hapus') {
        $kategori = $db->fetchOne("SELECT * FROM kategori_transaksi WHERE id=?", [$id]);
        if (!$kategori) { setFlash('danger', 'Data tidak ditemukan.'); redirect('master?modul=kategori'); }

        $jmlTransaksi = $db->count(
            "SELECT (SELECT COUNT(*) FROM transaksi_pemasukan WHERE id_kategori=?) +
                    (SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_kategori=?) AS total",
            [$id, $id]
        );

        if ($jmlTransaksi > 0) {
            // Non-aktifkan saja jika masih dipakai
            $db->execute("UPDATE kategori_transaksi SET status=0 WHERE id=?", [$id]);
            setFlash('warning', 'Kategori tidak dapat dihapus karena masih digunakan. Status dinonaktifkan.');
        } else {
            $db->execute("DELETE FROM kategori_transaksi WHERE id=?", [$id]);
            setFlash('success', 'Kategori berhasil dihapus.');
        }
        AuditHelper::log('hapus', 'master_kategori', (string)$id, $kategori);
        redirect('master?modul=kategori');

    } elseif ($action === 'toggle') {
        $row = $db->fetchOne("SELECT * FROM kategori_transaksi WHERE id=?", [$id]);
        if ($row) {
            $db->execute("UPDATE kategori_transaksi SET status=? WHERE id=?", [$row['status'] ? 0 : 1, $id]);
            setFlash('success', 'Status kategori diperbarui.');
        }
        redirect('master?modul=kategori');

    } else {
        // Form tambah/edit
        $kategori = $id ? $db->fetchOne("SELECT * FROM kategori_transaksi WHERE id=?", [$id]) : null;
        tampilView($id ? 'Edit Kategori' : 'Tambah Kategori', 'kategori_form', ['kategori' => $kategori]);
    }
}

// ============================================================
// REKENING KAS
// ============================================================
function prosesRekening(Database $db, string $action, int $id): void
{
    if ($action === 'list') {
        $rekenings = $db->fetchAll("SELECT * FROM rekening_kas ORDER BY jenis, nama_rekening");
        tampilView('Rekening & Kas', 'rekening', ['rekenings' => $rekenings]);

    } elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();
        $nama  = SecurityHelper::sanitizeString($_POST['nama_rekening'] ?? '');
        $jenis = $_POST['jenis'] ?? 'Kas';
        $saldo = SecurityHelper::sanitizeDecimal($_POST['saldo_awal'] ?? '0');

        if (empty($nama)) { setFlash('danger', 'Nama rekening wajib diisi.'); redirect('master?modul=rekening&action=form'); }

        if ($id) {
            $db->execute(
                "UPDATE rekening_kas SET nama_rekening=?,jenis=?,nama_bank=?,no_rekening=?,atas_nama=? WHERE id=?",
                [$nama, $jenis, $_POST['nama_bank'] ?? '', $_POST['no_rekening'] ?? '', $_POST['atas_nama'] ?? '', $id]
            );
            setFlash('success', 'Rekening berhasil diperbarui.');
        } else {
            $db->insert(
                "INSERT INTO rekening_kas (nama_rekening,jenis,nama_bank,no_rekening,atas_nama,saldo_awal,saldo_sekarang)
                 VALUES (?,?,?,?,?,?,?)",
                [$nama, $jenis, $_POST['nama_bank'] ?? '', $_POST['no_rekening'] ?? '', $_POST['atas_nama'] ?? '',
                 $saldo ?? 0, $saldo ?? 0]
            );
            setFlash('success', 'Rekening berhasil ditambahkan.');
        }
        AuditHelper::log($id ? 'edit' : 'tambah', 'master_rekening', (string)$id);
        redirect('master?modul=rekening');

    } elseif ($action === 'hapus') {
        $rek = $db->fetchOne("SELECT * FROM rekening_kas WHERE id=?", [$id]);
        $cek = $db->count("SELECT COUNT(*) FROM transaksi_pemasukan WHERE id_rekening=?", [$id]) +
               $db->count("SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_rekening=?", [$id]);

        if ($cek > 0) {
            setFlash('warning', 'Rekening tidak dapat dihapus karena masih memiliki riwayat transaksi.');
        } else {
            $db->execute("DELETE FROM rekening_kas WHERE id=?", [$id]);
            setFlash('success', 'Rekening berhasil dihapus.');
        }
        redirect('master?modul=rekening');

    } else {
        $rekening = $id ? $db->fetchOne("SELECT * FROM rekening_kas WHERE id=?", [$id]) : null;
        tampilView($id ? 'Edit Rekening' : 'Tambah Rekening', 'rekening_form', ['rekening' => $rekening]);
    }
}

// ============================================================
// SUMBER DANA
// ============================================================
function prosesSumberDana(Database $db, string $action, int $id): void
{
    if ($action === 'list') {
        $sumberDanas = $db->fetchAll("SELECT * FROM sumber_dana ORDER BY nama");
        tampilView('Sumber Dana', 'sumber_dana', ['sumberDanas' => $sumberDanas]);

    } elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();
        $nama = SecurityHelper::sanitizeString($_POST['nama'] ?? '');
        if (empty($nama)) { setFlash('danger', 'Nama wajib diisi.'); redirect('master?modul=sumber&action=form'); }

        if ($id) {
            $db->execute("UPDATE sumber_dana SET nama=?,deskripsi=? WHERE id=?",
                [$nama, SecurityHelper::sanitizeString($_POST['deskripsi'] ?? ''), $id]);
            setFlash('success', 'Sumber dana diperbarui.');
        } else {
            $db->insert("INSERT INTO sumber_dana (nama,deskripsi) VALUES (?,?)",
                [$nama, SecurityHelper::sanitizeString($_POST['deskripsi'] ?? '')]);
            setFlash('success', 'Sumber dana ditambahkan.');
        }
        redirect('master?modul=sumber');

    } elseif ($action === 'hapus') {
        $db->execute("DELETE FROM sumber_dana WHERE id=?", [$id]);
        setFlash('success', 'Sumber dana dihapus.');
        redirect('master?modul=sumber');

    } else {
        $sumber = $id ? $db->fetchOne("SELECT * FROM sumber_dana WHERE id=?", [$id]) : null;
        tampilView($id ? 'Edit Sumber Dana' : 'Tambah Sumber Dana', 'sumber_form', ['sumber' => $sumber]);
    }
}

// ============================================================
// UNIT USAHA
// ============================================================
function prosesUnitUsaha(Database $db, string $action, int $id): void
{
    if ($action === 'list') {
        $unitUsahas = $db->fetchAll("SELECT * FROM unit_usaha ORDER BY nama");
        tampilView('Unit Usaha', 'unit_usaha', ['unitUsahas' => $unitUsahas]);

    } elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();
        $nama = SecurityHelper::sanitizeString($_POST['nama'] ?? '');
        if (empty($nama)) { setFlash('danger', 'Nama wajib diisi.'); redirect('master?modul=unit&action=form'); }

        if ($id) {
            $db->execute("UPDATE unit_usaha SET nama=?,kode=?,deskripsi=?,penanggung=? WHERE id=?",
                [$nama, SecurityHelper::sanitizeString($_POST['kode'] ?? ''),
                 SecurityHelper::sanitizeString($_POST['deskripsi'] ?? ''),
                 SecurityHelper::sanitizeString($_POST['penanggung'] ?? ''), $id]);
        } else {
            $db->insert("INSERT INTO unit_usaha (nama,kode,deskripsi,penanggung) VALUES (?,?,?,?)",
                [$nama, SecurityHelper::sanitizeString($_POST['kode'] ?? ''),
                 SecurityHelper::sanitizeString($_POST['deskripsi'] ?? ''),
                 SecurityHelper::sanitizeString($_POST['penanggung'] ?? '')]);
        }
        setFlash('success', 'Unit usaha berhasil disimpan.');
        redirect('master?modul=unit');

    } elseif ($action === 'hapus') {
        $db->execute("DELETE FROM unit_usaha WHERE id=?", [$id]);
        setFlash('success', 'Unit usaha dihapus.');
        redirect('master?modul=unit');

    } else {
        $unit = $id ? $db->fetchOne("SELECT * FROM unit_usaha WHERE id=?", [$id]) : null;
        tampilView($id ? 'Edit Unit Usaha' : 'Tambah Unit Usaha', 'unit_form', ['unit' => $unit]);
    }
}

// ============================================================
// PENGATURAN SISTEM
// ============================================================
function prosesPengaturan(Database $db, string $action): void
{
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();
        requireRole('admin');

        $settings = [
            'saldo_minimum_warning' => SecurityHelper::sanitizeDecimal($_POST['saldo_minimum_warning'] ?? '5000000'),
            'nominal_besar_warning' => SecurityHelper::sanitizeDecimal($_POST['nominal_besar_warning'] ?? '10000000'),
            'session_timeout'       => (int)($_POST['session_timeout'] ?? 3600),
            'nama_aplikasi'         => SecurityHelper::sanitizeString($_POST['nama_aplikasi'] ?? ''),
        ];

        foreach ($settings as $kunci => $nilai) {
            $db->execute(
                "INSERT INTO pengaturan (kunci, nilai) VALUES (?,?)
                 ON DUPLICATE KEY UPDATE nilai=?",
                [$kunci, $nilai, $nilai]
            );
        }

        AuditHelper::log('edit', 'pengaturan', null, null, $settings, 'Pengaturan sistem diperbarui');
        setFlash('success', 'Pengaturan sistem berhasil disimpan.');
        redirect('master?modul=pengaturan');
    }

    $pengaturanList = $db->fetchAll("SELECT * FROM pengaturan ORDER BY kunci");
    $pengaturan     = array_column($pengaturanList, 'nilai', 'kunci');

    tampilView('Pengaturan Sistem', 'pengaturan', ['pengaturan' => $pengaturan]);
}

// ============================================================
// HELPER: Render View
// ============================================================
function tampilView(string $judul, string $viewName, array $vars = []): void
{
    extract($vars);
    $modul       = $GLOBALS['modul'] ?? 'kategori';
    $pageTitle   = $judul;
    // Sorot menu sidebar yang sesuai (Rekening & kas / Kategori transaksi)
    $activePage  = in_array($modul, ['rekening', 'kategori'], true) ? $modul : 'master';
    $breadcrumbs = [
        ['label' => 'Master Data', 'url' => 'master'],
        ['label' => $judul,        'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';

    $viewFile = BASE_PATH . '/views/master/' . $viewName . '.php';
    if (file_exists($viewFile)) {
        require_once $viewFile;
    } else {
        // Fallback: tampilkan pesan placeholder
        echo '<div class="alert alert-info">
                <i class="bi bi-wrench me-2"></i>
                Halaman <strong>' . e($judul) . '</strong> sedang dalam pengembangan.
              </div>';
    }

    require_once BASE_PATH . '/views/layouts/footer.php';
}
