<?php
/**
 * Controller Dashboard
 * Menampilkan ringkasan statistik keuangan, grafik, dan aktivitas terbaru.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();

$transaksiModel = new TransaksiModel();
$db             = Database::getInstance();

// Ambil ringkasan statistik
$summary = $transaksiModel->getSummary();

// Aktivitas terbaru (10 entri audit trail terakhir)
$aktivitasTerbaru = $db->fetchAll(
    "SELECT at.*, u.nama AS nama_user, u.foto AS foto_user, r.nama_role
     FROM audit_trail at
     LEFT JOIN users u ON at.id_user = u.id
     LEFT JOIN roles r ON u.id_role = r.id
     ORDER BY at.created_at DESC
     LIMIT 10"
);

// Daftar pengeluaran yang menunggu approval (sesuai role pengguna)
$roleUser       = $_SESSION['user_role'];
$statusWaiting  = match($roleUser) {
    'bendahara'  => 'Menunggu Bendahara',
    'sekretaris' => 'Menunggu Sekretaris',
    'ketua'      => 'Menunggu Ketua',
    default      => null
};

$menungguApproval = [];
if ($statusWaiting) {
    $menungguApproval = $db->fetchAll(
        "SELECT tp.*, k.nama AS nama_kategori, u.nama AS nama_user
         FROM transaksi_pengeluaran tp
         LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
         LEFT JOIN users u ON tp.id_user = u.id
         WHERE tp.status = ?
         ORDER BY tp.created_at ASC
         LIMIT 5",
        [$statusWaiting]
    );
}

// Data profil koperasi untuk heading
$profil = $db->fetchOne("SELECT * FROM profil_koperasi LIMIT 1");

// Data rekening untuk kartu saldo per rekening
$rekenings = $db->fetchAll("SELECT * FROM rekening_kas WHERE status = 1 ORDER BY jenis, nama_rekening");

// Siapkan data grafik bulanan 12 bulan terakhir untuk Chart.js
$bulanLabels     = [];
$dataPemasukan   = [];
$dataPengeluaran = [];

for ($i = 11; $i >= 0; $i--) {
    // Mulai dari tanggal 1 agar tanggal 29–31 tidak melompati bulan
    $tsMinus   = strtotime(date('Y-m-01') . " -{$i} months");
    $bulanKey  = date('Y-m', $tsMinus);
    $bulanNama = namaBulan((int)date('n', $tsMinus), true) . ' ' . date('y', $tsMinus);
    $bulanLabels[] = $bulanNama;

    // Total pemasukan bulan ini
    $masuk = $db->fetchOne(
        "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pemasukan
         WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? AND status = 'Dikonfirmasi'",
        [$bulanKey]
    );
    $dataPemasukan[] = (float)($masuk['total'] ?? 0);

    // Total pengeluaran bulan ini
    $keluar = $db->fetchOne(
        "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pengeluaran
         WHERE DATE_FORMAT(tanggal,'%Y-%m') = ? AND status IN ('Disetujui','Selesai')",
        [$bulanKey]
    );
    $dataPengeluaran[] = (float)($keluar['total'] ?? 0);
}

// Total pemasukan & pengeluaran tahun ini
$tahunIni = date('Y');
$totalMasukTahun = $db->fetchOne(
    "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pemasukan
     WHERE YEAR(tanggal) = ? AND status = 'Dikonfirmasi'",
    [$tahunIni]
)['total'];

$totalKeluarTahun = $db->fetchOne(
    "SELECT COALESCE(SUM(nominal),0) AS total FROM transaksi_pengeluaran
     WHERE YEAR(tanggal) = ? AND status IN ('Disetujui','Selesai')",
    [$tahunIni]
)['total'];

// 5 transaksi pemasukan terakhir
$transaksiTerbaru = $db->fetchAll(
    "SELECT tp.no_transaksi, tp.tanggal, tp.nominal, tp.status,
            k.nama AS nama_kategori, a.nama AS nama_anggota
     FROM transaksi_pemasukan tp
     LEFT JOIN kategori_transaksi k ON tp.id_kategori = k.id
     LEFT JOIN anggota a ON tp.id_anggota = a.id
     ORDER BY tp.created_at DESC
     LIMIT 5"
);

// Variabel layout
$pageTitle  = 'Dashboard';
$activePage = 'dashboard';
$breadcrumbs = [['label' => 'Dashboard', 'url' => '']];

// Siapkan data JS sebagai JSON
$chartData = json_encode([
    'labels'     => $bulanLabels,
    'pemasukan'  => $dataPemasukan,
    'pengeluaran'=> $dataPengeluaran,
]);

require_once BASE_PATH . '/views/layouts/header.php';
require_once BASE_PATH . '/views/dashboard/index.php';
require_once BASE_PATH . '/views/layouts/footer.php';
