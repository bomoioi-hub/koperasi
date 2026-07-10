<?php
/**
 * View: Form Tambah / Edit Pengurus
 */
$isEdit = !empty($pengurus);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-person-check me-2 text-success"></i>
        <?= $isEdit ? 'Edit Data Pengurus' : 'Tambah Pengurus Baru' ?>
    </h4>
    <a href="<?= url('pengurus') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-lines-fill me-2"></i>Formulir Pengurus</div>
            <div class="card-body">
                <form method="POST"
                      action="<?= url('pengurus?action=save' . ($isEdit ? '&id=' . $pengurus['id'] : '')) ?>"
                      enctype="multipart/form-data">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required
                                   value="<?= e($pengurus['nama'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jabatan <span class="text-danger">*</span></label>
                            <select name="jabatan" class="form-select" required>
                                <option value="">— Pilih Jabatan —</option>
                                <?php foreach (['Ketua','Sekretaris','Bendahara','Kasir','Pengawas'] as $j): ?>
                                <option value="<?= $j ?>"
                                    <?= ($pengurus['jabatan'] ?? '') === $j ? 'selected' : '' ?>>
                                    <?= $j ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIP / NIK</label>
                            <input type="text" name="nip_nik" class="form-control"
                                   value="<?= e($pengurus['nip_nik'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Periode Mulai</label>
                            <input type="date" name="periode_mulai" class="form-control"
                                   value="<?= e($pengurus['periode_mulai'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Periode Akhir</label>
                            <input type="date" name="periode_akhir" class="form-control"
                                   value="<?= e($pengurus['periode_akhir'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link ke Akun Sistem</label>
                            <select name="id_user" class="form-select">
                                <option value="">— Tidak terhubung —</option>
                                <?php foreach ($daftarUser as $u): ?>
                                <option value="<?= $u['id'] ?>"
                                    <?= ($pengurus['id_user'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                    <?= e($u['nama']) ?> (<?= e($u['nama_role']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="1" <?= ($pengurus['status'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= ($pengurus['status'] ?? 1) == 0 ? 'selected' : '' ?>>Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control form-control-sm"
                                   accept="image/jpeg,image/png">
                            <?php if ($isEdit && !empty($pengurus['foto'])): ?>
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <img src="<?= url('uploads/foto_user/' . e($pengurus['foto'])) ?>"
                                     class="rounded-circle border" width="36" height="36" alt="">
                                <small class="text-muted">Foto saat ini</small>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanda Tangan Digital</label>
                            <input type="file" name="tanda_tangan" class="form-control form-control-sm"
                                   accept="image/jpeg,image/png">
                            <div class="form-text">PNG transparan disarankan. Akan muncul di kwitansi.</div>
                            <?php if ($isEdit && !empty($pengurus['tanda_tangan'])): ?>
                            <div class="mt-2 p-2 bg-light border rounded">
                                <img src="<?= url('uploads/tanda_tangan/' . e($pengurus['tanda_tangan'])) ?>"
                                     style="max-height:50px;" alt="TTD">
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="mt-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('pengurus') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
