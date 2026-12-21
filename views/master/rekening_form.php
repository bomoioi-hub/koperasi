<?php
/**
 * View: Form Rekening Kas
 */
$isEdit = !empty($rekening);
?>

<div class="page-head">
    <h1 class="page-title"><?= $isEdit ? 'Edit rekening' : 'Tambah rekening baru' ?></h1>
    <a href="<?= url('master?modul=rekening') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">Data rekening</div>
            <div class="card-body">
                <form method="POST"
                      action="<?= url('master?modul=rekening&action=save' . ($isEdit ? '&id=' . $rekening['id'] : '')) ?>">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama rekening <span class="text-danger">*</span></label>
                            <input type="text" name="nama_rekening" class="form-control" required
                                   placeholder="contoh: Kas Utama, BRI Simpanan"
                                   value="<?= e($rekening['nama_rekening'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jenis <span class="text-danger">*</span></label>
                            <select name="jenis" class="form-select" id="selectJenis">
                                <option value="Kas"      <?= ($rekening['jenis'] ?? 'Kas') === 'Kas'      ? 'selected' : '' ?>>Kas (Tunai)</option>
                                <option value="Bank"     <?= ($rekening['jenis'] ?? '')    === 'Bank'     ? 'selected' : '' ?>>Bank</option>
                                <option value="Deposito" <?= ($rekening['jenis'] ?? '')    === 'Deposito' ? 'selected' : '' ?>>Deposito</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="wrapperBank"
                             style="<?= ($rekening['jenis'] ?? 'Kas') !== 'Kas' ? '' : 'display:none;' ?>">
                            <label class="form-label">Nama bank</label>
                            <input type="text" name="nama_bank" class="form-control"
                                   placeholder="contoh: BRI, BNI, Mandiri"
                                   value="<?= e($rekening['nama_bank'] ?? '') ?>">
                        </div>
                        <div class="col-md-6" id="wrapperNoRek"
                             style="<?= ($rekening['jenis'] ?? 'Kas') !== 'Kas' ? '' : 'display:none;' ?>">
                            <label class="form-label">Nomor rekening</label>
                            <input type="text" name="no_rekening" class="form-control font-monospace"
                                   placeholder="xxxx-xxxx-xxxx"
                                   value="<?= e($rekening['no_rekening'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Atas nama</label>
                            <input type="text" name="atas_nama" class="form-control"
                                   placeholder="Nama pemilik rekening"
                                   value="<?= e($rekening['atas_nama'] ?? '') ?>">
                        </div>
                        <?php if (!$isEdit): ?>
                        <div class="col-md-6">
                            <label class="form-label">Saldo awal (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="saldo_awal" class="form-control"
                                       data-rupiah placeholder="0"
                                       value="<?= e($rekening['saldo_awal'] ?? '0') ?>">
                            </div>
                            <div class="form-text">Saldo awal hanya dapat diisi saat penambahan rekening baru.</div>
                        </div>
                        <?php else: ?>
                        <div class="col-md-6">
                            <label class="form-label">Saldo sekarang</label>
                            <div class="form-control bg-light fw-bold text-success">
                                <?= rupiahFormat((float)($rekening['saldo_sekarang'] ?? 0)) ?>
                            </div>
                            <div class="form-text">Saldo dihitung otomatis dari transaksi.</div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <hr class="mt-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('master?modul=rekening') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-check-circle me-1"></i>Simpan rekening
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<'JS'
document.getElementById('selectJenis').addEventListener('change', function () {
    const isCash = this.value === 'Kas';
    document.getElementById('wrapperBank').style.display  = isCash ? 'none' : '';
    document.getElementById('wrapperNoRek').style.display = isCash ? 'none' : '';
});
JS;
?>
