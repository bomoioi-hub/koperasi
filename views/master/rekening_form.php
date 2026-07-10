<?php
/**
 * View: Form Rekening Kas
 */
$isEdit = !empty($rekening);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
        <i class="bi bi-wallet2 me-2 text-warning"></i>
        <?= $isEdit ? 'Edit Rekening' : 'Tambah Rekening Baru' ?>
    </h4>
    <a href="<?= url('master?modul=rekening') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header"><i class="bi bi-bank me-2"></i>Data Rekening</div>
            <div class="card-body">
                <form method="POST"
                      action="<?= url('master?modul=rekening&action=save' . ($isEdit ? '&id=' . $rekening['id'] : '')) ?>">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Rekening <span class="text-danger">*</span></label>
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
                            <label class="form-label">Nama Bank</label>
                            <input type="text" name="nama_bank" class="form-control"
                                   placeholder="contoh: BRI, BNI, Mandiri"
                                   value="<?= e($rekening['nama_bank'] ?? '') ?>">
                        </div>
                        <div class="col-md-6" id="wrapperNoRek"
                             style="<?= ($rekening['jenis'] ?? 'Kas') !== 'Kas' ? '' : 'display:none;' ?>">
                            <label class="form-label">Nomor Rekening</label>
                            <input type="text" name="no_rekening" class="form-control font-monospace"
                                   placeholder="xxxx-xxxx-xxxx"
                                   value="<?= e($rekening['no_rekening'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Atas Nama</label>
                            <input type="text" name="atas_nama" class="form-control"
                                   placeholder="Nama pemilik rekening"
                                   value="<?= e($rekening['atas_nama'] ?? '') ?>">
                        </div>
                        <?php if (!$isEdit): ?>
                        <div class="col-md-6">
                            <label class="form-label">Saldo Awal (Rp)</label>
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
                            <label class="form-label">Saldo Sekarang</label>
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
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan Rekening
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
