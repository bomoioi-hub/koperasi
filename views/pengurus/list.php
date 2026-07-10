<?php
/**
 * View: Data Pengurus Koperasi
 */
$jabatanOrder = ['Ketua','Sekretaris','Bendahara','Kasir','Pengawas'];
$pengurusMap  = [];
foreach ($daftarPengurus as $p) {
    $pengurusMap[$p['jabatan']][] = $p;
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-person-check-fill me-2 text-success"></i>Data Pengurus Koperasi
        </h4>
        <p class="text-muted mb-0 small">Pengurus aktif yang berwenang menandatangani dokumen keuangan.</p>
    </div>
    <?php if (hasRole('admin')): ?>
    <a href="<?= url('pengurus?action=form') ?>" class="btn btn-success">
        <i class="bi bi-person-plus-fill me-1"></i>Tambah Pengurus
    </a>
    <?php endif; ?>
</div>

<?php showFlash(); ?>

<!-- Kartu Pengurus per Jabatan -->
<div class="row g-4 mb-4">
    <?php foreach ($jabatanOrder as $jab):
        $list = $pengurusMap[$jab] ?? [];
        if (empty($list)) continue;
        foreach ($list as $p):
    ?>
    <div class="col-md-6 col-xl-4">
        <div class="card h-100 border-<?= !$p['status'] ? 'secondary' : 'success' ?> <?= !$p['status'] ? 'opacity-60' : '' ?>">
            <div class="card-body text-center py-4">
                <!-- Foto -->
                <?php if (!empty($p['foto'])): ?>
                <img src="<?= url('uploads/foto_user/' . e($p['foto'])) ?>"
                     class="rounded-circle object-fit-cover border border-3 border-success mb-3"
                     width="80" height="80" alt="Foto">
                <?php else: ?>
                <div class="rounded-circle bg-success bg-opacity-10 border border-3 border-success
                            d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:80px;height:80px;">
                    <span class="text-success fw-bold fs-3">
                        <?= strtoupper(substr($p['nama'], 0, 2)) ?>
                    </span>
                </div>
                <?php endif; ?>

                <!-- Jabatan Badge -->
                <div class="badge bg-success-subtle text-success-emphasis mb-2">
                    <?= e($p['jabatan']) ?>
                </div>

                <!-- Nama -->
                <h6 class="fw-bold mb-1"><?= e($p['nama']) ?></h6>

                <?php if ($p['nip_nik']): ?>
                <div class="text-muted small font-monospace"><?= e($p['nip_nik']) ?></div>
                <?php endif; ?>

                <!-- Periode -->
                <?php if ($p['periode_mulai']): ?>
                <div class="text-muted small mt-1">
                    <?= tanggalIndonesia($p['periode_mulai']) ?>
                    <?= $p['periode_akhir'] ? ' — ' . tanggalIndonesia($p['periode_akhir']) : ' — Sekarang' ?>
                </div>
                <?php endif; ?>

                <!-- Tanda Tangan -->
                <?php if (!empty($p['tanda_tangan'])): ?>
                <div class="mt-3 pt-3 border-top">
                    <div class="text-muted small mb-1">Tanda Tangan</div>
                    <img src="<?= url('uploads/tanda_tangan/' . e($p['tanda_tangan'])) ?>"
                         class="img-fluid" style="max-height:60px;" alt="TTD">
                </div>
                <?php endif; ?>

                <!-- Status -->
                <div class="mt-2">
                    <?= statusBadge($p['status'] ? 'Aktif' : 'Tidak Aktif') ?>
                </div>
            </div>

            <?php if (hasRole('admin')): ?>
            <div class="card-footer bg-transparent d-flex justify-content-center gap-2 py-2">
                <a href="<?= url('pengurus?action=form&id=' . $p['id']) ?>"
                   class="btn btn-sm btn-outline-warning" title="Edit">
                    <i class="bi bi-pencil-fill"></i> Edit
                </a>
                <a href="<?= url('pengurus?action=hapus&id=' . $p['id']) ?>"
                   class="btn btn-sm btn-outline-danger"
                   data-confirm-delete="<?= e($p['nama'] . ' (' . $p['jabatan'] . ')') ?>">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; endforeach; ?>
</div>

<!-- Tabel ringkasan -->
<div class="card">
    <div class="card-header"><i class="bi bi-table me-2"></i>Tabel Pengurus</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Jabatan</th>
                        <th>Nama</th>
                        <th>NIP/NIK</th>
                        <th>Akun Sistem</th>
                        <th>Periode</th>
                        <th>TTD</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($daftarPengurus as $p): ?>
                <tr>
                    <td><span class="badge bg-success-subtle text-success-emphasis"><?= e($p['jabatan']) ?></span></td>
                    <td class="fw-semibold"><?= e($p['nama']) ?></td>
                    <td class="small font-monospace text-muted"><?= e($p['nip_nik'] ?: '—') ?></td>
                    <td class="small"><?= e($p['username'] ?: '—') ?></td>
                    <td class="small text-muted">
                        <?= $p['periode_mulai'] ? tanggalIndonesia($p['periode_mulai']) : '—' ?>
                    </td>
                    <td class="text-center">
                        <?php if (!empty($p['tanda_tangan'])): ?>
                        <i class="bi bi-check-circle-fill text-success" title="TTD tersedia"></i>
                        <?php else: ?>
                        <i class="bi bi-x-circle-fill text-danger" title="Belum ada TTD"></i>
                        <?php endif; ?>
                    </td>
                    <td><?= statusBadge($p['status'] ? 'Aktif' : 'Tidak Aktif') ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($daftarPengurus)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data pengurus.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
