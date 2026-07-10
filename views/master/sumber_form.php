<?php
/**
 * View: Form Sumber Dana
 */
$isEdit = !empty($sumber);
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-layers me-2 text-info"></i>
        <?= $isEdit ? 'Edit Sumber Dana' : 'Tambah Sumber Dana' ?>
    </h4>
    <a href="<?= url('master?modul=sumber') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>
<?php showFlash(); ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form method="POST"
                      action="<?= url('master?modul=sumber&action=save' . ($isEdit ? '&id=' . $sumber['id'] : '')) ?>">
                    <?= SecurityHelper::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Sumber Dana <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required
                               value="<?= e($sumber['nama'] ?? '') ?>">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"><?= e($sumber['deskripsi'] ?? '') ?></textarea>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('master?modul=sumber') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-info text-white px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
