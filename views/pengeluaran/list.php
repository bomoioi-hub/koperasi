<?php
/**
 * View: Daftar Transaksi Pengeluaran
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Transaksi pengeluaran</h1>
        <p class="page-sub">
            Daftar seluruh pengeluaran koperasi dengan alur approval multi-level.
        </p>
    </div>
    <?php if (hasRole(['admin', 'kasir'])): ?>
    <a href="<?= url('pengeluaran?action=form') ?>" class="btn btn-danger">
        <i class="bi bi-plus-lg me-1"></i>Ajukan pengeluaran
    </a>
    <?php endif; ?>
</div>

<?php showFlash(); ?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('pengeluaran') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Dari</label>
                    <input type="date" name="dari" class="form-control form-control-sm"
                           value="<?= e($filter['tanggal_dari']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sampai</label>
                    <input type="date" name="sampai" class="form-control form-control-sm"
                           value="<?= e($filter['tanggal_sampai']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua</option>
                        <?php foreach ($kategoris as $k): ?>
                        <option value="<?= $k['id'] ?>" <?= $filter['id_kategori'] == $k['id'] ? 'selected' : '' ?>>
                            <?= e($k['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <?php
                        $statusList = ['Draft','Menunggu Bendahara','Menunggu Sekretaris',
                                       'Menunggu Ketua','Disetujui','Batal','Selesai'];
                        foreach ($statusList as $s):
                        ?>
                        <option value="<?= $s ?>" <?= $filter['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Pencarian</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="No / tujuan..."
                           value="<?= e($filter['search']) ?>">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Status -->
<?php
$byStatus = array_count_values(array_column($daftarPengeluaran, 'status'));
?>
<div class="row g-2 mb-4">
    <?php
    $statusRingkas = [
        'Draft'               => ['color' => 'secondary', 'icon' => 'pencil'],
        'Menunggu Bendahara'  => ['color' => 'warning',   'icon' => 'hourglass'],
        'Menunggu Sekretaris' => ['color' => 'warning',   'icon' => 'hourglass'],
        'Menunggu Ketua'      => ['color' => 'warning',   'icon' => 'hourglass'],
        'Disetujui'           => ['color' => 'success',   'icon' => 'check-circle'],
        'Batal'               => ['color' => 'danger',    'icon' => 'x-circle'],
    ];
    foreach ($statusRingkas as $st => $info):
        $jml = $byStatus[$st] ?? 0;
        if ($jml === 0) continue;
    ?>
    <div class="col-auto">
        <div class="badge bg-<?= $info['color'] ?>-subtle text-<?= $info['color'] ?>-emphasis
                    border border-<?= $info['color'] ?> py-2 px-3 rounded-pill">
            <i class="bi bi-<?= $info['icon'] ?> me-1"></i>
            <?= $st ?>: <strong><?= $jml ?></strong>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Tabel Pengeluaran -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>Data Pengeluaran (<?= count($daftarPengeluaran) ?>)</span>
        <span class="fw-bold text-danger small">
            Total: <?= rupiahFormat((float)$totalNominal) ?>
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover dt-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Tujuan pembayaran</th>
                        <th>Kategori</th>
                        <th class="text-end">Nominal</th>
                        <th>Status approval</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarPengeluaran)): ?>
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada data pengeluaran.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($daftarPengeluaran as $i => $t): ?>
                <tr>
                    <td class="text-muted small"><?= $i + 1 ?></td>
                    <td>
                        <a href="<?= url('pengeluaran?action=detail&id=' . $t['id']) ?>"
                           class="badge bg-light text-dark border text-decoration-none font-monospace small">
                            <?= e($t['no_pengeluaran']) ?>
                        </a>
                    </td>
                    <td class="small"><?= tanggalIndonesia($t['tanggal']) ?></td>
                    <td class="small fw-semibold"><?= e(truncate($t['tujuan'], 40)) ?></td>
                    <td class="small"><?= e($t['nama_kategori']) ?></td>
                    <td class="text-end fw-bold text-danger small">
                        <?= rupiahFormat((float)$t['nominal']) ?>
                    </td>
                    <td><?= statusBadge($t['status']) ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('pengeluaran?action=detail&id=' . $t['id']) ?>"
                               class="btn btn-outline-primary" title="Detail &amp; Approval">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if ($t['status'] === 'Draft' && hasRole(['admin','kasir'])): ?>
                            <!-- Form ada di luar btn-group agar deretan tombol tetap menyatu -->
                            <button type="submit" form="ajukan-<?= (int)$t['id'] ?>"
                                    class="btn btn-outline-warning" title="Ajukan ke Bendahara">
                                <i class="bi bi-send"></i>
                            </button>
                            <?php endif; ?>
                            <?php if (in_array($t['status'], ['Disetujui','Selesai'])): ?>
                            <a href="<?= url('kwitansi?action=cetak&no=' . urlencode($t['no_pengeluaran'])) ?>"
                               class="btn btn-outline-info" title="Cetak Kwitansi" target="_blank">
                                <i class="bi bi-receipt-cutoff"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php if ($t['status'] === 'Draft' && hasRole(['admin','kasir'])): ?>
                        <form id="ajukan-<?= (int)$t['id'] ?>" method="POST" class="d-none"
                              action="<?= url('pengeluaran?action=ajukan&id=' . $t['id']) ?>">
                            <?= SecurityHelper::csrfField() ?>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
                <?php if (!empty($daftarPengeluaran)): ?>
                <tfoot>
                    <tr class="table-danger fw-bold">
                        <td colspan="5" class="text-end">Total</td>
                        <td class="text-end"><?= rupiahFormat((float)$totalNominal) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
