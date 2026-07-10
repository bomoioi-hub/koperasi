<?php
/**
 * View: Form Tambah / Edit Pengguna
 */
$isEdit = !empty($user);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-person-<?= $isEdit ? 'gear' : 'plus-fill' ?> me-2 text-primary"></i>
            <?= $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' ?>
        </h4>
    </div>
    <a href="<?= url('users') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php showFlash(); ?>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Form Data Pengguna -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person-lines-fill me-2"></i>Data Pengguna</div>
            <div class="card-body">
                <form method="POST"
                      action="<?= url('users?action=save' . ($isEdit ? '&id=' . $user['id'] : '')) ?>"
                      enctype="multipart/form-data">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control" required
                                   value="<?= e($user['nama'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-at"></i></span>
                                <input type="text" name="username" class="form-control" required
                                       autocomplete="off"
                                       value="<?= e($user['username'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role / Jabatan <span class="text-danger">*</span></label>
                            <select name="id_role" class="form-select" required>
                                <option value="">— Pilih Role —</option>
                                <?php foreach ($daftarRoles as $r): ?>
                                <?php
                                // Admin utama (ID 1) tidak bisa diganti rolenya
                                $disabled = ($isEdit && $user['id'] === 1 && $r['kode_role'] !== 'admin') ? 'disabled' : '';
                                ?>
                                <option value="<?= $r['id'] ?>" <?= $disabled ?>
                                    <?= ($user['id_role'] ?? '') == $r['id'] ? 'selected' : '' ?>>
                                    <?= e($r['nama_role']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="<?= e($user['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Identitas (NIP/NIK)</label>
                            <input type="text" name="no_identitas" class="form-control"
                                   value="<?= e($user['no_identitas'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="telepon" class="form-control"
                                   value="<?= e($user['telepon'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select"
                                    <?= ($isEdit && $user['id'] == 1) ? 'disabled' : '' ?>>
                                <option value="1" <?= ($user['status'] ?? 1) == 1 ? 'selected' : '' ?>>Aktif</option>
                                <option value="0" <?= ($user['status'] ?? 1) == 0 ? 'selected' : '' ?>>Nonaktif</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Foto Profil</label>
                            <input type="file" name="foto" class="form-control form-control-sm"
                                   accept="image/jpeg,image/png">
                            <?php if ($isEdit && !empty($user['foto'])): ?>
                            <div class="mt-2">
                                <img src="<?= url('uploads/foto_user/' . e($user['foto'])) ?>"
                                     class="rounded-circle border" width="40" height="40" alt="">
                                <small class="text-muted ms-1">Foto saat ini</small>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Password (wajib baru, opsional edit) -->
                        <div class="col-12 mt-2">
                            <hr>
                            <label class="form-label fw-semibold">
                                <?= $isEdit ? 'Ganti Password (kosongkan jika tidak ingin mengubah)' : 'Password Baru *' ?>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Password <?= $isEdit ? '' : '<span class="text-danger">*</span>' ?></label>
                            <input type="password" name="password" class="form-control"
                                   <?= !$isEdit ? 'required minlength="8"' : '' ?>
                                   autocomplete="new-password"
                                   placeholder="<?= $isEdit ? 'Kosongkan jika tidak mengubah' : 'Min. 8 karakter' ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Konfirmasi Password</label>
                            <input type="password" name="password_konfirm" class="form-control"
                                   autocomplete="new-password"
                                   placeholder="Ulangi password">
                        </div>
                    </div>

                    <hr class="mt-4">
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="<?= url('users') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Pengguna' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Panel Reset Password (hanya saat edit) -->
    <?php if ($isEdit): ?>
    <div class="col-lg-4">
        <div class="card border-warning mb-4">
            <div class="card-header bg-warning bg-opacity-10">
                <i class="bi bi-key-fill me-2 text-warning"></i>Reset Password
            </div>
            <div class="card-body">
                <p class="small text-muted">
                    Reset password pengguna <strong><?= e($user['nama']) ?></strong>
                    ke password baru secara langsung.
                </p>
                <form method="POST"
                      action="<?= url('users?action=reset-password&id=' . $user['id']) ?>"
                      onsubmit="return confirm('Reset password pengguna ini?')">
                    <?= SecurityHelper::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label small">Password Baru</label>
                        <input type="password" name="new_password" class="form-control form-control-sm"
                               required minlength="8" placeholder="Min. 8 karakter">
                    </div>
                    <button type="submit" class="btn btn-warning btn-sm w-100">
                        <i class="bi bi-arrow-repeat me-1"></i>Reset Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Info User -->
        <div class="card">
            <div class="card-body small text-muted">
                <div class="fw-semibold mb-2"><i class="bi bi-clock-history me-1"></i>Informasi Akun</div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span>Login Terakhir</span>
                    <span class="fw-semibold">
                        <?= $user['last_login'] ? datetimeIndonesia($user['last_login']) : 'Belum pernah' ?>
                    </span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span>IP Terakhir</span>
                    <span class="font-monospace"><?= e($user['last_ip'] ?? '—') ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
