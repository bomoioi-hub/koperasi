<?php
/**
 * View: Backup & Restore Database
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-cloud-arrow-up-fill me-2 text-primary"></i>Backup &amp; Restore
        </h4>
        <p class="text-muted mb-0 small">Kelola backup database sistem koperasi</p>
    </div>
</div>

<?php showFlash(); ?>

<div class="row g-4">
    <!-- Panel Buat Backup -->
    <div class="col-lg-4">
        <div class="card border-primary h-100">
            <div class="card-header bg-primary text-white">
                <i class="bi bi-database-fill-add me-2"></i>Buat Backup Baru
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    Buat snapshot lengkap seluruh data database ke dalam file SQL.
                    File tersimpan di folder <code>database/backups/</code>.
                </p>
                <form method="POST" action="<?= url('backup?action=buat') ?>">
                    <?= SecurityHelper::csrfField() ?>
                    <button type="submit" class="btn btn-primary w-100"
                            onclick="return confirm('Buat backup database sekarang?')">
                        <i class="bi bi-cloud-download-fill me-2"></i>Buat Backup Sekarang
                    </button>
                </form>
                <div class="mt-3 p-2 bg-light rounded small text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Backup mencakup: profil, users, anggota, transaksi, kwitansi, dan semua data master.
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Restore -->
    <div class="col-lg-8">
        <div class="card border-warning h-100">
            <div class="card-header bg-warning bg-opacity-20">
                <i class="bi bi-cloud-arrow-up me-2 text-warning"></i>
                <strong>Restore Database</strong>
                <span class="badge bg-danger ms-2">Hati-hati!</span>
            </div>
            <div class="card-body">
                <div class="alert alert-danger small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Peringatan:</strong> Restore akan <strong>menimpa seluruh data yang ada</strong>.
                    Pastikan Anda sudah membuat backup terbaru sebelum melakukan restore.
                </div>

                <form method="POST" action="<?= url('backup?action=restore') ?>"
                      enctype="multipart/form-data"
                      onsubmit="return confirm('PERHATIAN: Restore akan menghapus dan menimpa data yang ada. Yakin melanjutkan?')">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih File Backup Tersimpan</label>
                        <select name="file_existing" class="form-select form-select-sm">
                            <option value="">— Pilih dari daftar backup —</option>
                            <?php foreach ($daftarBackup as $b): ?>
                            <option value="<?= e($b['nama']) ?>">
                                <?= e($b['nama']) ?> (<?= number_format($b['ukuran'] / 1024, 1) ?> KB)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="text-center small text-muted my-2">— atau —</div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Upload File SQL</label>
                        <input type="file" name="file_restore" class="form-control form-control-sm"
                               accept=".sql">
                        <div class="form-text">Format: .sql, maksimal 50MB</div>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-arrow-clockwise me-2"></i>Restore Database
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Daftar File Backup -->
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-archive-fill me-2"></i>File Backup Tersimpan (<?= count($daftarBackup) ?>)</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($daftarBackup)): ?>
        <div class="text-center py-5 text-muted">
            <i class="bi bi-cloud-slash fs-2 d-block mb-2"></i>
            Belum ada file backup. Buat backup pertama Anda sekarang.
        </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama File</th>
                        <th>Ukuran</th>
                        <th>Tanggal Dibuat</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($daftarBackup as $i => $b): ?>
                    <tr>
                        <td class="text-muted small"><?= $i + 1 ?></td>
                        <td class="small font-monospace fw-semibold"><?= e($b['nama']) ?></td>
                        <td class="small"><?= number_format($b['ukuran'] / 1024, 1) ?> KB</td>
                        <td class="small"><?= datetimeIndonesia($b['tanggal']) ?></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="<?= url('backup?action=download&file=' . urlencode($b['nama'])) ?>"
                                   class="btn btn-outline-primary" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                <a href="<?= url('backup?action=hapus&file=' . urlencode($b['nama']) . '&csrf_token=' . SecurityHelper::getCsrfToken()) ?>"
                                   class="btn btn-outline-danger"
                                   data-confirm-delete="backup <?= e($b['nama']) ?>"
                                   title="Hapus">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
