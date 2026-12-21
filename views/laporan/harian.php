<?php
/**
 * View: Laporan Harian
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Laporan harian</h1>
        <p class="page-sub"><?= tanggalIndonesia($tanggal) ?></p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
    </div>
</div>

<!-- Filter Tanggal -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= url('laporan') ?>">
            <input type="hidden" name="tipe" value="harian">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Pilih tanggal</label>
                    <input type="date" name="tanggal" class="form-control form-control-sm"
                           value="<?= e($tanggal) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search me-1"></i>Tampilkan
                    </button>
                </div>
                <!-- Navigasi tanggal -->
                <div class="col-auto ms-auto">
                    <a href="<?= url('laporan?tipe=harian&tanggal=' . date('Y-m-d', strtotime($tanggal . ' -1 day'))) ?>"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-chevron-left"></i> Kemarin
                    </a>
                    <a href="<?= url('laporan?tipe=harian&tanggal=' . date('Y-m-d')) ?>"
                       class="btn btn-sm btn-outline-primary">Hari ini</a>
                    <a href="<?= url('laporan?tipe=harian&tanggal=' . date('Y-m-d', strtotime($tanggal . ' +1 day'))) ?>"
                       class="btn btn-sm btn-outline-secondary">
                        Besok <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Kop Surat Cetak -->
<div class="d-none print-kop mb-4 pb-3 border-bottom text-center">
    <h5 class="fw-bold"><?= e($profil['nama_koperasi'] ?? '') ?></h5>
    <div class="small"><?= e($profil['alamat'] ?? '') ?></div>
    <h6 class="mt-3 fw-bold text-uppercase">LAPORAN HARIAN KEUANGAN</h6>
    <div class="small"><?= tanggalIndonesia($tanggal) ?></div>
</div>

<!-- Ringkasan Kartu -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card stat-pemasukan">
            <div class="stat-label">Total pemasukan (<?= count($pemasukan) ?> transaksi)</div>
            <div class="stat-value"><?= rupiahFormat($totalMasuk) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-pengeluaran">
            <div class="stat-label">Total pengeluaran (<?= count($pengeluaran) ?> transaksi)</div>
            <div class="stat-value"><?= rupiahFormat($totalKeluar) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-saldo">
            <div class="stat-label">Saldo akhir kas</div>
            <div class="stat-value"><?= rupiahFormat((float)$saldoAkhir) ?></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Tabel Pemasukan -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                Pemasukan — <?= count($pemasukan) ?> transaksi
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. transaksi</th>
                            <th>Kategori</th>
                            <th>Anggota</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pemasukan)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada pemasukan hari ini</td></tr>
                    <?php else: ?>
                    <?php foreach ($pemasukan as $t): ?>
                    <tr>
                        <td class="small font-monospace"><?= e($t['no_transaksi']) ?></td>
                        <td class="small"><?= e($t['nama_kategori']) ?></td>
                        <td class="small text-muted"><?= e($t['nama_anggota'] ?: '—') ?></td>
                        <td class="text-end small fw-semibold text-success">
                            <?= rupiahFormat((float)$t['nominal']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                    <tfoot class="table-success fw-bold">
                        <tr>
                            <td colspan="3">Total</td>
                            <td class="text-end"><?= rupiahFormat($totalMasuk) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Pengeluaran -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                Pengeluaran — <?= count($pengeluaran) ?> transaksi
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. pengeluaran</th>
                            <th>Kategori</th>
                            <th>Tujuan</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pengeluaran)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada pengeluaran hari ini</td></tr>
                    <?php else: ?>
                    <?php foreach ($pengeluaran as $t): ?>
                    <tr>
                        <td class="small font-monospace"><?= e($t['no_pengeluaran']) ?></td>
                        <td class="small"><?= e($t['nama_kategori']) ?></td>
                        <td class="small text-muted"><?= e(truncate($t['tujuan'], 30)) ?></td>
                        <td class="text-end small fw-semibold text-danger">
                            <?= rupiahFormat((float)$t['nominal']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                    <tfoot class="table-danger fw-bold">
                        <tr>
                            <td colspan="3">Total</td>
                            <td class="text-end"><?= rupiahFormat($totalKeluar) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Penutup -->
<div class="card mt-4 border-2">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td>Total Pemasukan</td>
                        <td class="text-end fw-semibold text-success"><?= rupiahFormat($totalMasuk) ?></td>
                    </tr>
                    <tr>
                        <td>Total Pengeluaran</td>
                        <td class="text-end fw-semibold text-danger">(<?= rupiahFormat($totalKeluar) ?>)</td>
                    </tr>
                    <tr class="border-top">
                        <td class="fw-bold">Surplus/defisit hari ini</td>
                        <?php $surplus = $totalMasuk - $totalKeluar; ?>
                        <td class="text-end fw-bold <?= $surplus >= 0 ? 'text-primary' : 'text-danger' ?>">
                            <?= rupiahFormat(abs($surplus)) ?>
                            <?= $surplus < 0 ? '(Defisit)' : '' ?>
                        </td>
                    </tr>
                    <tr class="table-secondary">
                        <td class="fw-bold">Saldo Kas Saat Ini</td>
                        <td class="text-end fw-bold"><?= rupiahFormat((float)$saldoAkhir) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    .print-kop { display: block !important; }
    @page { margin: 10mm; size: A4 portrait; }
}
</style>
