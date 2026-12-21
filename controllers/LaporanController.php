<?php
/**
 * Controller Laporan Keuangan
 * Menghasilkan laporan harian, bulanan, tahunan, arus kas, dan buku besar.
 * Export ke PDF (DomPDF) dan Excel (PhpSpreadsheet).
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();

$db      = Database::getInstance();
// Jenis laporan dari ?tipe=... atau dari URL bersih laporan/<jenis>.
// PATH_INFO kosong bila URL dialihkan lewat .htaccess, jadi pakai segmen router.
$segment = $_GET['tipe'] ?? ($segments[1] ?? ($_SERVER['PATH_INFO'] ?? '')) ?: (isAnggota() ? 'bulanan' : 'harian');
$segment = trim($segment, '/');

// Ambil profil koperasi (dipakai semua laporan)
$profil = $db->fetchOne("SELECT * FROM profil_koperasi LIMIT 1");

// ============================================================
// LAPORAN HARIAN
// ============================================================
if ($segment === 'harian' || empty($segment)) {
    $tanggal = $_GET['tanggal'] ?? date('Y-m-d');
    if (!SecurityHelper::validateDate($tanggal)) $tanggal = date('Y-m-d');

    $pemasukan = $db->fetchAll(
        "SELECT tp.*, k.nama AS nama_kategori, a.nama AS nama_anggota, u.nama AS nama_user
         FROM transaksi_pemasukan tp
         LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
         LEFT JOIN anggota a ON tp.id_anggota = a.id
         LEFT JOIN users u ON tp.id_user = u.id
         WHERE tp.tanggal = ? AND tp.status = 'Dikonfirmasi'
         ORDER BY tp.created_at",
        [$tanggal]
    );

    $pengeluaran = $db->fetchAll(
        "SELECT tp.*, k.nama AS nama_kategori, u.nama AS nama_user
         FROM transaksi_pengeluaran tp
         LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
         LEFT JOIN users u ON tp.id_user = u.id
         WHERE tp.tanggal = ? AND tp.status IN ('Disetujui','Selesai')
         ORDER BY tp.created_at",
        [$tanggal]
    );

    $totalMasuk  = array_sum(array_column($pemasukan,  'nominal'));
    $totalKeluar = array_sum(array_column($pengeluaran, 'nominal'));
    $saldoAkhir  = $db->fetchOne("SELECT COALESCE(SUM(saldo_sekarang),0) AS total FROM rekening_kas WHERE status=1")['total'];

    $pageTitle   = 'Laporan Harian — ' . tanggalIndonesia($tanggal);
    $activePage  = 'laporan';
    $breadcrumbs = [
        ['label' => 'Laporan', 'url' => 'laporan/harian'],
        ['label' => 'Harian',  'url' => ''],
    ];
    $tipeLaporan = 'harian';

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/laporan/harian.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// LAPORAN BULANAN
// ============================================================
} elseif ($segment === 'bulanan') {
    $bulan = $_GET['bulan'] ?? date('Y-m');
    if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) $bulan = date('Y-m');

    [$tahun, $bln] = explode('-', $bulan);

    // Pemasukan per kategori bulan ini
    $pemasukanPerKategori = $db->fetchAll(
        "SELECT k.nama, k.kode, SUM(tp.nominal) AS total, COUNT(*) AS jumlah
         FROM transaksi_pemasukan tp
         JOIN kategori_transaksi k ON tp.id_kategori = k.id
         WHERE DATE_FORMAT(tp.tanggal,'%Y-%m')=? AND tp.status='Dikonfirmasi'
         GROUP BY k.id ORDER BY total DESC",
        [$bulan]
    );

    // Pengeluaran per kategori bulan ini
    $pengeluaranPerKategori = $db->fetchAll(
        "SELECT k.nama, k.kode, SUM(tp.nominal) AS total, COUNT(*) AS jumlah
         FROM transaksi_pengeluaran tp
         JOIN kategori_transaksi k ON tp.id_kategori = k.id
         WHERE DATE_FORMAT(tp.tanggal,'%Y-%m')=? AND tp.status IN ('Disetujui','Selesai')
         GROUP BY k.id ORDER BY total DESC",
        [$bulan]
    );

    // Data harian dalam bulan (untuk grafik)
    $hariDalamBulan = cal_days_in_month(CAL_GREGORIAN, (int)$bln, (int)$tahun);
    $dataHarian     = [];
    for ($h = 1; $h <= $hariDalamBulan; $h++) {
        $tgl = sprintf('%04d-%02d-%02d', $tahun, $bln, $h);
        $masuk = $db->fetchOne(
            "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pemasukan
             WHERE tanggal=? AND status='Dikonfirmasi'", [$tgl]
        )['total'];
        $keluar = $db->fetchOne(
            "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pengeluaran
             WHERE tanggal=? AND status IN ('Disetujui','Selesai')", [$tgl]
        )['total'];
        $dataHarian[] = ['hari' => $h, 'tanggal' => $tgl, 'masuk' => (float)$masuk, 'keluar' => (float)$keluar];
    }

    $totalMasuk  = array_sum(array_column($pemasukanPerKategori,  'total'));
    $totalKeluar = array_sum(array_column($pengeluaranPerKategori,'total'));

    $pageTitle   = 'Laporan Bulanan — ' . namaBulan((int)$bln) . ' ' . (int)$tahun;
    $activePage  = 'laporan';
    $breadcrumbs = [
        ['label' => 'Laporan', 'url' => 'laporan/bulanan'],
        ['label' => 'Bulanan', 'url' => ''],
    ];
    $tipeLaporan  = 'bulanan';
    $chartHarian  = json_encode($dataHarian);

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/laporan/bulanan.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// LAPORAN ARUS KAS
// ============================================================
} elseif ($segment === 'arus-kas') {
    $dari   = $_GET['dari']   ?? date('Y-m-01');
    $sampai = $_GET['sampai'] ?? date('Y-m-d');

    if (!SecurityHelper::validateDate($dari))   $dari   = date('Y-m-01');
    if (!SecurityHelper::validateDate($sampai)) $sampai = date('Y-m-d');

    // Saldo awal (sebelum periode)
    $saldoAwal = $db->fetchOne(
        "SELECT
            COALESCE((SELECT SUM(nominal) FROM transaksi_pemasukan  WHERE tanggal < ? AND status='Dikonfirmasi'),0) -
            COALESCE((SELECT SUM(nominal) FROM transaksi_pengeluaran WHERE tanggal < ? AND status IN ('Disetujui','Selesai')),0) +
            (SELECT COALESCE(SUM(saldo_awal),0) FROM rekening_kas WHERE status=1)
         AS saldo",
        [$dari, $dari]
    )['saldo'];

    // Semua transaksi dalam periode, urutkan per tanggal
    $arusKas = $db->fetchAll(
        "SELECT 'Pemasukan' AS jenis, no_transaksi AS nomor, tanggal, nominal,
                (SELECT nama FROM kategori_transaksi WHERE id=id_kategori) AS kategori,
                keterangan
         FROM transaksi_pemasukan
         WHERE tanggal BETWEEN ? AND ? AND status='Dikonfirmasi'

         UNION ALL

         SELECT 'Pengeluaran' AS jenis, no_pengeluaran AS nomor, tanggal, nominal,
                (SELECT nama FROM kategori_transaksi WHERE id=id_kategori) AS kategori,
                tujuan AS keterangan
         FROM transaksi_pengeluaran
         WHERE tanggal BETWEEN ? AND ? AND status IN ('Disetujui','Selesai')

         ORDER BY tanggal, nomor",
        [$dari, $sampai, $dari, $sampai]
    );

    // Hitung running balance
    $saldo = (float)$saldoAwal;
    foreach ($arusKas as &$baris) {
        if ($baris['jenis'] === 'Pemasukan') {
            $saldo += (float)$baris['nominal'];
        } else {
            $saldo -= (float)$baris['nominal'];
        }
        $baris['saldo_berjalan'] = $saldo;
    }
    unset($baris);

    $totalMasuk  = array_sum(array_map(fn($r) => $r['jenis']==='Pemasukan'  ? $r['nominal'] : 0, $arusKas));
    $totalKeluar = array_sum(array_map(fn($r) => $r['jenis']==='Pengeluaran'? $r['nominal'] : 0, $arusKas));
    $saldoAkhir  = (float)$saldoAwal + $totalMasuk - $totalKeluar;

    $pageTitle   = 'Laporan Arus Kas';
    $activePage  = 'laporan';
    $breadcrumbs = [
        ['label' => 'Laporan',   'url' => 'laporan/arus-kas'],
        ['label' => 'Arus Kas',  'url' => ''],
    ];
    $tipeLaporan = 'arus-kas';

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/laporan/arus_kas.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// LAPORAN TAHUNAN
// ============================================================
} elseif ($segment === 'tahunan') {
    $tahun = (int)($_GET['tahun'] ?? date('Y'));
    if ($tahun < 2000 || $tahun > 2100) $tahun = (int)date('Y');

    $rekapBulanan = [];
    for ($m = 1; $m <= 12; $m++) {
        $bulanKey = sprintf('%04d-%02d', $tahun, $m);
        $masuk    = $db->fetchOne(
            "SELECT COALESCE(SUM(nominal),0) AS t FROM transaksi_pemasukan
             WHERE DATE_FORMAT(tanggal,'%Y-%m')=? AND status='Dikonfirmasi'", [$bulanKey]
        )['t'];
        $keluar   = $db->fetchOne(
            "SELECT COALESCE(SUM(nominal),0) AS t FROM transaksi_pengeluaran
             WHERE DATE_FORMAT(tanggal,'%Y-%m')=? AND status IN ('Disetujui','Selesai')", [$bulanKey]
        )['t'];
        $rekapBulanan[] = [
            'bulan'   => $m,
            'label'   => namaBulan((int)$m),
            'masuk'   => (float)$masuk,
            'keluar'  => (float)$keluar,
            'surplus' => (float)$masuk - (float)$keluar,
        ];
    }

    $totalMasuk  = array_sum(array_column($rekapBulanan, 'masuk'));
    $totalKeluar = array_sum(array_column($rekapBulanan, 'keluar'));
    $chartTahunan = json_encode($rekapBulanan);

    $pageTitle   = "Laporan Tahunan {$tahun}";
    $activePage  = 'laporan';
    $breadcrumbs = [
        ['label' => 'Laporan', 'url' => 'laporan/tahunan'],
        ['label' => 'Tahunan', 'url' => ''],
    ];
    $tipeLaporan = 'tahunan';

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/laporan/tahunan.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// LAPORAN BUKU BESAR
// ============================================================
} elseif ($segment === 'buku-besar') {
    $dari       = $_GET['dari']         ?? date('Y-m-01');
    $sampai     = $_GET['sampai']       ?? date('Y-m-d');
    $idRekening = SecurityHelper::sanitizeInt($_GET['id_rekening'] ?? '');

    if (!SecurityHelper::validateDate($dari))   $dari   = date('Y-m-01');
    if (!SecurityHelper::validateDate($sampai)) $sampai = date('Y-m-d');

    $rekenings = $db->fetchAll("SELECT * FROM rekening_kas WHERE status=1 ORDER BY jenis, nama_rekening");

    // Tentukan rekening yang akan ditampilkan
    $rekeningFilter = $idRekening
        ? array_filter($rekenings, fn($r) => (int)$r['id'] === $idRekening)
        : $rekenings;

    $dataPerRekening = [];

    foreach ($rekeningFilter as $rek) {
        // Hitung saldo awal rekening sebelum periode
        $saldoAwalMasuk = $db->fetchOne(
            "SELECT COALESCE(SUM(nominal),0) AS t FROM transaksi_pemasukan
             WHERE id_rekening=? AND tanggal < ? AND status='Dikonfirmasi'",
            [$rek['id'], $dari]
        )['t'];

        $saldoAwalKeluar = $db->fetchOne(
            "SELECT COALESCE(SUM(nominal),0) AS t FROM transaksi_pengeluaran
             WHERE id_rekening=? AND tanggal < ? AND status IN ('Disetujui','Selesai')",
            [$rek['id'], $dari]
        )['t'];

        $saldoAwal = (float)$rek['saldo_awal'] + (float)$saldoAwalMasuk - (float)$saldoAwalKeluar;

        // Ambil semua transaksi dalam periode untuk rekening ini
        $transaksi = $db->fetchAll(
            "SELECT 'Pemasukan' AS jenis, no_transaksi AS nomor, tanggal, nominal,
                    keterangan
             FROM transaksi_pemasukan
             WHERE id_rekening=? AND tanggal BETWEEN ? AND ? AND status='Dikonfirmasi'

             UNION ALL

             SELECT 'Pengeluaran' AS jenis, no_pengeluaran AS nomor, tanggal, nominal,
                    tujuan AS keterangan
             FROM transaksi_pengeluaran
             WHERE id_rekening=? AND tanggal BETWEEN ? AND ? AND status IN ('Disetujui','Selesai')

             ORDER BY tanggal, nomor",
            [$rek['id'], $dari, $sampai, $rek['id'], $dari, $sampai]
        );

        // Hitung running balance
        $saldo      = $saldoAwal;
        $totalMasuk = 0;
        $totalKeluar= 0;

        foreach ($transaksi as &$baris) {
            if ($baris['jenis'] === 'Pemasukan') {
                $saldo      += (float)$baris['nominal'];
                $totalMasuk += (float)$baris['nominal'];
            } else {
                $saldo       -= (float)$baris['nominal'];
                $totalKeluar += (float)$baris['nominal'];
            }
            $baris['saldo_berjalan'] = $saldo;
        }
        unset($baris);

        $dataPerRekening[$rek['nama_rekening']] = [
            'saldo_awal'   => $saldoAwal,
            'transaksi'    => $transaksi,
            'total_masuk'  => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'saldo_akhir'  => $saldo,
        ];
    }

    $pageTitle   = 'Laporan Buku Besar';
    $activePage  = 'laporan';
    $breadcrumbs = [
        ['label' => 'Laporan',     'url' => 'laporan/buku-besar'],
        ['label' => 'Buku Besar',  'url' => ''],
    ];
    $tipeLaporan = 'buku-besar';

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/laporan/buku_besar.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

} else {
    redirect('laporan/harian');
}
