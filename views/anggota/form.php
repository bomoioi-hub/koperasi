<?php
/**
 * View: Form Tambah / Edit Anggota
 */
$isEdit = !empty($anggota);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-person-<?= $isEdit ? 'gear' : 'plus-fill' ?> me-2 text-primary"></i>
            <?= $isEdit ? 'Edit Data Anggota' : 'Tambah Anggota Baru' ?>
        </h4>
        <?php if ($isEdit): ?>
        <p class="text-muted mb-0 small">
            No. Anggota: <strong class="font-monospace"><?= e($anggota['no_anggota']) ?></strong>
        </p>
        <?php endif; ?>
    </div>
    <a href="<?= url('anggota') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<form method="POST"
      action="<?= url('anggota?action=save' . ($isEdit ? '&id=' . $anggota['id'] : '')) ?>"
      enctype="multipart/form-data"
      id="formAnggota">
    <?= SecurityHelper::csrfField() ?>

    <div class="row g-4">
        <!-- Kolom Kiri: Data Utama -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-person-lines-fill me-2"></i>Data Identitas</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required
                                   placeholder="Nama lengkap sesuai KTP"
                                   value="<?= e($anggota['nama'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NIK (No. KTP)</label>
                            <input type="text" name="nik" class="form-control" maxlength="16"
                                   placeholder="16 digit NIK"
                                   value="<?= e($anggota['nik'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. HP / WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                <input type="text" name="no_hp" class="form-control"
                                       placeholder="08xxxxxxxxxx"
                                       value="<?= e($anggota['no_hp'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   placeholder="email@contoh.com"
                                   value="<?= e($anggota['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_masuk" class="form-control" required
                                   value="<?= e($anggota['tanggal_masuk'] ?? date('Y-m-d')) ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3"
                                      placeholder="Alamat lengkap sesuai KTP..."><?= e($anggota['alamat'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><i class="bi bi-info-circle me-2"></i>Status Keanggotaan</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select" id="selectStatus">
                                <option value="Aktif"       <?= ($anggota['status'] ?? 'Aktif') === 'Aktif'       ? 'selected' : '' ?>>Aktif</option>
                                <option value="Tidak Aktif" <?= ($anggota['status'] ?? '') === 'Tidak Aktif'       ? 'selected' : '' ?>>Tidak Aktif</option>
                                <option value="Keluar"      <?= ($anggota['status'] ?? '') === 'Keluar'            ? 'selected' : '' ?>>Keluar</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="wrapperTglKeluar"
                             style="<?= in_array($anggota['status'] ?? '', ['Keluar','Tidak Aktif']) ? '' : 'display:none;' ?>">
                            <label class="form-label">Tanggal Keluar / Nonaktif</label>
                            <input type="date" name="tanggal_keluar" class="form-control"
                                   value="<?= e($anggota['tanggal_keluar'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"
                                      placeholder="Catatan tambahan..."><?= e($anggota['keterangan'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Foto -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-camera-fill me-2"></i>Foto Anggota</div>
                <div class="card-body text-center">
                    <div id="previewContainer" class="mb-3">
                        <?php if ($isEdit && !empty($anggota['foto'])): ?>
                        <img src="<?= url('uploads/foto_anggota/' . e($anggota['foto'])) ?>"
                             id="fotoPreview" class="rounded-circle object-fit-cover border"
                             width="120" height="120" alt="Foto">
                        <?php else: ?>
                        <div id="fotoPlaceholder"
                             class="rounded-circle bg-primary bg-opacity-10 border d-flex align-items-center
                                    justify-content-center mx-auto"
                             style="width:120px;height:120px;">
                            <i class="bi bi-person-fill text-primary" style="font-size:3rem;"></i>
                        </div>
                        <img id="fotoPreview" class="rounded-circle object-fit-cover border d-none"
                             width="120" height="120" alt="Preview">
                        <?php endif; ?>
                    </div>
                    <input type="file" name="foto" class="form-control form-control-sm"
                           accept="image/jpeg,image/png,image/gif" id="inputFoto">
                    <div class="form-text mt-1">JPG/PNG, maks 2MB. Ukuran ideal: 200×200 px.</div>
                </div>
            </div>

            <!-- Info Nomor Anggota -->
            <div class="card border-info">
                <div class="card-body small">
                    <div class="fw-semibold text-info mb-1">
                        <i class="bi bi-hash me-1"></i>Nomor Anggota
                    </div>
                    <?php if ($isEdit): ?>
                    <div class="font-monospace fs-5 fw-bold text-primary">
                        <?= e($anggota['no_anggota']) ?>
                    </div>
                    <div class="text-muted">Terdaftar: <?= tanggalIndonesia($anggota['tanggal_masuk']) ?></div>
                    <?php else: ?>
                    <div class="text-muted">
                        Nomor anggota akan dibuat otomatis dengan format
                        <span class="font-monospace">AGT-<?= date('Y') ?>-XXXXXX</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="col-12">
            <hr>
            <div class="d-flex gap-2 justify-content-end">
                <a href="<?= url('anggota') ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle-fill me-1"></i>
                    <?= $isEdit ? 'Simpan Perubahan' : 'Daftarkan Anggota' ?>
                </button>
            </div>
        </div>
    </div>
</form>

<?php
$inlineScript = <<<'JS'
// Preview foto sebelum upload
document.getElementById('inputFoto').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        const preview     = document.getElementById('fotoPreview');
        const placeholder = document.getElementById('fotoPlaceholder');
        preview.src       = e.target.result;
        preview.classList.remove('d-none');
        if (placeholder) placeholder.classList.add('d-none');
    };
    reader.readAsDataURL(file);
});

// Tampilkan/sembunyikan tanggal keluar berdasarkan status
document.getElementById('selectStatus').addEventListener('change', function () {
    const wrapper = document.getElementById('wrapperTglKeluar');
    wrapper.style.display = ['Keluar','Tidak Aktif'].includes(this.value) ? '' : 'none';
});
JS;
?>
