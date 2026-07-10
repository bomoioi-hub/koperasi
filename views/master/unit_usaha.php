<?php
/**
 * View: Master Data — Unit Usaha
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-building-fill me-2 text-secondary"></i>Unit Usaha</h4>
        <p class="text-muted mb-0 small">Unit-unit usaha yang dikelola koperasi.</p>
    </div>
    <a href="<?= url('master?modul=unit&action=form') ?>" class="btn btn-secondary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Unit Usaha
    </a>
</div>

<?php showFlash(); ?>

<!-- Navigasi -->
<div class="card mb-4">
    <div class="card-body py-2">
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= url('master?modul=kategori') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-tags me-1"></i>Kategori</a>
            <a href="<?= url('master?modul=rekening') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-wallet2 me-1"></i>Rekening</a>
            <a href="<?= url('master?modul=sumber') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-layers me-1"></i>Sumber Dana</a>
            <a href="<?= url('master?modul=unit') ?>" class="btn btn-sm btn-secondary"><i class="bi bi-building me-1"></i>Unit Usaha</a>
            <?php if (hasRole('admin')): ?><a href="<?= url('master?modul=pengaturan') ?>" class="btn btn-sm btn-outline-secondary ms-auto"><i class="bi bi-gear-fill me-1"></i>Pengaturan</a><?php endif; ?>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-table me-2"></i>Daftar Unit Usaha (<?= count($unitUsahas) ?>)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover dt-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Nama Unit Usaha</th>
                        <th>Penanggung Jawab</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($unitUsahas)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data unit usaha.</td></tr>
                <?php else: ?>
                <?php foreach ($unitUsahas as $i => $u): ?>
                <tr>
                    <td class="text-muted small"><?= $i+1 ?></td>
                    <td><span class="badge bg-secondary-subtle text-secondary-emphasis font-monospace"><?= e($u['kode'] ?: '—') ?></span></td>
                    <td class="fw-semibold"><?= e($u['nama']) ?></td>
                    <td class="small text-muted"><?= e($u['penanggung'] ?: '—') ?></td>
                    <td class="small text-muted"><?= e(truncate($u['deskripsi'] ?: '', 40)) ?></td>
                    <td><?= statusBadge($u['status'] ? 'Aktif' : 'Tidak Aktif') ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('master?modul=unit&action=form&id=' . $u['id']) ?>"
                               class="btn btn-outline-warning"><i class="bi bi-pencil-fill"></i></a>
                            <a href="<?= url('master?modul=unit&action=hapus&id=' . $u['id']) ?>"
                               class="btn btn-outline-danger"
                               data-confirm-delete="<?= e($u['nama']) ?>">
                                <i class="bi bi-trash3-fill"></i></a>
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
