<?php
/**
 * View: Master Data — Rekening & Kas
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-wallet-fill me-2 text-warning"></i>Rekening &amp; Kas
        </h4>
        <p class="text-muted mb-0 small">Kelola rekening kas dan bank koperasi.</p>
    </div>
    <a href="<?= url('master?modul=rekening&action=form') ?>" class="btn btn-warning">
        <i class="bi bi-plus-lg me-1"></i>Tambah Rekening
    </a>
</div>

<?php showFlash(); ?>

<!-- Navigasi Modul -->
<div class="card mb-4">
    <div class="card-body py-2">
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= url('master?modul=kategori') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-tags me-1"></i>Kategori
            </a>
            <a href="<?= url('master?modul=rekening') ?>" class="btn btn-sm btn-warning">
                <i class="bi bi-wallet2 me-1"></i>Rekening &amp; Kas
            </a>
            <a href="<?= url('master?modul=sumber') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-layers me-1"></i>Sumber Dana
            </a>
            <a href="<?= url('master?modul=unit') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-building me-1"></i>Unit Usaha
            </a>
            <?php if (hasRole('admin')): ?>
            <a href="<?= url('master?modul=pengaturan') ?>" class="btn btn-sm btn-outline-secondary ms-auto">
                <i class="bi bi-gear-fill me-1"></i>Pengaturan
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Kartu Total Saldo -->
<?php $totalSaldo = array_sum(array_column($rekenings, 'saldo_sekarang')); ?>
<div class="row g-3 mb-4">
    <?php foreach ($rekenings as $r): ?>
    <div class="col-md-4">
        <div class="card border-<?= $r['jenis'] === 'Kas' ? 'success' : 'primary' ?> h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <div class="small text-muted"><?= e($r['jenis']) ?></div>
                        <div class="fw-bold"><?= e($r['nama_rekening']) ?></div>
                        <?php if ($r['no_rekening']): ?>
                        <div class="small text-muted font-monospace"><?= e($r['no_rekening']) ?></div>
                        <?php endif; ?>
                    </div>
                    <i class="bi bi-<?= $r['jenis'] === 'Kas' ? 'cash-stack' : 'bank2' ?>
                       text-<?= $r['jenis'] === 'Kas' ? 'success' : 'primary' ?> fs-3 opacity-50"></i>
                </div>
                <div class="fs-5 fw-bold text-<?= $r['jenis'] === 'Kas' ? 'success' : 'primary' ?>">
                    <?= rupiahFormat((float)$r['saldo_sekarang']) ?>
                </div>
                <div class="small text-muted mt-1">
                    Saldo awal: <?= rupiahFormat((float)$r['saldo_awal']) ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty($rekenings)): ?>
    <div class="col-12">
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Belum ada rekening. Tambah rekening terlebih dahulu.
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Tabel Rekening -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>Daftar Rekening</span>
        <span class="fw-bold text-success">
            Total: <?= rupiahFormat((float)$totalSaldo) ?>
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Rekening</th>
                        <th>Jenis</th>
                        <th>Bank</th>
                        <th>No. Rekening</th>
                        <th>Atas Nama</th>
                        <th class="text-end">Saldo Awal</th>
                        <th class="text-end">Saldo Sekarang</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($rekenings as $r): ?>
                <tr class="<?= !$r['status'] ? 'opacity-50' : '' ?>">
                    <td class="fw-semibold"><?= e($r['nama_rekening']) ?></td>
                    <td>
                        <span class="badge bg-<?= $r['jenis'] === 'Kas' ? 'success' : 'primary' ?>-subtle
                              text-<?= $r['jenis'] === 'Kas' ? 'success' : 'primary' ?>-emphasis">
                            <?= e($r['jenis']) ?>
                        </span>
                    </td>
                    <td class="small text-muted"><?= e($r['nama_bank'] ?: '—') ?></td>
                    <td class="small font-monospace"><?= e($r['no_rekening'] ?: '—') ?></td>
                    <td class="small"><?= e($r['atas_nama'] ?: '—') ?></td>
                    <td class="text-end small"><?= rupiahFormat((float)$r['saldo_awal']) ?></td>
                    <td class="text-end fw-bold
                        <?= (float)$r['saldo_sekarang'] >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= rupiahFormat((float)$r['saldo_sekarang']) ?>
                    </td>
                    <td><?= statusBadge($r['status'] ? 'Aktif' : 'Tidak Aktif') ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('master?modul=rekening&action=form&id=' . $r['id']) ?>"
                               class="btn btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <a href="<?= url('master?modul=rekening&action=hapus&id=' . $r['id']) ?>"
                               class="btn btn-outline-danger"
                               data-confirm-delete="<?= e($r['nama_rekening']) ?>"
                               title="Hapus">
                                <i class="bi bi-trash3-fill"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
                <?php if (!empty($rekenings)): ?>
                <tfoot class="table-warning fw-bold">
                    <tr>
                        <td colspan="6" class="text-end">TOTAL SALDO</td>
                        <td class="text-end"><?= rupiahFormat((float)$totalSaldo) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
