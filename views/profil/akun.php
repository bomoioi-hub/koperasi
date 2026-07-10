<?php
/**
 * View: Profil Akun Pengguna
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-person-circle me-2 text-primary"></i>Profil Saya</h4>
        <p class="text-muted mb-0 small">Kelola informasi akun dan identitas digital Anda.</p>
    </div>
</div>

<?php showFlash(); ?>

<div class="row g-4">
    <!-- Kartu Avatar -->
    <div class="col-lg-3">
        <div class="card text-center mb-4">
            <div class="card-body py-4">
                <?php if (!empty($user['foto'])): ?>
                <img src="<?= url('uploads/foto_user/' . e($user['foto'])) ?>"
                     class="rounded-circle object-fit-cover border border-3 border-primary mb-3"
                     width="90" height="90" id="fotoAkun" alt="Foto">
                <?php else: ?>
                <div class="rounded-circle bg-primary bg-opacity-10 border border-3 border-primary
                            d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:90px;height:90px;" id="avatarPlaceholder">
                    <span class="text-primary fw-bold fs-2">
                        <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                    </span>
                </div>
                <img id="fotoAkun" class="rounded-circle object-fit-cover border border-3 border-primary d-none"
                     width="90" height="90" alt="">
                <?php endif; ?>

                <div class="fw-bold"><?= e($user['nama']) ?></div>
                <div class="small text-muted">@<?= e($user['username']) ?></div>
                <div class="mt-2">
                    <span class="badge bg-primary-subtle text-primary-emphasis">
                        <?= e($user['nama_role']) ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Tanda Tangan Digital -->
        <div class="card">
            <div class="card-header small"><i class="bi bi-pen me-1"></i>Tanda Tangan Digital</div>
            <div class="card-body text-center p-3">
                <?php if (!empty($user['tanda_tangan'])): ?>
                <div class="border rounded p-2 mb-2 bg-light">
                    <img src="<?= url('uploads/tanda_tangan/' . e($user['tanda_tangan'])) ?>"
                         style="max-height:60px;max-width:100%;" alt="TTD" id="ttdPreview">
                </div>
                <?php else: ?>
                <div class="border rounded p-3 mb-2 text-muted small">
                    <i class="bi bi-pen d-block fs-3 mb-1 opacity-25"></i>
                    Belum ada tanda tangan
                </div>
                <img id="ttdPreview" class="d-none border rounded p-2 mb-2" style="max-height:60px;" alt="">
                <?php endif; ?>
                <div class="small text-muted">Upload PNG transparan. Muncul di kwitansi jika posisi Anda terdaftar sebagai pengurus.</div>
            </div>
        </div>
    </div>

    <!-- Form Edit -->
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header"><i class="bi bi-person-lines-fill me-2"></i>Edit Informasi Akun</div>
            <div class="card-body">
                <form method="POST" action="<?= url('profil?action=akun') ?>" enctype="multipart/form-data">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required
                                   value="<?= e($user['nama']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control bg-light" disabled
                                   value="<?= e($user['username']) ?>">
                            <div class="form-text">Username tidak dapat diubah sendiri.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= e($user['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="telepon" class="form-control"
                                   value="<?= e($user['telepon'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Profil</label>
                            <input type="file" name="foto" class="form-control form-control-sm"
                                   accept="image/jpeg,image/png" id="inputFotoAkun">
                            <div class="form-text">JPG/PNG, maks 2MB.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Upload Tanda Tangan Digital</label>
                            <input type="file" name="tanda_tangan" class="form-control form-control-sm"
                                   accept="image/jpeg,image/png" id="inputTtd">
                            <div class="form-text">PNG transparan disarankan, maks 2MB.</div>
                        </div>
                    </div>

                    <hr class="mt-4">

                    <!-- Info read-only -->
                    <div class="row g-2 mb-4">
                        <div class="col-12">
                            <div class="small text-muted fw-semibold mb-2">Informasi Akun</div>
                        </div>
                        <div class="col-md-4 d-flex justify-content-between border-bottom pb-1">
                            <span class="text-muted small">Role</span>
                            <span class="fw-semibold small"><?= e($user['nama_role']) ?></span>
                        </div>
                        <div class="col-md-4 d-flex justify-content-between border-bottom pb-1">
                            <span class="text-muted small">Status</span>
                            <span><?= statusBadge($user['status'] ? 'Aktif' : 'Tidak Aktif') ?></span>
                        </div>
                        <div class="col-md-4 d-flex justify-content-between border-bottom pb-1">
                            <span class="text-muted small">Login Terakhir</span>
                            <span class="small"><?= $user['last_login'] ? datetimeIndonesia($user['last_login']) : 'Belum pernah' ?></span>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-between align-items-center">
                        <a href="<?= url('profil?action=ganti-password') ?>" class="btn btn-outline-warning btn-sm">
                            <i class="bi bi-key-fill me-1"></i>Ganti Password
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<'JS'
// Preview foto akun
document.getElementById('inputFotoAkun').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img  = document.getElementById('fotoAkun');
        const ph   = document.getElementById('avatarPlaceholder');
        img.src    = e.target.result;
        img.classList.remove('d-none');
        if (ph) ph.classList.add('d-none');
    };
    reader.readAsDataURL(file);
});

// Preview tanda tangan
document.getElementById('inputTtd').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('ttdPreview');
        img.src   = e.target.result;
        img.classList.remove('d-none');
    };
    reader.readAsDataURL(file);
});
JS;
?>
