<?php
/**
 * View: Laporan Bulanan
 */
$namaBulan = date('F Y', mktime(0,0,0,(int)explode('-',$bulan)[1],1,(int)explode('-',$bulan)[0]));
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-calendar-month-fill me-2 text-primary"></i>Laporan Bulanan
        </h4>
        <p class="text-muted mb-0 small"><?= $namaBulan ?></p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
    </div>
</div>

<!-- Filter Bulan -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= url('laporan') ?>">
            <input type="hidden" name="tipe" value="bulanan">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Pilih Bulan</label>
                    <input type="month" name="bulan" class="form-control form-control-sm"
                           value="<?= e($bulan) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-search me-1"></i>Tampilkan
                    </button>
                </div>
                <div class="col-auto ms-auto">
                    <?php
                    [$th,$bl] = explode('-', $bulan);
                    $prevBulan = date('Y-m', mktime(0,0,0,$bl-1,1,$th));
                    $nextBulan = date('Y-m', mktime(0,0,0,$bl+1,1,$th));
                    ?>
                    <a href="<?= url("laporan?tipe=bulanan&bulan={$prevBulan}") ?>"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    <a href="<?= url('laporan?tipe=bulanan&bulan=' . date('Y-m')) ?>"
                       class="btn btn-sm btn-outline-primary">Bulan Ini</a>
                    <a href="<?= url("laporan?tipe=bulanan&bulan={$nextBulan}") ?>"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card stat-pemasukan">
            <div class="stat-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
            <div class="stat-value"><?= rupiahFormat((float)$totalMasuk) ?></div>
            <div class="stat-label">Total Pemasukan <?= $namaBulan ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card stat-pengeluaran">
            <div class="stat-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
            <div class="stat-value"><?= rupiahFormat((float)$totalKeluar) ?></div>
            <div class="stat-label">Total Pengeluaran <?= $namaBulan ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <?php $surplus = $totalMasuk - $totalKeluar; ?>
        <div class="stat-card <?= $surplus >= 0 ? 'stat-saldo' : 'stat-pengeluaran' ?>">
            <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="stat-value"><?= rupiahFormat(abs((float)$surplus)) ?></div>
            <div class="stat-label"><?= $surplus >= 0 ? 'Surplus' : 'Defisit' ?> Bulan Ini</div>
        </div>
    </div>
</div>

<!-- Grafik Harian dalam Bulan -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-bar-chart-line me-2 text-primary"></i>
        Grafik Harian — <?= $namaBulan ?>
    </div>
    <div class="card-body">
        <canvas id="grafikHarian" height="80"></canvas>
    </div>
</div>

<!-- Rincian per Kategori -->
<div class="row g-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success text-white">
                <i class="bi bi-arrow-down-circle-fill me-2"></i>
                Pemasukan per Kategori
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pemasukanPerKategori)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pemasukan bulan ini</td></tr>
                    <?php else: ?>
                    <?php foreach ($pemasukanPerKategori as $k): ?>
                    <?php $pct = $totalMasuk > 0 ? round($k['total'] / $totalMasuk * 100, 1) : 0; ?>
                    <tr>
                        <td><span class="badge bg-success-subtle text-success-emphasis small"><?= e($k['kode']) ?></span></td>
                        <td class="small"><?= e($k['nama']) ?></td>
                        <td class="text-center small text-muted"><?= $k['jumlah'] ?>x</td>
                        <td class="text-end fw-semibold small text-success">
                            <?= rupiahFormat((float)$k['total']) ?>
                        </td>
                        <td class="text-end small">
                            <div class="d-flex align-items-center gap-1 justify-content-end">
                                <div class="progress flex-grow-1" style="height:4px;min-width:40px;">
                                    <div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                    <tfoot class="table-success fw-bold">
                        <tr>
                            <td colspan="3" class="text-end small">TOTAL</td>
                            <td class="text-end small"><?= rupiahFormat((float)$totalMasuk) ?></td>
                            <td class="text-end small">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-danger text-white">
                <i class="bi bi-arrow-up-circle-fill me-2"></i>
                Pengeluaran per Kategori
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Kategori</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-end">Total</th>
                            <th class="text-end">%</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($pengeluaranPerKategori)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada pengeluaran bulan ini</td></tr>
                    <?php else: ?>
                    <?php foreach ($pengeluaranPerKategori as $k): ?>
                    <?php $pct = $totalKeluar > 0 ? round($k['total'] / $totalKeluar * 100, 1) : 0; ?>
                    <tr>
                        <td><span class="badge bg-danger-subtle text-danger-emphasis small"><?= e($k['kode']) ?></span></td>
                        <td class="small"><?= e($k['nama']) ?></td>
                        <td class="text-center small text-muted"><?= $k['jumlah'] ?>x</td>
                        <td class="text-end fw-semibold small text-danger">
                            <?= rupiahFormat((float)$k['total']) ?>
                        </td>
                        <td class="text-end small">
                            <div class="d-flex align-items-center gap-1 justify-content-end">
                                <div class="progress flex-grow-1" style="height:4px;min-width:40px;">
                                    <div class="progress-bar bg-danger" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                    <tfoot class="table-danger fw-bold">
                        <tr>
                            <td colspan="3" class="text-end small">TOTAL</td>
                            <td class="text-end small"><?= rupiahFormat((float)$totalKeluar) ?></td>
                            <td class="text-end small">100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<JS
(function () {
    const DATA  = {$chartHarian};
    const labels = DATA.map(d => d.hari);
    const masuk  = DATA.map(d => d.masuk);
    const keluar = DATA.map(d => d.keluar);

    new Chart(document.getElementById('grafikHarian').getContext('2d'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Pemasukan',
                    data: masuk,
                    backgroundColor: 'rgba(40,167,69,.7)',
                    borderColor: '#28a745',
                    borderWidth: 1,
                    borderRadius: 4,
                },
                {
                    label: 'Pengeluaran',
                    data: keluar,
                    backgroundColor: 'rgba(220,53,69,.6)',
                    borderColor: '#dc3545',
                    borderWidth: 1,
                    borderRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true } },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.dataset.label + ': Rp ' + parseInt(ctx.raw).toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                y: { ticks: { callback: v => 'Rp ' + parseInt(v).toLocaleString('id-ID') } },
                x: { grid: { display: false } },
            },
        },
    });
})();
JS;
?>
<style>
@media print { .no-print { display: none !important; } @page { size: A4 landscape; } }
</style>
