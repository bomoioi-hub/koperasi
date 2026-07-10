<?php
/**
 * View Dashboard
 * Menampilkan statistik ringkasan keuangan, grafik bulanan,
 * notifikasi approval, dan aktivitas terbaru.
 */
?>

<!-- ============================================================
     HEADING HALAMAN
     ============================================================ -->
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-speedometer2 me-2 text-success"></i>Dashboard
        </h4>
        <p class="text-muted mb-0 small">
            Selamat datang, <strong><?= e($_SESSION['user_nama']) ?></strong>
            — <?= tanggalIndonesia(date('Y-m-d')) ?>
        </p>
    </div>
    <a href="<?= url('laporan/harian') ?>" class="btn btn-sm btn-outline-primary">
        <i class="bi bi-file-earmark-text me-1"></i>Laporan Harian
    </a>
</div>

<?php showFlash(); ?>

<!-- ============================================================
     KARTU STATISTIK UTAMA
     ============================================================ -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-saldo h-100">
            <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
            <div class="stat-value"><?= rupiahFormat((float)$summary['total_saldo']) ?></div>
            <div class="stat-label">Total Saldo Aktif</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-pemasukan h-100">
            <div class="stat-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
            <div class="stat-value"><?= rupiahFormat((float)$summary['total_pemasukan_bulan']) ?></div>
            <div class="stat-label">Pemasukan Bulan Ini</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-pengeluaran h-100">
            <div class="stat-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
            <div class="stat-value"><?= rupiahFormat((float)$summary['total_pengeluaran_bulan']) ?></div>
            <div class="stat-label">Pengeluaran Bulan Ini</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-anggota h-100">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value"><?= number_format((int)$summary['total_anggota']) ?></div>
            <div class="stat-label">Total Anggota Aktif</div>
        </div>
    </div>
</div>

<!-- ============================================================
     STATISTIK SEKUNDER (Hari Ini & Menunggu Approval)
     ============================================================ -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="fs-1 fw-bold text-primary"><?= (int)$summary['transaksi_hari_ini'] ?></div>
                <div class="text-muted small">Transaksi Hari Ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <div class="fs-1 fw-bold text-warning"><?= (int)$summary['menunggu_approval'] ?></div>
                <div class="text-muted small">Menunggu Approval</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center py-4">
                <?php
                $selisih = (float)$totalMasukTahun - (float)$totalKeluarTahun;
                $warna   = $selisih >= 0 ? 'success' : 'danger';
                ?>
                <div class="fs-1 fw-bold text-<?= $warna ?>"><?= rupiahFormat(abs($selisih)) ?></div>
                <div class="text-muted small">Surplus/Defisit Tahun <?= date('Y') ?></div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     GRAFIK KEUANGAN BULANAN
     ============================================================ -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Grafik Keuangan 12 Bulan Terakhir</span>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-secondary active" id="btnBarChart">Bar</button>
                    <button type="button" class="btn btn-outline-secondary" id="btnLineChart">Line</button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="grafikBulanan" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart-fill me-2 text-success"></i>Proporsi Tahun <?= date('Y') ?>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <canvas id="grafikProporsi" style="max-height:200px;"></canvas>
                <div class="d-flex gap-3 mt-3 flex-wrap justify-content-center">
                    <div class="text-center">
                        <div class="badge bg-success mb-1">Pemasukan</div>
                        <div class="small fw-semibold"><?= rupiahFormat((float)$totalMasukTahun) ?></div>
                    </div>
                    <div class="text-center">
                        <div class="badge bg-danger mb-1">Pengeluaran</div>
                        <div class="small fw-semibold"><?= rupiahFormat((float)$totalKeluarTahun) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     NOTIFIKASI APPROVAL & TRANSAKSI TERBARU
     ============================================================ -->
