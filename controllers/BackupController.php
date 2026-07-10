<?php
/**
 * Controller Backup & Restore
 * Mengelola backup database ke file SQL dan restore dari file SQL.
 * Hanya dapat diakses oleh Administrator.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole('admin');

$action = $_GET['action'] ?? 'list';

// ============================================================
// HALAMAN UTAMA BACKUP
// ============================================================
if ($action === 'list') {
    // Daftar file backup yang tersedia
    $backupDir   = BASE_PATH . '/database/backups/';
    if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

    $files = glob($backupDir . '*.sql') ?: [];
    rsort($files); // Terbaru di atas

    $daftarBackup = array_map(function($f) {
        return [
            'nama'    => basename($f),
            'ukuran'  => filesize($f),
            'tanggal' => date('Y-m-d H:i:s', filemtime($f)),
        ];
    }, $files);

    $pageTitle   = 'Backup & Restore';
    $activePage  = 'backup';
    $breadcrumbs = [['label' => 'Backup & Restore', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/backup/index.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// BUAT BACKUP
// ============================================================
} elseif ($action === 'buat') {
    SecurityHelper::verifyCsrf();

    $backupDir = BASE_PATH . '/database/backups/';
    if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);

    $namaFile  = 'backup_koperasi_' . date('Ymd_His') . '.sql';
    $filePath  = $backupDir . $namaFile;

    // Tabel yang akan dibackup
    $tabelList = [
        'profil_koperasi', 'roles', 'users', 'pengurus', 'anggota',
        'rekening_kas', 'kategori_transaksi', 'sumber_dana', 'unit_usaha',
        'transaksi_pemasukan', 'transaksi_pengeluaran', 'approval_pengeluaran',
        'kwitansi', 'audit_trail', 'notifikasi', 'pengaturan', 'counter_nomor',
    ];

    $db     = Database::getInstance();
    $output = [];

    $output[] = "-- ============================================================";
    $output[] = "-- BACKUP DATABASE: " . DB_NAME;
    $output[] = "-- Dibuat: " . date('d F Y, H:i:s') . " WIB";
    $output[] = "-- Oleh: " . $_SESSION['user_nama'];
    $output[] = "-- Aplikasi: " . APP_NAME . " v" . APP_VERSION;
    $output[] = "-- ============================================================";
    $output[] = "";
    $output[] = "SET FOREIGN_KEY_CHECKS=0;";
    $output[] = "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';";
    $output[] = "SET NAMES utf8mb4;";
    $output[] = "";

    foreach ($tabelList as $tabel) {
        // Ambil struktur tabel
        $createRow = $db->fetchOne("SHOW CREATE TABLE `{$tabel}`");
        if (!$createRow) continue;

        $output[] = "-- ----------------------------------------------------------";
        $output[] = "-- Tabel: {$tabel}";
        $output[] = "-- ----------------------------------------------------------";
        $output[] = "DROP TABLE IF EXISTS `{$tabel}`;";
        $output[] = $createRow['Create Table'] . ";";
        $output[] = "";

        // Ambil data
        $rows = $db->fetchAll("SELECT * FROM `{$tabel}`");
        if (!empty($rows)) {
            $cols    = '`' . implode('`, `', array_keys($rows[0])) . '`';
            $output[] = "INSERT INTO `{$tabel}` ({$cols}) VALUES";

            $valueLines = [];
            foreach ($rows as $row) {
                $values = array_map(function($v) use ($db) {
                    if ($v === null) return 'NULL';
                    return "'" . addslashes((string)$v) . "'";
                }, array_values($row));
                $valueLines[] = '(' . implode(', ', $values) . ')';
            }
            $output[] = implode(",\n", $valueLines) . ';';
            $output[] = "";
        }
    }

    $output[] = "SET FOREIGN_KEY_CHECKS=1;";
    $output[] = "";
    $output[] = "-- End of backup --";

    $sqlContent = implode("\n", $output);

    if (file_put_contents($filePath, $sqlContent) !== false) {
        AuditHelper::log('backup', 'database', null, null, ['file' => $namaFile], "Backup database berhasil: {$namaFile}");
        setFlash('success', "Backup berhasil dibuat: <strong>{$namaFile}</strong>");
    } else {
        setFlash('danger', 'Gagal membuat file backup. Periksa permission folder database/backups/.');
    }

    redirect('backup');

// ============================================================
// DOWNLOAD FILE BACKUP
// ============================================================
} elseif ($action === 'download') {
    $namaFile  = SecurityHelper::sanitizeString($_GET['file'] ?? '');
    // Cegah path traversal
    $namaFile  = basename($namaFile);
    $filePath  = BASE_PATH . '/database/backups/' . $namaFile;

    if (!file_exists($filePath) || pathinfo($namaFile, PATHINFO_EXTENSION) !== 'sql') {
        setFlash('danger', 'File backup tidak ditemukan.');
        redirect('backup');
    }

    AuditHelper::log('download', 'backup', null, null, ['file' => $namaFile]);

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $namaFile . '"');
    header('Content-Length: ' . filesize($filePath));
    header('Cache-Control: no-cache');
    readfile($filePath);
    exit;

// ============================================================
// HAPUS FILE BACKUP
// ============================================================
} elseif ($action === 'hapus') {
    SecurityHelper::verifyCsrf();

    $namaFile = basename(SecurityHelper::sanitizeString($_GET['file'] ?? ''));
    $filePath = BASE_PATH . '/database/backups/' . $namaFile;

    if (file_exists($filePath) && pathinfo($namaFile, PATHINFO_EXTENSION) === 'sql') {
        unlink($filePath);
        AuditHelper::log('hapus', 'backup', null, null, ['file' => $namaFile]);
        setFlash('success', "File backup <strong>{$namaFile}</strong> berhasil dihapus.");
    } else {
        setFlash('danger', 'File tidak ditemukan atau format tidak valid.');
    }

    redirect('backup');

// ============================================================
// RESTORE DATABASE
// ============================================================
} elseif ($action === 'restore' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    SecurityHelper::verifyCsrf();

    // Restore bisa dari file upload atau file backup yang ada
    $sqlContent = '';

    if (!empty($_FILES['file_restore']['name'])) {
        // Dari upload
        $file = $_FILES['file_restore'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            setFlash('danger', 'Gagal mengunggah file.');
            redirect('backup');
        }
        if ($file['size'] > 50 * 1024 * 1024) { // maks 50MB
            setFlash('danger', 'Ukuran file terlalu besar (maks 50MB).');
            redirect('backup');
        }
        $sqlContent = file_get_contents($file['tmp_name']);
    } elseif (!empty($_POST['file_existing'])) {
        // Dari file backup yang ada
        $namaFile   = basename(SecurityHelper::sanitizeString($_POST['file_existing']));
        $filePath   = BASE_PATH . '/database/backups/' . $namaFile;
        if (!file_exists($filePath)) {
            setFlash('danger', 'File backup tidak ditemukan.');
            redirect('backup');
        }
        $sqlContent = file_get_contents($filePath);
    } else {
        setFlash('danger', 'Tidak ada file yang dipilih untuk restore.');
        redirect('backup');
    }

    if (empty($sqlContent)) {
        setFlash('danger', 'File SQL kosong atau tidak dapat dibaca.');
        redirect('backup');
    }

    // Jalankan SQL restore menggunakan PDO
    $db  = Database::getInstance();
    $pdo = $db->getPDO();

    try {
        // Pisah query berdasarkan titik koma di luar string
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $pdo->exec($sqlContent);
        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');

        AuditHelper::log('restore', 'database', null, null, null, 'Restore database berhasil');
        setFlash('success', 'Database berhasil dipulihkan dari file backup.');
    } catch (PDOException $e) {
        error_log('[BackupController Restore] ' . $e->getMessage());
        setFlash('danger', 'Restore gagal: ' . e($e->getMessage()));
    }

    redirect('backup');

} else {
    redirect('backup');
}
