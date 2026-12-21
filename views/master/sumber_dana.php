<?php
/**
 * View: Master Data — Sumber Dana
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Sumber dana</h1>
        <p class="page-sub">Referensi sumber asal dana pemasukan koperasi.</p>
    </div>
    <a href="<?= url('master?modul=sumber&action=form') ?>" class="btn btn-info text-white">
        <i class="bi bi-plus-lg me-1"></i>Tambah sumber dana
    </a>
</div>

<?php showFlash(); ?>

<!-- Navigasi -->
<div class="card mb-4">
    <div class="card-body py-2">
        <div class="d-flex gap-2 flex-wrap">
            <a href="<?= url('master?modul=kategori') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-tags me-1"></i>Kategori</a>
            <a href="<?= url('master?modul=rekening') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-wallet2 me-1"></i>Rekening</a>
            <a href="<?= url('master?modul=sumber') ?>" class="btn btn-sm btn-info text-white"><i class="bi bi-layers me-1"></i>Sumber dana</a>
            <a href="<?= url('master?modul=unit') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-building me-1"></i>Unit usaha</a>
            <?php if (hasRole('admin')): ?><a href="<?= url('master?modul=pengaturan') ?>" class="btn btn-sm btn-outline-secondary ms-auto"><i class="bi bi-gear me-1"></i>Pengaturan</a><?php endif; ?>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Daftar sumber dana (<?= count($sumberDanas) ?>)</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover dt-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama sumber dana</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($sumberDanas)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data sumber dana.</td></tr>
                <?php else: ?>
                <?php foreach ($sumberDanas as $i => $s): ?>
                <tr>
                    <td class="text-muted small"><?= $i+1 ?></td>
                    <td class="fw-semibold"><?= e($s['nama']) ?></td>
                    <td class="small text-muted"><?= e($s['deskripsi'] ?: '—') ?></td>
                    <td><?= statusBadge($s['status'] ? 'Aktif' : 'Tidak Aktif') ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('master?modul=sumber&action=form&id=' . $s['id']) ?>"
                               class="btn btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?= url('master?modul=sumber&action=hapus&id=' . $s['id']) ?>"
                               class="btn btn-outline-danger"
                               data-confirm-delete="<?= e($s['nama']) ?>"
                               title="Hapus"><i class="bi bi-trash3"></i></a>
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