<div class="row g-3 mb-4">
    <!-- Menunggu Approval (sesuai role) -->
    <?php if (!empty($menungguApproval)): ?>
    <div class="col-lg-6">
        <div class="card border-warning h-100">
            <div class="card-header bg-warning bg-opacity-10">
                <i class="bi bi-hourglass-split me-2 text-warning"></i>
                <strong>Menunggu Persetujuan Anda</strong>
                <span class="badge bg-warning text-dark ms-2"><?= count($menungguApproval) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($menungguApproval as $ap): ?>
                    <div class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-semibold small"><?= e($ap['no_pengeluaran']) ?></div>
                                <div class="text-muted" style="font-size:.8rem;">
                                    <?= e($ap['tujuan']) ?> &bull; <?= e($ap['nama_kategori']) ?>
                                </div>
                                <div class="text-muted" style="font-size:.78rem;">
                                    Diajukan: <?= e($ap['nama_user']) ?> &bull; <?= tanggalIndonesia($ap['tanggal']) ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-danger small">
                                    <?= rupiahFormat((float)$ap['nominal']) ?>
                                </div>
                                <a href="<?= url('pengeluaran/detail/' . $ap['id']) ?>"
                                   class="btn btn-xs btn-warning mt-1" style="font-size:.75rem;padding:2px 8px;">
                                    <i class="bi bi-eye-fill"></i> Review
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if ((int)$summary['menunggu_approval'] > 5): ?>
            <div class="card-footer text-center">
                <a href="<?= url('pengeluaran?status=' . urlencode($statusWaiting)) ?>" class="small">
                    Lihat semua (<?= (int)$summary['menunggu_approval'] ?> transaksi)
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Rekening & Saldo -->
    <div class="col-lg-<?= !empty($menungguApproval) ? '6' : '12' ?>">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-wallet-fill me-2 text-success"></i>Saldo per Rekening
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Rekening</th>
                                <th>Jenis</th>
                                <th class="text-end">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rekenings as $rek): ?>
                        <tr>
                            <td class="fw-semibold small"><?= e($rek['nama_rekening']) ?></td>
                            <td>
                                <span class="badge bg-<?= $rek['jenis'] === 'Kas' ? 'success' : 'primary' ?>-subtle
                                      text-<?= $rek['jenis'] === 'Kas' ? 'success' : 'primary' ?>-emphasis small">
                                    <?= e($rek['jenis']) ?>
                                </span>
                            </td>
                            <td class="text-end fw-semibold small">
                                <?= rupiahFormat((float)$rek['saldo_sekarang']) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-success">
                            <tr>
                                <td colspan="2" class="fw-bold small">TOTAL</td>
                                <td class="text-end fw-bold small">
                                    <?= rupiahFormat((float)$summary['total_saldo']) ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     TRANSAKSI PEMASUKAN TERBARU
     ============================================================ -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-arrow-down-circle me-2 text-success"></i>Pemasukan Terbaru</span>
                <a href="<?= url('pemasukan') ?>" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm mb-0 table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Kategori</th>
                                <th>Anggota</th>
                                <th class="text-end">Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($transaksiTerbaru)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi</td></tr>
                        <?php else: ?>
                        <?php foreach ($transaksiTerbaru as $t): ?>
                        <tr>
                            <td class="small">
                                <span class="badge bg-light text-dark border"><?= e($t['no_transaksi']) ?></span>
                                <div class="text-muted" style="font-size:.73rem;"><?= tanggalIndonesia($t['tanggal']) ?></div>
                            </td>
                            <td class="small"><?= e($t['nama_kategori']) ?></td>
                            <td class="small text-muted"><?= e($t['nama_anggota'] ?: '—') ?></td>
                            <td class="text-end fw-semibold small text-success">
                                <?= rupiahFormat((float)$t['nominal']) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Log Aktivitas -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru</span>
                <?php if (hasRole('admin')): ?>
                <a href="<?= url('audit') ?>" class="btn btn-sm btn-outline-secondary">Semua Log</a>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush" style="max-height:320px;overflow-y:auto;">
                    <?php foreach ($aktivitasTerbaru as $log): ?>
                    <div class="list-group-item px-3 py-2">
                        <div class="d-flex gap-2 align-items-start">
                            <div class="badge bg-<?= match($log['aksi']) {
                                'login','logout' => 'secondary',
                                'tambah'         => 'success',
                                'edit'           => 'warning',
                                'hapus'          => 'danger',
                                'cetak'          => 'info',
                                'approval'       => 'primary',
                                default          => 'light text-dark'
                            } ?> mt-1" style="font-size:.68rem;min-width:52px;text-align:center;">
                                <?= e(strtoupper($log['aksi'])) ?>
                            </div>
                            <div>
                                <div class="small fw-semibold"><?= e($log['nama_user'] ?? 'Sistem') ?></div>
                                <div class="text-muted" style="font-size:.78rem;">
                                    <?= e($log['modul']) ?>
                                    <?= $log['keterangan'] ? ' — ' . truncate($log['keterangan'], 40) : '' ?>
                                </div>
                                <div class="text-muted" style="font-size:.73rem;">
                                    <?= datetimeIndonesia($log['created_at']) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php if (empty($aktivitasTerbaru)): ?>
                    <div class="list-group-item text-center text-muted py-3 small">Belum ada aktivitas</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     SCRIPT GRAFIK CHART.JS
     ============================================================ -->
