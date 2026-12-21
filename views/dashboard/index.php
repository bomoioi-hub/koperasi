<?php
/**
 * View Dashboard
 * Menampilkan statistik ringkasan keuangan, grafik arus kas bulanan,
 * antrean persetujuan, saldo per rekening, dan aktivitas terbaru.
 */

$bulanIndo = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$periodeBulan = $bulanIndo[(int)date('n')] . ' ' . date('Y');
$hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

// Surplus/defisit dengan tanda yang jelas (sebelumnya memakai abs())
$selisih   = (float)$totalMasukTahun - (float)$totalKeluarTahun;
$isSurplus = $selisih >= 0;

// Proporsi pemasukan : pengeluaran tahun berjalan
$totalArus  = max(1, (float)$totalMasukTahun + (float)$totalKeluarTahun);
$pctMasuk   = round((float)$totalMasukTahun / $totalArus * 100, 1);
$pctKeluar  = round(100 - $pctMasuk, 1);

/** Angka rupiah dengan "Rp" sebagai satuan kecil */
$rp = fn(float $v): string => '<span class="cur">Rp</span>' . rupiahFormat($v, false);

$aksiLabel = [
    'login' => 'Login', 'logout' => 'Logout', 'tambah' => 'Tambah', 'edit' => 'Edit',
    'hapus' => 'Hapus', 'cetak' => 'Cetak', 'approval' => 'Persetujuan',
];
$aksiWarna = [
    'tambah' => 'var(--pos)', 'hapus' => 'var(--neg)', 'edit' => 'var(--warn)',
    'approval' => 'var(--accent)',
];
?>

<!-- ============================================================
     KEPALA HALAMAN
     ============================================================ -->
<div class="page-head">
    <div>
        <h1 class="page-title">Ringkasan <?= e($periodeBulan) ?></h1>
        <p class="page-sub"><?= $hariIndo[(int)date('w')] ?>, <?= tanggalIndonesia(date('Y-m-d')) ?></p>
    </div>
    <a href="<?= url('laporan/harian') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-file-earmark-text"></i>Laporan harian
    </a>
</div>

<?php showFlash(); ?>

<!-- ============================================================
     KARTU STATISTIK UTAMA
     ============================================================ -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="stat-label">Saldo aktif</div>
            <div class="stat-value is-key"><?= $rp((float)$summary['total_saldo']) ?></div>
            <div class="stat-note"><?= count($rekenings) ?> rekening kas dan bank</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="stat-label">Pemasukan bulan ini</div>
            <div class="stat-value"><?= $rp((float)$summary['total_pemasukan_bulan']) ?></div>
            <div class="stat-note"><?= e($periodeBulan) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="stat-label">Pengeluaran bulan ini</div>
            <div class="stat-value"><?= $rp((float)$summary['total_pengeluaran_bulan']) ?></div>
            <div class="stat-note"><?= e($periodeBulan) ?></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="stat-label">Anggota aktif</div>
            <div class="stat-value"><?= number_format((int)$summary['total_anggota'], 0, ',', '.') ?></div>
            <div class="stat-note">Terdaftar di koperasi</div>
        </div>
    </div>
</div>

<!-- ============================================================
     STATISTIK SEKUNDER (Hari Ini, Menunggu Approval, Surplus/Defisit)
     ============================================================ -->
<div class="card mb-4">
    <div class="stat-strip">
        <div>
            <span class="label">Transaksi hari ini</span>
            <span class="value"><?= (int)$summary['transaksi_hari_ini'] ?></span>
        </div>
        <div>
            <span class="label">Menunggu persetujuan</span>
            <span class="value" style="<?= (int)$summary['menunggu_approval'] > 0 ? 'color:var(--warn)' : '' ?>">
                <?= (int)$summary['menunggu_approval'] ?>
            </span>
        </div>
        <div>
            <span class="label"><?= $isSurplus ? 'Surplus' : 'Defisit' ?> tahun <?= date('Y') ?></span>
            <span class="value" style="color:var(<?= $isSurplus ? '--pos' : '--neg' ?>)">
                <?= $isSurplus ? '+' : '−' ?><?= rupiahFormat(abs($selisih)) ?>
            </span>
        </div>
    </div>
</div>

