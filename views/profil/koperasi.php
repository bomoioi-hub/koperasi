<?php
/**
 * View: Profil Koperasi
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-building me-2 text-success"></i>Profil Koperasi</h4>
        <p class="text-muted mb-0 small">Data identitas koperasi yang tampil di laporan dan kwitansi.</p>
    </div>
</div>

<?php showFlash(); ?>

<form method="POST" action="<?= url('profil') ?>" enctype="multipart/form-data">
    <?= SecurityHelper::csrfField() ?>

    <div class="row g-4">
        <!-- Kolom Kiri -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-info-circle me-2"></i>Identitas Koperasi</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Koperasi <span class="text-danger">*</span></label>
                            <input type="text" name="nama_koperasi" class="form-control" required
                                   value="<?= e($profil['nama_koperasi'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" class="form-control" rows="2"><?= e($profil['alamat'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" class="form-control"
                                   value="<?= e($profil['telepon'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= e($profil['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Website</label>
                            <input type="text" name="website" class="form-control"
                                   placeholder="https://..."
                                   value="<?= e($profil['website'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Berdiri</label>
                            <input type="date" name="tanggal_berdiri" class="form-control"
                                   value="<?= e($profil['tanggal_berdiri'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Moto / Tagline</label>
                            <input type="text" name="moto" class="form-control"
                                   placeholder="Contoh: Bersama Menuju Kesejahteraan"
                                   value="<?= e($profil['moto'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Badan Hukum</label>
                            <input type="text" name="no_badan_hukum" class="form-control"
                                   value="<?= e($profil['no_badan_hukum'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">NPWP</label>
                            <input type="text" name="npwp" class="form-control"
                                   placeholder="00.000.000.0-000.000"
                                   value="<?= e($profil['npwp'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Logo & Stempel -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-image me-2"></i>Logo Koperasi</div>
                <div class="card-body text-center">
                    <?php if (!empty($profil['logo'])): ?>
                    <img src="<?= url('uploads/logo/' . e($profil['logo'])) ?>"
                         class="rounded mb-3" style="max-height:100px;max-width:100%;" alt="Logo">
                    <?php else: ?>
                    <div class="border rounded d-flex align-items-center justify-content-center mb-3"
                         style="height:100px;background:#f8f9fa;">
                        <i class="bi bi-image text-muted fs-1"></i>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="logo" class="form-control form-control-sm"
                           accept="image/jpeg,image/png,image/gif">
                    <div class="form-text">JPG/PNG/GIF, maks 2MB. Ukuran ideal: 200×200 px.</div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><i class="bi bi-patch-check me-2"></i>Stempel Digital</div>
                <div class="card-body text-center">
                    <?php if (!empty($profil['stempel'])): ?>
                    <img src="<?= url('uploads/stempel/' . e($profil['stempel'])) ?>"
                         class="rounded mb-3" style="max-height:100px;max-width:100%;" alt="Stempel">
                    <?php else: ?>
                    <div class="border rounded d-flex align-items-center justify-content-center mb-3 border-dashed"
                         style="height:100px;background:#f8f9fa;border-style:dashed!important;">
                        <div class="text-muted small">Stempel belum diunggah</div>
                    </div>
                    <?php endif; ?>
                    <input type="file" name="stempel" class="form-control form-control-sm"
                           accept="image/jpeg,image/png">
                    <div class="form-text">PNG transparan direkomendasikan. Maks 2MB.</div>
                </div>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="col-12">
            <div class="d-flex gap-2 justify-content-end">
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-circle-fill me-2"></i>Simpan Profil
                </button>
            </div>
        </div>
    </div>
</form>
