<?php
/**
 * View: Master Data — Kategori Transaksi
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-tags-fill me-2 text-warning"></i>Kategori Transaksi
        </h4>
        <p class="text-muted mb-0 small">
            Kelola kategori untuk pengelompokan pemasukan dan pengeluaran koperasi.
        </p>
    </div>
    <a href="<?= url('master?modul=kategori&action=form') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </a>
</div>

<?php showFlash(); ?>

<!-- Navigasi Modul Master -->
<div class="card mb-4">
    <div class="card-body py-2">
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= url('master?modul=kategori') ?>"
               class="btn btn-sm btn-<?= $modul === 'kategori' ? 'primary' : 'outline-secondary' ?>">
                <i class="bi bi-tags me-1"></i>Kategori
            </a>
            <a href="<?= url('master?modul=rekening') ?>"
               class="btn btn-sm btn-<?= $modul === 'rekening' ? 'primary' : 'outline-secondary' ?>">
                <i class="bi bi-wallet2 me-1"></i>Rekening & Kas
            </a>
            <a href="<?= url('master?modul=sumber') ?>"
               class="btn btn-sm btn-<?= $modul === 'sumber' ? 'primary' : 'outline-secondary' ?>">
                <i class="bi bi-layers me-1"></i>Sumber Dana
            </a>
            <a href="<?= url('master?modul=unit') ?>"
               class="btn btn-sm btn-<?= $modul === 'unit' ? 'primary' : 'outline-secondary' ?>">
                <i class="bi bi-building me-1"></i>Unit Usaha
            </a>
            <?php if (hasRole('admin')): ?>
            <a href="<?= url('master?modul=pengaturan') ?>"
               class="btn btn-sm btn-<?= $modul === 'pengaturan' ? 'primary' : 'outline-secondary' ?> ms-auto">
                <i class="bi bi-gear-fill me-1"></i>Pengaturan
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pemasukan -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-success bg-opacity-10">
                <i class="bi bi-arrow-down-circle-fill me-2 text-success"></i>
                <strong>Kategori Pemasukan</strong>
                <span class="badge bg-success ms-2">
                    <?= count(array_filter($kategoris, fn($k) => $k['jenis'] === 'Pemasukan')) ?>
                </span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $pemasukanKat = array_filter($kategoris, fn($k) => $k['jenis'] === 'Pemasukan'); ?>
                    <?php if (empty($pemasukanKat)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada kategori</td></tr>
                    <?php else: ?>
                    <?php foreach ($pemasukanKat as $k): ?>
                    <tr class="<?= !$k['status'] ? 'opacity-50' : '' ?>">
                        <td><span class="badge bg-success-subtle text-success-emphasis font-monospace"><?= e($k['kode'] ?: '—') ?></span></td>
                        <td class="fw-semibold small"><?= e($k['nama']) ?></td>
                        <td class="text-center small text-muted"><?= number_format($k['jml_transaksi']) ?></td>
                        <td class="text-center">
                            <a href="<?= url('master?modul=kategori&action=toggle&id=' . $k['id']) ?>"
                               class="badge bg-<?= $k['status'] ? 'success' : 'secondary' ?> text-decoration-none"
                               title="Klik untuk toggle status">
                                <?= $k['status'] ? 'Aktif' : 'Nonaktif' ?>
                            </a>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= url('master?modul=kategori&action=form&id=' . $k['id']) ?>"
                                   class="btn btn-outline-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="<?= url('master?modul=kategori&action=hapus&id=' . $k['id']) ?>"
                                   class="btn btn-outline-danger btn-sm"
                                   data-confirm-delete="<?= e($k['nama']) ?>"
                                   title="Hapus">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pengeluaran -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-danger bg-opacity-10">
                <i class="bi bi-arrow-up-circle-fill me-2 text-danger"></i>
                <strong>Kategori Pengeluaran</strong>
                <span class="badge bg-danger ms-2">
                    <?= count(array_filter($kategoris, fn($k) => $k['jenis'] === 'Pengeluaran')) ?>
                </span>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php $pengeluaranKat = array_filter($kategoris, fn($k) => $k['jenis'] === 'Pengeluaran'); ?>
                    <?php if (empty($pengeluaranKat)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada kategori</td></tr>
                    <?php else: ?>
                    <?php foreach ($pengeluaranKat as $k): ?>
                    <tr class="<?= !$k['status'] ? 'opacity-50' : '' ?>">
                        <td><span class="badge bg-danger-subtle text-danger-emphasis font-monospace"><?= e($k['kode'] ?: '—') ?></span></td>
                        <td class="fw-semibold small"><?= e($k['nama']) ?></td>
                        <td class="text-center small text-muted"><?= number_format($k['jml_transaksi']) ?></td>
                        <td class="text-center">
                            <a href="<?= url('master?modul=kategori&action=toggle&id=' . $k['id']) ?>"
                               class="badge bg-<?= $k['status'] ? 'success' : 'secondary' ?> text-decoration-none">
                                <?= $k['status'] ? 'Aktif' : 'Nonaktif' ?>
                            </a>
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= url('master?modul=kategori&action=form&id=' . $k['id']) ?>"
                                   class="btn btn-outline-warning btn-sm">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="<?= url('master?modul=kategori&action=hapus&id=' . $k['id']) ?>"
                                   class="btn btn-outline-danger btn-sm"
                                   data-confirm-delete="<?= e($k['nama']) ?>">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </div>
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
