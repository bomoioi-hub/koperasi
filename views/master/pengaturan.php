<?php
/**
 * View: Pengaturan Sistem
 */
?>

<div class="page-head">
    <div>
        <h1 class="page-title">Pengaturan sistem</h1>
        <p class="page-sub">Konfigurasi umum aplikasi SiKUAN.</p>
    </div>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <form method="POST" action="<?= url('master?modul=pengaturan&action=save') ?>">
            <?= SecurityHelper::csrfField() ?>

            <div class="card mb-4">
                <div class="card-header">Pengaturan umum</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama aplikasi</label>
                            <input type="text" name="nama_aplikasi" class="form-control"
                                   value="<?= e($pengaturan['nama_aplikasi'] ?? 'SiKUAN') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Session timeout (detik)</label>
                            <input type="number" name="session_timeout" class="form-control"
                                   min="300" max="86400"
                                   value="<?= e($pengaturan['session_timeout'] ?? 3600) ?>">
                            <div class="form-text">3600 = 1 jam. Pengguna otomatis logout jika tidak aktif.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Saldo minimum peringatan (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="saldo_minimum_warning" class="form-control"
                                       data-rupiah
                                       value="<?= number_format((float)($pengaturan['saldo_minimum_warning'] ?? 5000000), 0, ',', '.') ?>">
                            </div>
                            <div class="form-text">Notifikasi muncul jika saldo di bawah nilai ini.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nominal pengeluaran besar (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="text" name="nominal_besar_warning" class="form-control"
                                       data-rupiah
                                       value="<?= number_format((float)($pengaturan['nominal_besar_warning'] ?? 10000000), 0, ',', '.') ?>">
                            </div>
                            <div class="form-text">Pengeluaran di atas nilai ini dianggap transaksi besar.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Read-only -->
            <div class="card mb-4 border-info">
                <div class="card-header">
                    Informasi sistem
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <?php
                        $sysInfo = [
                            'Versi Aplikasi'  => $pengaturan['versi']       ?? '2.0',
                            'Timezone'        => $pengaturan['timezone']     ?? 'Asia/Jakarta',
                            'PHP Version'     => PHP_VERSION,
                            'Database'        => DB_NAME,
                            'Environment'     => APP_ENV,
                        ];
                        foreach ($sysInfo as $label => $val):
                        ?>
                        <div class="col-md-6 d-flex justify-content-between border-bottom py-1">
                            <span class="text-muted small"><?= $label ?></span>
                            <span class="small fw-semibold font-monospace"><?= e($val) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <button type="reset" class="btn btn-outline-secondary">Reset</button>
                <button type="submit" class="btn btn-dark px-4">
                    <i class="bi bi-check-circle me-1"></i>Simpan pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
