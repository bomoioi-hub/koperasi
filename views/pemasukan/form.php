<?php
/**
 * View: Form Tambah / Edit Pemasukan
 */
$isEdit = !empty($pemasukan);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-<?= $isEdit ? 'pencil-square' : 'plus-circle-fill' ?> me-2 text-success"></i>
            <?= $isEdit ? 'Edit Pemasukan' : 'Tambah Pemasukan' ?>
        </h4>
        <?php if ($isEdit): ?>
        <p class="text-muted mb-0 small">ID: <?= e($pemasukan['no_transaksi']) ?></p>
        <?php endif; ?>
    </div>
    <a href="<?= url('pemasukan') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-form me-2"></i>Formulir Transaksi Pemasukan
            </div>
            <div class="card-body">
                <form action="<?= url('pemasukan?action=save' . ($isEdit ? "&id={$pemasukan['id']}" : '')) ?>"
                      method="POST"
                      enctype="multipart/form-data"
                      id="formPemasukan">

                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <!-- Tanggal -->
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" required
                                   value="<?= e($pemasukan['tanggal'] ?? date('Y-m-d')) ?>">
                        </div>

                        <!-- Rekening -->
                        <div class="col-md-6">
                            <label class="form-label">Rekening / Kas <span class="text-danger">*</span></label>
                            <select name="id_rekening" class="form-select" required>
                                <option value="">— Pilih Rekening —</option>
                                <?php foreach ($rekenings as $rek): ?>
                                <option value="<?= $rek['id'] ?>"
                                        data-saldo="<?= $rek['saldo_sekarang'] ?>"
                                    <?= ($pemasukan['id_rekening'] ?? '') == $rek['id'] ? 'selected' : '' ?>>
                                    <?= e($rek['nama_rekening']) ?>
                                    (<?= rupiahFormat((float)$rek['saldo_sekarang']) ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Kategori -->
                        <div class="col-md-6">
                            <label class="form-label">Kategori Pemasukan <span class="text-danger">*</span></label>
                            <select name="id_kategori" class="form-select" required>
                                <option value="">— Pilih Kategori —</option>
                                <?php foreach ($kategoris as $kat): ?>
                                <option value="<?= $kat['id'] ?>"
                                    <?= ($pemasukan['id_kategori'] ?? '') == $kat['id'] ? 'selected' : '' ?>>
                                    [<?= e($kat['kode']) ?>] <?= e($kat['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Nominal -->
                        <div class="col-md-6">
                            <label class="form-label">Nominal (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="nominal" id="nominal" class="form-control"
                                       placeholder="0" required data-rupiah
                                       value="<?= $isEdit ? number_format((float)$pemasukan['nominal'], 0, ',', '.') : '' ?>">
                            </div>
                            <div id="terbilang" class="form-text text-success fw-semibold mt-1"></div>
                        </div>

                        <!-- Anggota -->
                        <div class="col-md-6">
                            <label class="form-label">Anggota <span class="text-muted small">(opsional)</span></label>
                            <select name="id_anggota" class="form-select">
                                <option value="">— Tidak Terkait Anggota —</option>
                                <?php foreach ($anggotas as $ang): ?>
                                <option value="<?= $ang['id'] ?>"
                                    <?= ($pemasukan['id_anggota'] ?? '') == $ang['id'] ? 'selected' : '' ?>>
                                    [<?= e($ang['no_anggota']) ?>] <?= e($ang['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Sumber Dana -->
                        <div class="col-md-6">
                            <label class="form-label">Sumber Dana <span class="text-muted small">(opsional)</span></label>
                            <select name="id_sumber_dana" class="form-select">
                                <option value="">— Pilih Sumber Dana —</option>
                                <?php foreach ($sumberDanas as $sd): ?>
                                <option value="<?= $sd['id'] ?>"
                                    <?= ($pemasukan['id_sumber_dana'] ?? '') == $sd['id'] ? 'selected' : '' ?>>
                                    <?= e($sd['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Unit Usaha -->
                        <div class="col-md-6">
                            <label class="form-label">Unit Usaha <span class="text-muted small">(opsional)</span></label>
                            <select name="id_unit_usaha" class="form-select">
                                <option value="">— Pilih Unit Usaha —</option>
                                <?php foreach ($unitUsahas as $uu): ?>
                                <option value="<?= $uu['id'] ?>"
                                    <?= ($pemasukan['id_unit_usaha'] ?? '') == $uu['id'] ? 'selected' : '' ?>>
                                    <?= e($uu['nama']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Keterangan -->
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3"
                                      placeholder="Keterangan tambahan..."><?= e($pemasukan['keterangan'] ?? '') ?></textarea>
                        </div>

                        <!-- Upload Bukti -->
                        <div class="col-12">
                            <label class="form-label">Bukti Pembayaran <span class="text-muted small">(JPG/PNG/PDF, maks 5MB)</span></label>
                            <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf"
                                   id="inputBukti">
                            <?php if ($isEdit && !empty($pemasukan['bukti'])): ?>
                            <div class="mt-2">
                                <small class="text-muted">Bukti saat ini:</small>
                                <a href="<?= url('uploads/' . e($pemasukan['bukti'])) ?>"
                                   target="_blank" class="ms-2 small">
                                    <i class="bi bi-file-earmark-fill me-1"></i>Lihat Bukti
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('pemasukan') ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-success" id="btnSimpan">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            <?= $isEdit ? 'Simpan Perubahan' : 'Simpan Transaksi' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Panduan Sidebar -->
    <div class="col-lg-4">
        <div class="card border-info">
            <div class="card-header bg-info bg-opacity-10">
                <i class="bi bi-info-circle-fill me-2 text-info"></i>Panduan Pengisian
            </div>
            <div class="card-body small text-muted">
                <p>Pastikan seluruh data yang diisi sudah benar sebelum menyimpan, karena akan langsung memengaruhi saldo rekening.</p>
                <p><strong>Nominal:</strong> Masukkan angka tanpa titik atau koma. Contoh: 1500000</p>
                <p><strong>Anggota:</strong> Isi jika pemasukan berasal dari anggota tertentu (misal: simpanan wajib).</p>
                <p><strong>Bukti:</strong> Upload scan/foto bukti pembayaran untuk keperluan dokumentasi.</p>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<'JS'
// Format nominal saat ketik dan tampilkan terbilang
const nominalInput  = document.getElementById('nominal');
const terbilangDiv  = document.getElementById('terbilang');

function updateTerbilang() {
    const raw = nominalInput.value.replace(/\./g, '').replace(/,/g, '');
    const num  = parseInt(raw, 10) || 0;
    if (num > 0) {
        // Terbilang dihitung server-side saat submit; di sini tampilkan angka
        terbilangDiv.textContent = 'Rp ' + num.toLocaleString('id-ID');
    } else {
        terbilangDiv.textContent = '';
    }
}

nominalInput.addEventListener('input', updateTerbilang);
updateTerbilang();

// Konfirmasi sebelum simpan
document.getElementById('formPemasukan').addEventListener('submit', function (e) {
    const nominal = parseInt((document.getElementById('nominal').value || '0').replace(/\./g, ''), 10);
    if (nominal > 100000000) { // Lebih dari 100 juta: minta konfirmasi
        e.preventDefault();
        Swal.fire({
            title: 'Nominal Besar!',
            html : `Anda akan menyimpan pemasukan sebesar <strong>Rp ${nominal.toLocaleString('id-ID')}</strong>.<br>Yakin?`,
            icon : 'warning',
            showCancelButton : true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText : 'Periksa Lagi',
        }).then(r => { if (r.isConfirmed) this.submit(); });
    }
});
JS;
?>
