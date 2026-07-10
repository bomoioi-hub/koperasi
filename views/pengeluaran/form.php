<?php
/**
 * View: Form Ajukan Pengeluaran
 */
$isEdit = !empty($pengeluaran);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'plus-circle-fill' ?> me-2 text-danger"></i>
            <?= $isEdit ? 'Edit Pengeluaran' : 'Ajukan Pengeluaran Baru' ?>
        </h4>
        <p class="text-muted mb-0 small">
            Pengeluaran yang diajukan akan melalui proses persetujuan bertahap.
        </p>
    </div>
    <a href="<?= url('pengeluaran') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-file-earmark-plus me-2"></i>Formulir Pengeluaran
            </div>
            <div class="card-body">
                <form action="<?= url('pengeluaran?action=save' . ($isEdit ? '&id=' . $pengeluaran['id'] : '')) ?>"
                      method="POST" enctype="multipart/form-data">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" required
                                   value="<?= e($pengeluaran['tanggal'] ?? date('Y-m-d')) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Rekening Sumber <span class="text-danger">*</span></label>
                            <select name="id_rekening" class="form-select" required>
                                <option value="">— Pilih Rekening —</option>
                                <?php foreach ($rekenings as $r): ?>
                                <option value="<?= $r['id'] ?>"
                                    <?= ($pengeluaran['id_rekening'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                                    <?= e($r['nama_rekening']) ?>
                                    (Saldo: <?= rupiahFormat((float)$r['saldo_sekarang']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tujuan Pembayaran <span class="text-danger">*</span></label>
                            <input type="text" name="tujuan" class="form-control" required
                                   placeholder="Untuk keperluan apa pengeluaran ini..."
                                   value="<?= e($pengeluaran['tujuan'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">— Pilih Kategori —</option>
                                <?php foreach ($kategoris as $k): ?>
                                <option value="<?= $k['id'] ?>"
                                    <?= ($pengeluaran['id_kategori'] ?? '') == $k['id'] ? 'selected' : '' ?>>
                                    [<?= e($k['kode']) ?>] <?= e($k['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="nominal" class="form-control" required
                                       data-rupiah id="nominalKeluar"
                                       value="<?= $isEdit ? number_format((float)$pengeluaran['nominal'],0,',','.') : '' ?>">
                            </div>
                            <div id="terbilangKeluar" class="form-text text-danger fw-semibold mt-1"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Unit Usaha <small class="text-muted">(opsional)</small></label>
                            <select name="id_unit_usaha" class="form-select">
                                <option value="">— Pilih Unit Usaha —</option>
                                <?php foreach ($unitUsahas as $u): ?>
                                <option value="<?= $u['id'] ?>"
                                    <?= ($pengeluaran['id_unit_usaha'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                                    <?= e($u['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Bukti <small class="text-muted">(opsional)</small></label>
                            <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                      placeholder="Detail atau catatan tambahan..."><?= e($pengeluaran['keterangan'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('pengeluaran') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-send-fill me-1"></i>Simpan sebagai Draft
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Alur Approval -->
    <div class="col-lg-4">
        <div class="card border-info">
            <div class="card-header bg-info bg-opacity-10">
                <i class="bi bi-diagram-3 me-2 text-info"></i>Alur Persetujuan
            </div>
            <div class="card-body small">
                <p class="text-muted">Setelah disimpan sebagai Draft, pengeluaran harus melewati proses:</p>
                <div class="d-flex flex-column gap-2">
                    <?php
                    $steps = [
                        ['label' => 'Draft',        'icon' => 'pencil',         'color' => 'secondary'],
                        ['label' => 'Bendahara',     'icon' => 'wallet2',        'color' => 'warning'],
                        ['label' => 'Sekretaris',    'icon' => 'clipboard2',     'color' => 'warning'],
                        ['label' => 'Ketua',         'icon' => 'star-fill',      'color' => 'success'],
                        ['label' => 'Kwitansi',      'icon' => 'receipt-cutoff', 'color' => 'primary'],
                    ];
                    foreach ($steps as $i => $s):
                    ?>
                    <div class="d-flex align-items-center gap-2">
                        <div class="badge bg-<?= $s['color'] ?>-subtle text-<?= $s['color'] ?>-emphasis
                                    rounded-circle d-flex align-items-center justify-content-center"
                             style="width:28px;height:28px;">
                            <?= $i+1 ?>
                        </div>
                        <div>
                            <i class="bi bi-<?= $s['icon'] ?> me-1"></i><?= $s['label'] ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<'JS'
const nominalKeluar   = document.getElementById('nominalKeluar');
const terbilangKeluar = document.getElementById('terbilangKeluar');

nominalKeluar.addEventListener('input', () => {
    const raw = nominalKeluar.value.replace(/\./g, '');
    const num  = parseInt(raw, 10) || 0;
    terbilangKeluar.textContent = num > 0 ? 'Rp ' + num.toLocaleString('id-ID') : '';
});
JS;
?>