<?php
$inlineScript = <<<JS
(function () {
    const DATA = {$chartData};

    // ── Grafik Bar Bulanan ──
    const ctxBar  = document.getElementById('grafikBulanan').getContext('2d');
    let chartType = 'bar';

    const chartConfig = {
        type: chartType,
        data: {
            labels  : DATA.labels,
            datasets: [
                {
                    label          : 'Pemasukan',
                    data           : DATA.pemasukan,
                    backgroundColor: 'rgba(40,167,69,.75)',
                    borderColor    : '#28a745',
                    borderWidth    : 2,
                    borderRadius   : 6,
                    tension        : .4,
                    fill           : false,
                },
                {
                    label          : 'Pengeluaran',
                    data           : DATA.pengeluaran,
                    backgroundColor: 'rgba(220,53,69,.65)',
                    borderColor    : '#dc3545',
                    borderWidth    : 2,
                    borderRadius   : 6,
                    tension        : .4,
                    fill           : false,
                },
            ],
        },
        options: {
            responsive     : true,
            maintainAspectRatio: true,
            plugins: {
                legend   : { position: 'top', labels: { usePointStyle: true } },
                tooltip  : {
                    callbacks: {
                        label(ctx) {
                            return ' ' + ctx.dataset.label + ': Rp ' +
                                   parseInt(ctx.raw).toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: { ticks: { callback: v => 'Rp ' + parseInt(v).toLocaleString('id-ID') } }
            }
        }
    };

    const grafikBulanan = new Chart(ctxBar, chartConfig);

    // Toggle Bar ↔ Line
    document.getElementById('btnBarChart').addEventListener('click', function () {
        grafikBulanan.config.type = 'bar';
        grafikBulanan.update();
        this.classList.add('active');
        document.getElementById('btnLineChart').classList.remove('active');
    });
    document.getElementById('btnLineChart').addEventListener('click', function () {
        grafikBulanan.config.type = 'line';
        grafikBulanan.update();
        this.classList.add('active');
        document.getElementById('btnBarChart').classList.remove('active');
    });

    // ── Grafik Doughnut Proporsi ──
    const ctxPie = document.getElementById('grafikProporsi').getContext('2d');
    const totalM = DATA.pemasukan.reduce((a, b) => a + b, 0);
    const totalK = DATA.pengeluaran.reduce((a, b) => a + b, 0);

    new Chart(ctxPie, {
        type: 'doughnut',
        data: {
            labels  : ['Pemasukan', 'Pengeluaran'],
            datasets: [{
                data           : [totalM, totalK],
                backgroundColor: ['rgba(40,167,69,.8)', 'rgba(220,53,69,.8)'],
                borderWidth    : 2,
                hoverOffset    : 4,
            }],
        },
        options: {
            responsive          : true,
            maintainAspectRatio : true,
            plugins             : { legend: { display: false } },
            cutout              : '68%',
        }
    });
})();
JS;
?>