<!-- ============================================================
     GRAFIK ARUS KAS & PROPORSI TAHUNAN
     ============================================================ -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
                <span>Arus kas 12 bulan terakhir</span>
                <div class="d-flex align-items-center gap-3">
                    <div class="legend">
                        <span><i style="background:var(--accent)"></i>Pemasukan</span>
                        <span><i style="background:var(--viz-neutral)"></i>Pengeluaran</span>
                    </div>
                    <div class="btn-group" role="group" aria-label="Jenis grafik">
                        <button type="button" class="btn btn-outline-secondary active" id="btnBarChart">Batang</button>
                        <button type="button" class="btn btn-outline-secondary" id="btnLineChart">Garis</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div style="position:relative;height:280px;">
                    <canvas id="grafikBulanan"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">Pemasukan dan pengeluaran <?= date('Y') ?></div>
            <div class="card-body d-flex flex-column justify-content-between gap-4">
                <div>
                    <div class="stat-label mb-2"><?= $isSurplus ? 'Surplus' : 'Defisit' ?> berjalan</div>
                    <div class="stat-value" style="color:var(<?= $isSurplus ? '--pos' : '--neg' ?>)">
                        <span class="cur" style="color:inherit;opacity:.7"><?= $isSurplus ? '+' : '−' ?>Rp</span><?= rupiahFormat(abs($selisih), false) ?>
                    </div>
                </div>

                <div class="share-bar" role="img"
                     aria-label="Pemasukan <?= $pctMasuk ?> persen, pengeluaran <?= $pctKeluar ?> persen">
                    <span style="width:<?= $pctMasuk ?>%;background:var(--accent)"></span>
                    <span style="width:<?= $pctKeluar ?>%;background:var(--viz-neutral)"></span>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="d-inline-flex align-items-center gap-2 small text-secondary">
                            <span class="status-dot" style="background:var(--accent)"></span>Pemasukan
                        </span>
                        <span class="num fw-medium"><?= rupiahFormat((float)$totalMasukTahun) ?>
                            <span class="text-muted small ms-1"><?= number_format($pctMasuk, 1, ',', '.') ?>%</span></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-baseline">
                        <span class="d-inline-flex align-items-center gap-2 small text-secondary">
                            <span class="status-dot" style="background:var(--viz-neutral)"></span>Pengeluaran
                        </span>
                        <span class="num fw-medium"><?= rupiahFormat((float)$totalKeluarTahun) ?>
                            <span class="text-muted small ms-1"><?= number_format($pctKeluar, 1, ',', '.') ?>%</span></span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-baseline pt-3" style="border-top:1px solid var(--line)">
                    <span class="small text-secondary">Rasio pengeluaran terhadap pemasukan</span>
                    <span class="num fw-medium"><?= (float)$totalMasukTahun > 0
                        ? number_format((float)$totalKeluarTahun / (float)$totalMasukTahun * 100, 1, ',', '.') . '%'
                        : '—' ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     ANTREAN PERSETUJUAN & SALDO PER REKENING
     ============================================================ -->
