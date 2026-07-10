<?php
/**
 * View: Log Aktivitas (Audit Trail)
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-clock-history me-2 text-secondary"></i>Log Aktivitas
        </h4>
        <p class="text-muted mb-0 small">
            Rekaman seluruh aktivitas pengguna dalam sistem.
            Total: <strong><?= number_format($totalLog) ?></strong> entri.
        </p>
    </div>
    <a href="<?= url('laporan') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-file-earmark-bar-graph me-1"></i>Ke Laporan
    </a>
</div>

<?php showFlash(); ?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('audit') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Dari</label>
                    <input type="date" name="dari" class="form-control form-control-sm" value="<?= e($dari) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sampai</label>
                    <input type="date" name="sampai" class="form-control form-control-sm" value="<?= e($sampai) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Modul</label>
                    <select name="modul" class="form-select form-select-sm">
                        <option value="">Semua Modul</option>
                        <?php foreach ($modulList as $m): ?>
                        <option value="<?= e($m['modul']) ?>" <?= $modul === $m['modul'] ? 'selected' : '' ?>>
                            <?= e($m['modul']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Aksi</label>
                    <select name="aksi" class="form-select form-select-sm">
                        <option value="">Semua Aksi</option>
                        <?php foreach ($aksiList as $a): ?>
                        <option value="<?= e($a['aksi']) ?>" <?= $aksi === $a['aksi'] ? 'selected' : '' ?>>
                            <?= e($a['aksi']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Cari Pengguna / Keterangan</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Nama pengguna atau keterangan..."
                           value="<?= e($search) ?>">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Log -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>Log Aktivitas (<?= number_format($totalLog) ?> total)</span>
        <small class="text-muted">Halaman <?= $page ?> dari <?= $totalPage ?></small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th width="160">Waktu</th>
                        <th>Pengguna</th>
                        <th width="90">Aksi</th>
                        <th>Modul</th>
                        <th>Keterangan</th>
                        <th>IP Address</th>
                        <th width="60" class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($logs)): ?>
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada log aktivitas dalam periode ini.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($logs as $log): ?>
                <?php
                    $aksiColor = match($log['aksi']) {
                        'login'         => 'success',
                        'logout'        => 'secondary',
                        'tambah'        => 'primary',
                        'edit'          => 'warning',
                        'hapus'         => 'danger',
                        'cetak'         => 'info',
                        'approval'      => 'purple',
                        'backup'        => 'dark',
                        'restore'       => 'danger',
                        'login_gagal'   => 'danger',
                        default         => 'secondary'
                    };
                ?>
                <tr>
                    <td class="small text-muted"><?= datetimeIndonesia($log['created_at']) ?></td>
                    <td>
                        <div class="small fw-semibold"><?= e($log['nama_user'] ?? 'Sistem') ?></div>
                        <div class="text-muted" style="font-size:.73rem;"><?= e($log['nama_role'] ?? '') ?></div>
                    </td>
                    <td>
                        <span class="badge bg-<?= $aksiColor ?> text-uppercase" style="font-size:.68rem;">
                            <?= e($log['aksi']) ?>
                        </span>
                    </td>
                    <td class="small">
                        <code><?= e($log['modul']) ?></code>
                        <?php if ($log['id_referensi']): ?>
                        <span class="text-muted">#{<?= e($log['id_referensi']) ?>}</span>
                        <?php endif; ?>
                    </td>
                    <td class="small text-muted"><?= e(truncate($log['keterangan'] ?? '', 60)) ?></td>
                    <td class="small font-monospace text-muted"><?= e($log['ip_address'] ?? '') ?></td>
                    <td class="text-center">
                        <?php if ($log['data_lama'] || $log['data_baru']): ?>
                        <button class="btn btn-xs btn-outline-secondary"
                                style="font-size:.72rem;padding:2px 6px;"
                                data-bs-toggle="modal"
                                data-bs-target="#modalDetail"
                                data-lama='<?= htmlspecialchars($log['data_lama'] ?? '{}') ?>'
                                data-baru='<?= htmlspecialchars($log['data_baru'] ?? '{}') ?>'
                                data-info="<?= e($log['aksi'] . ' ' . $log['modul']) ?>">
                            <i class="bi bi-eye-fill"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paginasi -->
    <?php if ($totalPage > 1): ?>
    <div class="card-footer d-flex justify-content-between align-items-center">
        <small class="text-muted">
            Menampilkan <?= (($page-1)*$perPage)+1 ?>–<?= min($page*$perPage, $totalLog) ?>
            dari <?= number_format($totalLog) ?> entri
        </small>
        <nav>
            <ul class="pagination pagination-sm mb-0">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page-1])) ?>">
                        &laquo;
                    </a>
                </li>
                <?php endif; ?>

                <?php
                $start = max(1, $page-2);
                $end   = min($totalPage, $page+2);
                for ($p = $start; $p <= $end; $p++):
                ?>
                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>">
                        <?= $p ?>
                    </a>
                </li>
                <?php endfor; ?>

                <?php if ($page < $totalPage): ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $page+1])) ?>">
                        &raquo;
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Detail Data Perubahan -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="modalDetailTitle">Detail Perubahan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Data Sebelum</label>
                        <pre class="bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded p-3
                                    small text-danger-emphasis overflow-auto" style="max-height:300px;"
                             id="dataLamaPre"></pre>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted text-uppercase">Data Sesudah</label>
                        <pre class="bg-success bg-opacity-10 border border-success border-opacity-25 rounded p-3
                                    small text-success-emphasis overflow-auto" style="max-height:300px;"
                             id="dataBaruPre"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<'JS'
// Isi modal detail dengan data JSON terformat
document.getElementById('modalDetail').addEventListener('show.bs.modal', function (e) {
    const btn  = e.relatedTarget;
    const lama = btn.dataset.lama || '{}';
    const baru = btn.dataset.baru || '{}';
    const info = btn.dataset.info || '';

    document.getElementById('modalDetailTitle').textContent = 'Detail: ' + info;

    function prettyJSON(str) {
        try {
            return JSON.stringify(JSON.parse(str), null, 2);
        } catch { return str || '(kosong)'; }
    }

    document.getElementById('dataLamaPre').textContent = prettyJSON(lama);
    document.getElementById('dataBaruPre').textContent = prettyJSON(baru);
});
JS;
?>
