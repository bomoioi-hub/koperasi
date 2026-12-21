<?php
/**
 * View: Laporan Tahunan
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Laporan tahunan</h1>
        <p class="page-sub">Rekapitulasi keuangan tahun <strong><?= $tahun ?></strong></p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
    </div>
</div>

<!-- Filter Tahun -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= url('laporan') ?>">
            <input type="hidden" name="tipe" value="tahunan">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Pilih tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                        <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="bi bi-search me-1"></i>Tampilkan
                    </button>
                </div>
                <div class="col-auto ms-auto">
                    <a href="<?= url('laporan?tipe=tahunan&tahun=' . ($tahun-1)) ?>"
                       class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-chevron-left"></i> <?= $tahun-1 ?>
                    </a>
                    <?php if ($tahun < date('Y')): ?>
                    <a href="<?= url('laporan?tipe=tahunan&tahun=' . ($tahun+1)) ?>"
                       class="btn btn-sm btn-outline-secondary">
                        <?= $tahun+1 ?> <i class="bi bi-chevron-right"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Tahun -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card stat-pemasukan">
            <div class="stat-label">Total pemasukan <?= $tahun ?></div>
            <div class="stat-value"><?= rupiahFormat((float)$totalMasuk) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-pengeluaran">
            <div class="stat-label">Total pengeluaran <?= $tahun ?></div>
            <div class="stat-value"><?= rupiahFormat((float)$totalKeluar) ?></div>
        </div>
    </div>
    <?php
    $surplusTahun = $totalMasuk - $totalKeluar;
    $bulanAktif   = count(array_filter($rekapBulanan, fn($r) => $r['masuk'] > 0 || $r['keluar'] > 0));
    ?>
    <div class="col-md-3">
        <div class="stat-card <?= $surplusTahun >= 0 ? 'stat-saldo' : 'stat-pengeluaran' ?>">
            <div class="stat-label"><?= $surplusTahun >= 0 ? 'Surplus' : 'Defisit' ?> tahun <?= $tahun ?></div>
            <div class="stat-value"><?= ($surplusTahun >= 0 ? '+' : '−') . rupiahFormat(abs((float)$surplusTahun)) ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card stat-anggota">
            <div class="stat-label">Bulan aktif transaksi</div>
            <div class="stat-value"><?= $bulanAktif ?>/12</div>
        </div>
    </div>
</div>

<!-- Grafik Tahunan -->
<div class="card mb-4">
    <div class="card-header">
        Grafik keuangan bulanan — tahun <?= $tahun ?>
    </div>
    <div class="card-body">
        <canvas id="grafikTahunan" height="90"></canvas>
    </div>
</div>

<!-- Tabel Rekap per Bulan -->
<div class="card">
    <div class="card-header">
        Rekap per bulan — tahun <?= $tahun ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th class="text-end text-success">Pemasukan</th>
                        <th class="text-end text-danger">Pengeluaran</th>
                        <th class="text-end">Surplus / defisit</th>
                        <th class="text-center" style="width:120px;">Perbandingan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $maxNominal = max(array_merge(
                    array_column($rekapBulanan, 'masuk'),
                    array_column($rekapBulanan, 'keluar')
                )) ?: 1;
                ?>
                <?php foreach ($rekapBulanan as $baris): ?>
                <?php $aktif = $baris['masuk'] > 0 || $baris['keluar'] > 0; ?>
                <tr class="<?= !$aktif ? 'text-muted opacity-50' : '' ?>">
                    <td class="small"><?= $baris['bulan'] ?></td>
                    <td class="fw-semibold"><?= $baris['label'] ?></td>
                    <td class="text-end small fw-semibold <?= $baris['masuk'] > 0 ? 'text-success' : 'text-muted' ?>">
                        <?= $baris['masuk'] > 0 ? rupiahFormat((float)$baris['masuk']) : '—' ?>
                    </td>
                    <td class="text-end small fw-semibold <?= $baris['keluar'] > 0 ? 'text-danger' : 'text-muted' ?>">
                        <?= $baris['keluar'] > 0 ? rupiahFormat((float)$baris['keluar']) : '—' ?>
                    </td>
                    <td class="text-end small fw-bold
                        <?= $baris['surplus'] > 0 ? 'text-primary' : ($baris['surplus'] < 0 ? 'text-danger' : 'text-muted') ?>">
                        <?php if ($aktif): ?>
                        <?= ($baris['surplus'] >= 0 ? '+' : '−') . rupiahFormat(abs((float)$baris['surplus'])) ?>
                        <?= $baris['surplus'] < 0 ? ' ▼' : ($baris['surplus'] > 0 ? ' ▲' : '') ?>
                        <?php else: ?>
                        —
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($aktif): ?>
                        <div class="d-flex gap-1 align-items-center justify-content-center">
                            <div class="bg-success rounded" title="Pemasukan"
                                 style="height:8px;width:<?= round($baris['masuk']/$maxNominal*48) ?>px;min-width:2px;"></div>
                            <div class="bg-danger rounded" title="Pengeluaran"
                                 style="height:8px;width:<?= round($baris['keluar']/$maxNominal*48) ?>px;min-width:2px;"></div>
                        </div>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot class="table-dark fw-bold">
                    <tr>
                        <td colspan="2" class="text-end">Total<?= $tahun ?></td>
                        <td class="text-end text-success"><?= rupiahFormat((float)$totalMasuk) ?></td>
                        <td class="text-end text-danger"><?= rupiahFormat((float)$totalKeluar) ?></td>
                        <td class="text-end <?= $surplusTahun >= 0 ? 'text-warning' : 'text-danger' ?>">
                            <?= ($surplusTahun >= 0 ? '+' : '−') . rupiahFormat(abs((float)$surplusTahun)) ?>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<JS
(function () {
    const warna = n => getComputedStyle(document.documentElement).getPropertyValue(n).trim();
    const DATA   = {$chartTahunan};
    const labels = DATA.map(d => d.label);
    const masuk  = DATA.map(d => d.masuk);
    const keluar = DATA.map(d => d.keluar);
    const surplus= DATA.map(d => d.surplus);

    new Chart(document.getElementById('grafikTahunan').getContext('2d'), {
        data: {
            labels,
            datasets: [
                {
                    type: 'bar',
                    label: 'Pemasukan',
                    data: masuk,
                    backgroundColor: warna('--accent'),
                    borderColor: warna('--accent'),
                    borderWidth: 1,
                    borderRadius: 5,
                    order: 2,
                },
                {
                    type: 'bar',
                    label: 'Pengeluaran',
                    data: keluar,
                    backgroundColor: warna('--viz-neutral'),
                    borderColor: warna('--viz-neutral'),
                    borderWidth: 1,
                    borderRadius: 5,
                    order: 2,
                },
                {
                    type: 'line',
                    label: 'Surplus/Defisit',
                    data: surplus,
                    borderColor: warna('--text-2'),
                    backgroundColor: 'transparent',
                    pointBackgroundColor: surplus.map(v => v >= 0 ? warna('--pos') : warna('--neg')),
                    pointRadius: 4,
                    tension: 0.3,
                    fill: true,
                    order: 1,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { position: 'top', align: 'end', labels: { usePointStyle: true, pointStyle: 'rectRounded', boxWidth: 8, boxHeight: 8 } },
                tooltip: {
                    callbacks: {
                        label: ctx => ' ' + ctx.dataset.label + ': Rp ' + parseInt(ctx.raw).toLocaleString('id-ID'),
                    },
                },
            },
            scales: {
                y: {
                    ticks: { callback: v => 'Rp ' + (parseInt(v)/1000000).toFixed(1) + ' Jt' },
                },
                x: { grid: { display: false } },
            },
        },
    });
})();
JS;
?>
<style>
@media print { .no-print{display:none!important;} @page{size:A4 landscape;margin:10mm;} }
</style>
