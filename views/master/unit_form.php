<?php
/**
 * View: Form Unit Usaha
 */
$isEdit = !empty($unit);
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-building me-2 text-secondary"></i>
        <?= $isEdit ? 'Edit Unit Usaha' : 'Tambah Unit Usaha' ?>
    </h4>
    <a href="<?= url('master?modul=unit') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>
<?php showFlash(); ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <form method="POST"
                      action="<?= url('master?modul=unit&action=save' . ($isEdit ? '&id=' . $unit['id'] : '')) ?>">
                    <?= SecurityHelper::csrfField() ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nama Unit Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required
                                   value="<?= e($unit['nama'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kode</label>
                            <input type="text" name="kode" class="form-control text-uppercase" maxlength="10"
                                   placeholder="USP, TK, ..."
                                   value="<?= e($unit['kode'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Penanggung Jawab</label>
                            <input type="text" name="penanggung" class="form-control"
                                   value="<?= e($unit['penanggung'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?= e($unit['deskripsi'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <hr class="mt-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('master?modul=unit') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-secondary px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
