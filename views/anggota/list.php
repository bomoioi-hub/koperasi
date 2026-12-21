<?php
/**
 * View: Daftar Data Anggota
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Data anggota koperasi</h1>
        <p class="page-sub">Kelola seluruh data anggota aktif dan riwayat keanggotaan.</p>
    </div>
    <?php if (hasRole(['admin','sekretaris'])): ?>
    <a href="<?= url('anggota?action=form') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Tambah anggota
    </a>
    <?php endif; ?>
</div>

<?php showFlash(); ?>

<!-- Kartu Statistik Anggota -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body stat-body">
                <div class="stat-label">Total anggota</div>
                <div class="stat-value"><?= number_format((int)$statsAnggota['total']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body stat-body">
                <div class="stat-label">Anggota aktif</div>
                <div class="stat-value"><?= number_format((int)$statsAnggota['aktif']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body stat-body">
                <div class="stat-label">Tidak aktif</div>
                <div class="stat-value"><?= number_format((int)$statsAnggota['tidak_aktif']) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body stat-body">
                <div class="stat-label">Keluar</div>
                <div class="stat-value"><?= number_format((int)$statsAnggota['keluar']) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Pencarian -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('anggota') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small">Cari anggota</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Nama, No. Anggota, NIK, atau No. HP..."
                           value="<?= e($search) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="Aktif"       <?= $status === 'Aktif'       ? 'selected' : '' ?>>Aktif</option>
                        <option value="Tidak Aktif" <?= $status === 'Tidak Aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                        <option value="Keluar"      <?= $status === 'Keluar'      ? 'selected' : '' ?>>Keluar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                </div>
                <?php if ($search || $status): ?>
                <div class="col-md-2">
                    <a href="<?= url('anggota') ?>" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-x-circle me-1"></i>Reset
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Data Anggota -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>
            Daftar anggota
            <span class="badge bg-secondary ms-1"><?= count($daftarAnggota) ?></span>
        </span>
        <div class="d-flex gap-2">
            <a href="<?= url('laporan?tipe=anggota') ?>"
               class="btn btn-sm btn-outline-secondary" title="Export">
                <i class="bi bi-download"></i>
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover dt-table mb-0" id="tblAnggota">
                <thead class="table-light">
                    <tr>
                        <th width="36">Foto</th>
                        <th>No. anggota</th>
                        <th>Nama lengkap</th>
                        <th>NIK</th>
                        <th>No. HP</th>
                        <th>Tgl. masuk</th>
                        <th>Status</th>
                        <th class="text-center no-sort" width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarAnggota)): ?>
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <i class="bi bi-people fs-2 d-block mb-2 opacity-25"></i>
                        <?= ($search || $status) ? 'Tidak ada anggota yang sesuai filter.' : 'Belum ada data anggota.' ?>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($daftarAnggota as $a): ?>
                <tr>
                    <td>
                        <?php if (!empty($a['foto'])): ?>
                        <img src="<?= url('uploads/foto_anggota/' . e($a['foto'])) ?>"
                             class="rounded-circle object-fit-cover"
                             width="32" height="32" alt="Foto">
                        <?php else: ?>
                        <div class="rounded-circle avatar-soft d-flex align-items-center justify-content-center"
                             style="width:32px;height:32px;">
                            <span class="text-primary fw-bold" style="font-size:.7rem;">
                                <?= strtoupper(substr($a['nama'], 0, 2)) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border font-monospace small">
                            <?= e($a['no_anggota']) ?>
                        </span>
                    </td>
                    <td class="fw-semibold"><?= e($a['nama']) ?></td>
                    <td class="small text-muted font-monospace"><?= e($a['nik'] ?: '—') ?></td>
                    <td class="small"><?= e($a['no_hp'] ?: '—') ?></td>
                    <td class="small"><?= tanggalIndonesia($a['tanggal_masuk']) ?></td>
                    <td><?= statusBadge($a['status']) ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('anggota?action=detail&id=' . $a['id']) ?>"
                               class="btn btn-outline-primary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <?php if (hasRole(['admin','sekretaris'])): ?>
                            <a href="<?= url('anggota?action=form&id=' . $a['id']) ?>"
                               class="btn btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if (hasRole('admin')): ?>
                            <a href="<?= url('anggota?action=hapus&id=' . $a['id']) ?>"
                               class="btn btn-outline-danger"
                               data-confirm-delete="<?= e($a['nama']) ?>"
                               title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </a>
                            <?php endif; ?>
                            <?php endif; ?>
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
