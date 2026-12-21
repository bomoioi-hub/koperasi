<?php
/**
 * View: Manajemen Pengguna
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Manajemen pengguna</h1>
        <p class="page-sub">Kelola akun dan hak akses seluruh pengguna sistem.</p>
    </div>
    <a href="<?= url('users?action=form') ?>" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Tambah pengguna
    </a>
</div>

<?php showFlash(); ?>

<!-- Statistik per Role -->
<div class="row g-3 mb-4">
    <?php
    $roleColors = [
        'Administrator' => 'danger',
        'Ketua'         => 'primary',
        'Sekretaris'    => 'info',
        'Bendahara'     => 'success',
        'Kasir'         => 'warning',
    ];
    foreach ($daftarRoles as $role):
        $jml   = $perRole[$role['nama_role']] ?? 0;
        $color = $roleColors[$role['nama_role']] ?? 'secondary';
    ?>
    <div class="col">
        <div class="card border-<?= $color ?> h-100">
            <div class="card-body stat-body">
                <div class="stat-value"><?= $jml ?></div>
                <div class="small text-muted"><?= e($role['nama_role']) ?></div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Tabel Pengguna -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar pengguna (<?= count($daftarUser) ?>)</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover dt-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="36">Foto</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Login terakhir</th>
                        <th>Status</th>
                        <th class="text-center no-sort" width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($daftarUser as $u): ?>
                <tr class="<?= !$u['status'] ? 'opacity-60' : '' ?>">
                    <td>
                        <?php if (!empty($u['foto'])): ?>
                        <img src="<?= url('uploads/foto_user/' . e($u['foto'])) ?>"
                             class="rounded-circle object-fit-cover border"
                             width="32" height="32" alt="">
                        <?php else: ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center
                                    bg-primary bg-opacity-10"
                             style="width:32px;height:32px;">
                            <span class="text-primary small fw-bold">
                                <?= strtoupper(substr($u['nama'], 0, 1)) ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td class="fw-semibold">
                        <?= e($u['nama']) ?>
                        <?php if ($u['id'] == $_SESSION['user_id']): ?>
                        <span class="badge bg-primary-subtle text-primary-emphasis ms-1" style="font-size:.65rem;">Anda</span>
                        <?php endif; ?>
                    </td>
                    <td class="font-monospace small"><?= e($u['username']) ?></td>
                    <td class="small text-muted"><?= e($u['email'] ?: '—') ?></td>
                    <td>
                        <?php
                        $color = $roleColors[$u['nama_role']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?>-emphasis">
                            <?= e($u['nama_role']) ?>
                        </span>
                    </td>
                    <td class="small text-muted">
                        <?= $u['last_login'] ? datetimeIndonesia($u['last_login']) : '—' ?>
                    </td>
                    <td>
                        <span class="badge bg-<?= $u['status'] ? 'success' : 'secondary' ?>">
                            <?= $u['status'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('users?action=form&id=' . $u['id']) ?>"
                               class="btn btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <?php if ($u['id'] !== 1 && $u['id'] != $_SESSION['user_id']): ?>
                            <a href="<?= url('users?action=toggle&id=' . $u['id']) ?>"
                               class="btn btn-outline-<?= $u['status'] ? 'secondary' : 'success' ?>"
                               title="<?= $u['status'] ? 'Nonaktifkan' : 'Aktifkan' ?>"
                               onclick="return confirm('<?= $u['status'] ? 'Nonaktifkan' : 'Aktifkan' ?> pengguna ini?')">
                                <i class="bi bi-<?= $u['status'] ? 'pause-circle' : 'play-circle' ?>-fill"></i>
                            </a>
                            <a href="<?= url('users?action=hapus&id=' . $u['id']) ?>"
                               class="btn btn-outline-danger"
                               data-confirm-delete="<?= e($u['nama']) ?>"
                               title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </a>
                            <?php else: ?>
                            <button class="btn btn-outline-secondary" disabled title="Akun terlindungi">
                                <i class="bi bi-shield-lock"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