<div class="row g-3 mb-4">
    <?php if (!empty($menungguApproval)): ?>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="d-inline-flex align-items-center gap-2">
                    <span class="status-dot" style="background:var(--warn)"></span>
                    Menunggu persetujuan Anda
                </span>
                <span class="card-meta num"><?= count($menungguApproval) ?> pengajuan</span>
            </div>
            <div class="list-group list-group-flush">
                <?php foreach ($menungguApproval as $ap): ?>
                <a href="<?= url('pengeluaran/detail/' . $ap['id']) ?>"
                   class="list-group-item list-group-item-action px-4 py-3">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div class="min-w-0">
                            <div class="fw-medium text-truncate"><?= e($ap['tujuan']) ?></div>
                            <div class="small text-muted mt-1">
                                <span class="docno"><?= e($ap['no_pengeluaran']) ?></span>
                                · <?= e($ap['nama_kategori']) ?>
                            </div>
                            <div class="small text-muted">
                                Diajukan <?= e($ap['nama_user']) ?>, <?= tanggalIndonesia($ap['tanggal']) ?>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="num fw-medium"><?= rupiahFormat((float)$ap['nominal']) ?></div>
                            <div class="small mt-1" style="color:var(--accent-ink)">Tinjau <i class="bi bi-arrow-right"></i></div>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php if ((int)$summary['menunggu_approval'] > 5): ?>
            <div class="card-footer text-center">
                <a href="<?= url('pengeluaran?status=' . urlencode($statusWaiting)) ?>" class="small">
                    Lihat semua <?= (int)$summary['menunggu_approval'] ?> pengajuan
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="col-lg-<?= !empty($menungguApproval) ? '6' : '12' ?>">
        <div class="card h-100">
            <div class="card-header">Saldo per rekening</div>
            <?php $saldoTotal = max(1, (float)$summary['total_saldo']); ?>
            <div class="px-4 pt-3 pb-1">
                <div class="share-bar" role="img" aria-label="Sebaran saldo per rekening">
                    <?php foreach ($rekenings as $i => $rek):
                        $w = max(0, (float)$rek['saldo_sekarang']) / $saldoTotal * 100;
                        $op = max(.25, 1 - $i * .3); ?>
                    <span style="width:<?= round($w, 2) ?>%;background:var(--accent);opacity:<?= $op ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Rekening</th>
                            <th>Jenis</th>
                            <th class="text-end">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($rekenings as $i => $rek): ?>
                    <tr>
                        <td>
                            <span class="d-inline-flex align-items-center gap-2">
                                <span class="status-dot" style="background:var(--accent);opacity:<?= max(.25, 1 - $i * .3) ?>"></span>
                                <?= e($rek['nama_rekening']) ?>
                            </span>
                        </td>
                        <td class="text-secondary small"><?= e($rek['jenis']) ?></td>
                        <td class="text-end"><?= rupiahFormat((float)$rek['saldo_sekarang']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total</td>
                            <td class="text-end"><?= rupiahFormat((float)$summary['total_saldo']) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     PEMASUKAN TERBARU & AKTIVITAS
     ============================================================ -->
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Pemasukan terbaru</span>
                <a href="<?= url('pemasukan') ?>" class="btn btn-sm btn-outline-secondary">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0 table-hover">
                    <thead>
                        <tr>
                            <th>No. transaksi</th>
                            <th>Kategori</th>
                            <th>Anggota</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($transaksiTerbaru)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi</td></tr>
                    <?php else: ?>
                    <?php foreach ($transaksiTerbaru as $t): ?>
                    <tr>
                        <td>
                            <div class="docno"><?= e($t['no_transaksi']) ?></div>
                            <div class="text-muted" style="font-size:.75rem;"><?= tanggalIndonesia($t['tanggal']) ?></div>
                        </td>
                        <td><?= e($t['nama_kategori']) ?></td>
                        <td class="text-secondary"><?= e($t['nama_anggota'] ?: '—') ?></td>
                        <td class="text-end fw-medium"><?= rupiahFormat((float)$t['nominal']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Aktivitas terbaru</span>
                <?php if (hasRole('admin')): ?>
                <a href="<?= url('audit') ?>" class="btn btn-sm btn-outline-secondary">Semua log</a>
                <?php endif; ?>
            </div>
            <div class="list-group list-group-flush" style="max-height:340px;overflow-y:auto;">
                <?php foreach ($aktivitasTerbaru as $log): ?>
                <div class="list-group-item px-4 py-3">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="status-dot mt-2" style="background:<?= $aksiWarna[$log['aksi']] ?? 'var(--text-3)' ?>"></span>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between gap-2">
                                <span class="fw-medium text-truncate">
                                    <?= e($log['nama_user'] ?? 'Sistem') ?>
                                    <span class="text-secondary fw-normal">· <?= e($aksiLabel[$log['aksi']] ?? ucfirst($log['aksi'])) ?></span>
                                </span>
                                <span class="docno flex-shrink-0" style="color:var(--text-3)"><?= e(substr($log['created_at'], 11, 5)) ?></span>
                            </div>
                            <div class="small text-muted text-truncate">
                                <?= e($log['modul']) ?><?= $log['keterangan'] ? ' — ' . truncate($log['keterangan'], 48) : '' ?>
                            </div>
                            <div class="text-muted" style="font-size:.75rem;"><?= tanggalIndonesia(substr($log['created_at'], 0, 10)) ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($aktivitasTerbaru)): ?>
                <div class="list-group-item text-center text-muted py-4 small">Belum ada aktivitas</div>
                <?php endif; ?>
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
    const css  = n => getComputedStyle(document.documentElement).getPropertyValue(n).trim();
    const last = DATA.labels.length - 1;

    // Bulan berjalan memakai aksen penuh, bulan lain diredam
    const alpha = (hex, a) => {
        const h = hex.replace('#', '');
        if (h.length !== 6) return hex;
        const n = parseInt(h, 16);
        return 'rgba(' + (n >> 16) + ',' + ((n >> 8) & 255) + ',' + (n & 255) + ',' + a + ')';
    };
    const ringkas = v => {
        v = Number(v);
        if (Math.abs(v) >= 1e9) return 'Rp ' + (v / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' M';
        if (Math.abs(v) >= 1e6) return 'Rp ' + (v / 1e6).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' jt';
        return 'Rp ' + v.toLocaleString('id-ID');
    };

    function palette() {
        const acc = css('--accent'), neu = css('--viz-neutral');
        return {
            acc, neu,
            accBars: DATA.labels.map((_, i) => i === last ? acc : alpha(acc, .55)),
            neuBars: DATA.labels.map((_, i) => i === last ? neu : alpha(neu, .75)),
            grid: css('--line'), tick: css('--text-3'), mono: css('--font-mono') || 'monospace',
        };
    }

    function datasets(type, p) {
        const isLine = type === 'line';
        return [
            {
                label: 'Pemasukan', data: DATA.pemasukan,
                backgroundColor: isLine ? p.acc : p.accBars, borderColor: p.acc,
                borderWidth: isLine ? 2 : 0, borderRadius: 4, borderSkipped: false,
                pointRadius: isLine ? DATA.labels.map((_, i) => i === last ? 4 : 0) : 0,
                pointBackgroundColor: p.acc, tension: .35, fill: false,
                barPercentage: .7, categoryPercentage: .7,
            },
            {
                label: 'Pengeluaran', data: DATA.pengeluaran,
                backgroundColor: isLine ? p.neu : p.neuBars, borderColor: p.neu,
                borderWidth: isLine ? 2 : 0, borderRadius: 4, borderSkipped: false,
                pointRadius: isLine ? DATA.labels.map((_, i) => i === last ? 4 : 0) : 0,
                pointBackgroundColor: p.neu, tension: .35, fill: false,
                barPercentage: .7, categoryPercentage: .7,
            },
        ];
    }

    const ctx = document.getElementById('grafikBulanan').getContext('2d');
    let type  = 'bar';
    let p     = palette();

    const grafikBulanan = new Chart(ctx, {
        type,
        data: { labels: DATA.labels, datasets: datasets(type, p) },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 300 },
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    padding: 10, cornerRadius: 8, boxPadding: 4,
                    callbacks: {
                        label(c) { return ' ' + c.dataset.label + ': Rp ' + parseInt(c.raw).toLocaleString('id-ID'); },
                        footer(items) {
                            const d = items.reduce((s, it) => s + (it.datasetIndex === 0 ? it.raw : -it.raw), 0);
                            return 'Selisih: ' + (d >= 0 ? '+' : '−') + 'Rp ' + Math.abs(parseInt(d)).toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false }, border: { display: false },
                    ticks: { color: p.tick, font: { family: p.mono, size: 11 } }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: p.grid }, border: { display: false },
                    ticks: { color: p.tick, font: { family: p.mono, size: 11 }, maxTicksLimit: 5, callback: ringkas }
                }
            }
        }
    });

    function render(nextType) {
        type = nextType || type;
        p = palette();
        grafikBulanan.config.type = type;
        grafikBulanan.data.datasets = datasets(type, p);
        const s = grafikBulanan.options.scales;
        s.y.grid.color = p.grid; s.x.ticks.color = p.tick; s.y.ticks.color = p.tick;
        grafikBulanan.update();
    }

    // Ganti Batang ↔ Garis
    const btnBar = document.getElementById('btnBarChart');
    const btnLine = document.getElementById('btnLineChart');
    btnBar.addEventListener('click', function () {
        render('bar'); this.classList.add('active'); btnLine.classList.remove('active');
    });
    btnLine.addEventListener('click', function () {
        render('line'); this.classList.add('active'); btnBar.classList.remove('active');
    });

    // Warna grafik mengikuti tema terang/gelap
    new MutationObserver(() => render()).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
})();
JS;
?>
