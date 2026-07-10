<?php
/**
 * View: Form Tambah / Edit Kategori Transaksi
 */
$isEdit = !empty($kategori);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'plus-circle-fill' ?> me-2 text-warning"></i>
        <?= $isEdit ? 'Edit Kategori' : 'Tambah Kategori Transaksi' ?>
    </h4>
    <a href="<?= url('master?modul=kategori') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-tag-fill me-2"></i>Formulir Kategori
            </div>
            <div class="card-body">
                <form method="POST"
                      action="<?= url('master?modul=kategori&action=save' . ($isEdit ? '&id=' . $kategori['id'] : '')) ?>">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kategori <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis"
                                       value="Pemasukan" id="jenisIn"
                                    <?= ($kategori['jenis'] ?? 'Pemasukan') === 'Pemasukan' ? 'checked' : '' ?>>
                                <label class="form-check-label text-success fw-semibold" for="jenisIn">
                                    <i class="bi bi-arrow-down-circle-fill me-1"></i>Pemasukan
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis"
                                       value="Pengeluaran" id="jenisOut"
                                    <?= ($kategori['jenis'] ?? '') === 'Pengeluaran' ? 'checked' : '' ?>>
                                <label class="form-check-label text-danger fw-semibold" for="jenisOut">
                                    <i class="bi bi-arrow-up-circle-fill me-1"></i>Pengeluaran
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required
                               placeholder="contoh: Simpanan Wajib"
                               value="<?= e($kategori['nama'] ?? '') ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Kategori</label>
                        <input type="text" name="kode" class="form-control text-uppercase"
                               maxlength="5" placeholder="Maks. 5 karakter, contoh: SW"
                               value="<?= e($kategori['kode'] ?? '') ?>">
                        <div class="form-text">Kode singkat untuk identifikasi cepat.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Keterangan tambahan tentang kategori ini..."><?= e($kategori['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?= url('master?modul=kategori') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
