<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer — SiKUAN</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f7fa; min-height: 100vh;
               font-family: 'Segoe UI', sans-serif; padding: 30px 0; }
        .installer-card { max-width: 680px; margin: 0 auto; background: white;
                          border-radius: 20px; overflow: hidden;
                          box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .inst-header { background: #f5f7fa;
                       color: white; padding: 28px 32px; }
        .inst-body { padding: 32px; }
        .check-item { display: flex; align-items: center; gap: 12px;
                      padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .check-item:last-child { border-bottom: none; }
        .check-icon { width: 32px; height: 32px; border-radius: 50%; display: flex;
                      align-items: center; justify-content: center; flex-shrink: 0; }
        .check-ok   { background: #e8f5ee; color: #28a745; }
        .check-fail { background: #fff5f5; color: #dc3545; }
        .check-warn { background: #fff8e1; color: #fd7e14; }
    </style>
</head>
<body>
<div class="container">
<div class="installer-card">

    <!-- Header -->
    <div class="inst-header">
        <div class="d-flex align-items-center gap-3">
            <div style="font-size:2.5rem;">🏦</div>
            <div>
                <h4 class="fw-bold mb-1">SiKUAN Installer</h4>
                <div style="opacity:.8;font-size:.85rem;">Sistem Informasi Keuangan Koperasi v2.0</div>
            </div>
        </div>
    </div>

    <div class="inst-body">
        <?php
        // Instalasi hanya bisa berjalan sekali
        $lockFile = __DIR__ . '/.installed'; // berkas kunci ditulis di folder installer/ (lihat langkah selesai)
        if (file_exists($lockFile)) {
            echo '<div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Sistem sudah terinstal. Hapus file <code>installer/.installed</code> jika ingin menginstal ulang.
                  </div>
                  <a href="../" class="btn btn-success">Buka Aplikasi</a>';
            exit;
        }

        // ── Langkah 1: Pemeriksaan Prasyarat ──
        $checks = [];

        // PHP versi
        $phpOk   = version_compare(PHP_VERSION, '8.0.0', '>=');
        $checks[] = ['label' => 'PHP ' . PHP_VERSION, 'ok' => $phpOk,
                     'msg' => $phpOk ? 'Versi PHP memenuhi syarat (≥ 8.0)' : 'Dibutuhkan PHP 8.0 atau lebih baru'];

        // Ekstensi wajib
        $extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'fileinfo', 'gd'];
        foreach ($extensions as $ext) {
            $loaded   = extension_loaded($ext);
            $checks[] = ['label' => "ext-{$ext}", 'ok' => $loaded,
                         'msg' => $loaded ? 'Tersedia' : "Ekstensi {$ext} tidak ditemukan"];
        }

        // Folder writable
        $writables = ['uploads', 'logs', 'database', 'reports'];
        $appRoot   = dirname(__DIR__);
        foreach ($writables as $dir) {
            $path   = $appRoot . '/' . $dir;
            $ok     = is_writable($path);
            $checks[] = ['label' => "Folder /{$dir}", 'ok' => $ok,
                         'msg' => $ok ? 'Dapat ditulis' : "Folder {$dir} tidak dapat ditulis (chmod 755)"];
        }

        // mod_rewrite
        $rewrite  = function_exists('apache_get_modules')
                    ? in_array('mod_rewrite', apache_get_modules())
                    : true; // Asumsikan aktif jika tidak bisa dicek
        $checks[] = ['label' => 'mod_rewrite', 'ok' => $rewrite,
                     'msg' => $rewrite ? 'Aktif' : 'mod_rewrite Apache belum aktif'];

        $allOk = !in_array(false, array_column($checks, 'ok'));
        ?>

        <!-- Progress Steps -->
        <?php
        $step = (int)($_GET['step'] ?? 1);
        $steps = ['Pemeriksaan', 'Konfigurasi Database', 'Import Database', 'Selesai'];
        ?>
        <div class="d-flex gap-1 mb-4">
            <?php foreach ($steps as $i => $s): ?>
            <div class="flex-fill text-center">
                <div class="rounded-pill py-1 px-2 small fw-semibold
                    <?= $step === $i+1 ? 'bg-success text-white' : ($step > $i+1 ? 'bg-success-subtle text-success' : 'bg-light text-muted') ?>">
                    <?= $i+1 ?>. <?= $s ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if ($step === 1): ?>
        <!-- ── STEP 1: Pemeriksaan Sistem ── -->
        <h5 class="fw-bold mb-3"><i class="bi bi-clipboard2-check me-2"></i>Pemeriksaan Prasyarat</h5>

        <?php foreach ($checks as $c): ?>
        <div class="check-item">
            <div class="check-icon <?= $c['ok'] ? 'check-ok' : 'check-fail' ?>">
                <i class="bi bi-<?= $c['ok'] ? 'check-lg' : 'x-lg' ?>"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold small"><?= htmlspecialchars($c['label']) ?></div>
                <div class="text-muted" style="font-size:.8rem;"><?= htmlspecialchars($c['msg']) ?></div>
            </div>
        </div>
        <?php endforeach; ?>

        <div class="mt-4">
            <?php if ($allOk): ?>
            <a href="?step=2" class="btn btn-success w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Lanjutkan ke Konfigurasi Database
            </a>
            <?php else: ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Beberapa prasyarat belum terpenuhi. Perbaiki masalah di atas sebelum melanjutkan.
            </div>
            <button class="btn btn-warning w-100" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-2"></i>Periksa Ulang
            </button>
            <?php endif; ?>
        </div>

        <?php elseif ($step === 2): ?>
        <!-- ── STEP 2: Konfigurasi Database ── -->
        <h5 class="fw-bold mb-3"><i class="bi bi-database-gear me-2"></i>Konfigurasi Database</h5>

        <?php
        // Proses form konfigurasi
        $dbError = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dbHost = $_POST['db_host'] ?? 'localhost';
            $dbPort = $_POST['db_port'] ?? '3306';
            $dbName = $_POST['db_name'] ?? 'db_koperasi';
            $dbUser = $_POST['db_user'] ?? 'root';
            $dbPass = $_POST['db_pass'] ?? '';

            // Test koneksi
            try {
                $testPdo = new PDO(
                    "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4",
                    $dbUser, $dbPass,
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]
                );

                // Simpan ke file config sementara di session
                session_start();
                $_SESSION['installer_db'] = compact('dbHost','dbPort','dbName','dbUser','dbPass');
                header('Location: ?step=3');
                exit;
            } catch (PDOException $e) {
                $dbError = 'Koneksi gagal: ' . htmlspecialchars($e->getMessage());
            }
        }
        ?>

        <?php if ($dbError): ?>
        <div class="alert alert-danger"><?= $dbError ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Host Database</label>
                    <input type="text" name="db_host" class="form-control" value="localhost" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Port</label>
                    <input type="text" name="db_port" class="form-control" value="3306" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Nama Database</label>
                    <input type="text" name="db_name" class="form-control" value="db_koperasi" required>
                    <div class="form-text">Di hosting bersama, buat database lebih dulu lewat panel hosting. Di XAMPP, database dibuat otomatis bila belum ada.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Username</label>
                    <input type="text" name="db_user" class="form-control" value="root" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Password</label>
                    <input type="password" name="db_pass" class="form-control" placeholder="Kosong jika tidak ada">
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <a href="?step=1" class="btn btn-outline-secondary">Kembali</a>
                <button type="submit" class="btn btn-success flex-fill">
                    <i class="bi bi-plug-fill me-2"></i>Test &amp; Lanjutkan
                </button>
            </div>
        </form>

        <?php elseif ($step === 3): ?>
        <!-- ── STEP 3: Import Database ── -->
        <?php
        session_start();
        $dbCfg = $_SESSION['installer_db'] ?? null;
        if (!$dbCfg) { header('Location: ?step=2'); exit; }

        $importError = '';
        $perluKonfirmasi = [];
        $importDone  = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $pdo = new PDO(
                    "mysql:host={$dbCfg['dbHost']};port={$dbCfg['dbPort']};charset=utf8mb4",
                    $dbCfg['dbUser'], $dbCfg['dbPass'],
                    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
                );

                // Pilih database. Hosting bersama (mis. InfinityFree) tidak mengizinkan
                // CREATE DATABASE, jadi buat hanya bila database belum ada.
                @set_time_limit(180);
                $dbNameQ = '`' . str_replace('`', '``', $dbCfg['dbName']) . '`';
                try {
                    $pdo->exec("USE {$dbNameQ}");
                } catch (PDOException $e) {
                    try {
                        $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbNameQ} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
                        $pdo->exec("USE {$dbNameQ}");
                    } catch (PDOException $e2) {
                        throw new RuntimeException(
                            "Database \"{$dbCfg['dbName']}\" belum ada, dan akun database ini tidak diizinkan membuatnya. "
                            . "Buat database tersebut lewat panel hosting (menu MySQL Databases), lalu klik Coba Lagi. "
                            . "Pesan server: " . $e2->getMessage()
                        );
                    }
                }

                // Tabel SiKUAN yang sudah ada (mis. sisa impor yang terhenti di tengah)
                $tabelSiKUAN = ['notifikasi', 'audit_trail', 'kwitansi', 'approval_pengeluaran',
                    'transaksi_pengeluaran', 'transaksi_pemasukan', 'counter_nomor', 'pengaturan',
                    'unit_usaha', 'sumber_dana', 'kategori_transaksi', 'rekening_kas', 'anggota',
                    'pengurus', 'users', 'roles', 'profil_koperasi'];
                $adaTabel = array_values(array_intersect(
                    $tabelSiKUAN,
                    $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN)
                ));
                if ($adaTabel) {
                    if (empty($_POST['kosongkan'])) {
                        $perluKonfirmasi = $adaTabel;
                        throw new RuntimeException(
                            'Database ini sudah berisi ' . count($adaTabel) . ' tabel SiKUAN, kemungkinan sisa impor sebelumnya: '
                            . implode(', ', $adaTabel) . '. Centang pilihan di bawah untuk menghapus tabel-tabel itu dan mengimpor ulang.'
                        );
                    }
                    // Hanya tabel SiKUAN yang dihapus; tabel lain di database ini tidak disentuh
                    $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
                    foreach ($adaTabel as $t) {
                        $pdo->exec('DROP TABLE IF EXISTS `' . $t . '`');
                    }
                    $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
                }

                // Jalankan SQL schema
                $sqlFile = dirname(__DIR__) . '/database/koperasi.sql';
                if (!file_exists($sqlFile)) throw new RuntimeException('File koperasi.sql tidak ditemukan.');

                $sql = file_get_contents($sqlFile);
                // Abaikan CREATE DATABASE / USE di berkas SQL agar tabel masuk ke database pilihan
                $sql = preg_replace('/^\s*CREATE\s+DATABASE\b[^;]*;/im', '', $sql);
                $sql = preg_replace('/^\s*USE\s+[^;]*;/im', '', $sql);

                // Jalankan per perintah agar perintah yang gagal bisa disebut dengan jelas
                // (exec() sekaligus hanya melaporkan error perintah pertama)
                $perintah = [];
                $buf = ''; $kutip = null; $len = strlen($sql);
                for ($i = 0; $i < $len; $i++) {
                    $c = $sql[$i];
                    if ($kutip === null && $c === '-' && substr($sql, $i, 3) === '-- ') {
                        $j = strpos($sql, "\n", $i); $i = $j === false ? $len : $j; continue;
                    }
                    if ($kutip !== null) {
                        $buf .= $c;
                        if ($c === '\\') { $buf .= $sql[++$i] ?? ''; continue; }
                        if ($c === $kutip) $kutip = null;
                        continue;
                    }
                    if ($c === "'" || $c === '"' || $c === '`') { $kutip = $c; $buf .= $c; continue; }
                    if ($c === ';') { if (trim($buf) !== '') $perintah[] = trim($buf); $buf = ''; continue; }
                    $buf .= $c;
                }
                if (trim($buf) !== '') $perintah[] = trim($buf);

                foreach ($perintah as $n => $q) {
                    if (preg_match('/^(START\s+TRANSACTION|COMMIT|SET\s+AUTOCOMMIT)\b/i', $q)) continue;
                    try {
                        $pdo->exec($q);
                    } catch (PDOException $e) {
                        throw new RuntimeException(
                            'Impor berhenti di perintah ke-' . ($n + 1) . ' dari ' . count($perintah)
                            . ' (' . substr(preg_replace('/\s+/', ' ', $q), 0, 70) . '…). Pesan server: ' . $e->getMessage()
                        );
                    }
                }

                // Tulis config.php dari template config.example.php (atau config.php yang sudah ada)
                $configPath   = dirname(__DIR__) . '/config/config.php';
                $templatePath = file_exists($configPath) ? $configPath : dirname(__DIR__) . '/config/config.example.php';
                $configContent = file_get_contents($templatePath);

                // Nilai ditulis sebagai literal PHP yang di-escape, aman untuk tanda kutip di password
                $setDefine = function (string $name, string $value) use (&$configContent): void {
                    $configContent = preg_replace_callback(
                        "/define\\(\\s*'" . $name . "'\\s*,\\s*'(?:[^'\\\\]|\\\\.)*'\\s*\\)/",
                        fn() => "define('" . $name . "', " . var_export($value, true) . ")",
                        $configContent, 1
                    );
                };
                $setDefine('DB_HOST', $dbCfg['dbHost']);
                $setDefine('DB_PORT', (string)$dbCfg['dbPort']);
                $setDefine('DB_NAME', $dbCfg['dbName']);
                $setDefine('DB_USER', $dbCfg['dbUser']);
                $setDefine('DB_PASS', $dbCfg['dbPass']);

                // APP_URL dideteksi dari alamat installer (mis. https://koperasi.infinityfree.io)
                $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $appUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost')
                        . rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/installer/index.php'))), '/');
                $setDefine('APP_URL', $appUrl);

                file_put_contents($configPath, $configContent);

                // Buat lock file agar installer tidak bisa dijalankan ulang
                file_put_contents(dirname(__FILE__) . '/.installed', date('Y-m-d H:i:s'));

                $importDone = true;
            } catch (Throwable $e) {
                $importError = $e->getMessage();
            }
        }
        ?>
        <h5 class="fw-bold mb-3"><i class="bi bi-database-fill-up me-2"></i>Import Database</h5>

        <?php if ($importError): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($importError) ?></div>
        <form method="POST">
            <?php if (!empty($perluKonfirmasi)): ?>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="kosongkan" value="1" id="kosongkan">
                <label class="form-check-label" for="kosongkan">
                    Hapus <?= count($perluKonfirmasi) ?> tabel SiKUAN yang sudah ada lalu impor ulang
                    (tabel lain di database ini tidak disentuh)
                </label>
            </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-warning w-100">Coba Lagi</button>
        </form>
        <?php elseif ($importDone): ?>
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill me-2"></i>
            Database berhasil diimport dan konfigurasi telah diperbarui!
        </div>
        <a href="?step=4" class="btn btn-success w-100">Lanjutkan</a>
        <?php else: ?>
        <p class="text-muted small">
            File <code>database/koperasi.sql</code> akan diimport ke database
            <strong><?= htmlspecialchars($dbCfg['dbName']) ?></strong> di host
            <strong><?= htmlspecialchars($dbCfg['dbHost']) ?></strong>.
        </p>
        <form method="POST">
            <button type="submit" class="btn btn-success w-100">
                <i class="bi bi-cloud-upload-fill me-2"></i>Import Database Sekarang
            </button>
        </form>
        <?php endif; ?>

        <?php elseif ($step === 4): ?>
        <!-- ── STEP 4: Selesai ── -->
        <div class="text-center py-4">
            <div style="font-size:5rem;">🎉</div>
            <h4 class="fw-bold mt-3">Instalasi Selesai!</h4>
            <p class="text-muted">SiKUAN berhasil diinstal dan siap digunakan.</p>

            <div class="card bg-success-subtle border-success text-start p-3 mb-4">
                <strong class="d-block mb-2"><i class="bi bi-person-badge me-2"></i>Akun Default</strong>
                <div class="row row-cols-2 g-1 small font-monospace">
                    <div>admin / Admin@123</div><div>ketua / Admin@123</div>
                    <div>sekretaris / Admin@123</div><div>bendahara / Admin@123</div>
                    <div>kasir / Admin@123</div>
                </div>
                <div class="mt-2 text-danger small fw-semibold">
                    ⚠ Segera ganti password setelah login pertama!
                </div>
            </div>

            <a href="../" class="btn btn-success btn-lg w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Aplikasi
            </a>
        </div>
        <?php endif; ?>

    </div><!-- /.inst-body -->
</div>
</div><!-- /.container -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
