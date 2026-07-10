<?php
/**
 * View: Daftar Kwitansi
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-receipt-cutoff me-2 text-primary"></i>Daftar Kwitansi
        </h4>
        <p class="text-muted mb-0 small">
            Seluruh kwitansi yang telah diterbitkan. Setiap kwitansi memiliki QR code verifikasi.
        </p>
    </div>
</div>

<?php showFlash(); ?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('kwitansi') ?>">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm"
                           value="<?= e($dari ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm"
                           value="<?= e($sampai ?? '') ?>">
                </div>
                <div class="col-md-5">
                    <label class="form-label small">Pencarian</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="No. kwitansi, tujuan, no. pengeluaran..."
                           value="<?= e($search ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="<?= url('kwitansi') ?>" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-x"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Kwitansi -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>
        Data Kwitansi
        <span class="badge bg-secondary ms-1"><?= count($daftarKwitansi) ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover dt-table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>No. Kwitansi</th>
                        <th>No. Pengeluaran</th>
                        <th>Tanggal</th>
                        <th>Keperluan</th>
                        <th class="text-end">Nominal</th>
                        <th>Kasir</th>
                        <th class="text-center">Cetak</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarKwitansi)): ?>
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-receipt fs-2 d-block mb-2 opacity-25"></i>
                        Belum ada kwitansi yang diterbitkan.
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($daftarKwitansi as $i => $k): ?>
                <tr>
                    <td class="text-muted small"><?= $i+1 ?></td>
                    <td>
                        <span class="font-monospace fw-bold text-primary small">
                            <?= e($k['no_kwitansi']) ?>
                        </span>
                    </td>
                    <td class="small font-monospace text-muted"><?= e($k['no_pengeluaran']) ?></td>
                    <td class="small"><?= tanggalIndonesia($k['tanggal']) ?></td>
                    <td class="small"><?= e(truncate($k['tujuan'], 40)) ?></td>
                    <td class="text-end fw-bold text-danger small">
                        <?= rupiahFormat((float)$k['nominal']) ?>
                    </td>
                    <td class="small text-muted"><?= e($k['nama_kasir']) ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?= $k['jumlah_cetak'] > 0 ? 'success' : 'secondary' ?>-subtle
                              text-<?= $k['jumlah_cetak'] > 0 ? 'success' : 'secondary' ?>-emphasis small">
                            <?= $k['jumlah_cetak'] ?>x
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('kwitansi?action=cetak&no=' . urlencode($k['no_kwitansi'])) ?>"
                               target="_blank"
                               class="btn btn-outline-primary" title="Cetak Kwitansi">
                                <i class="bi bi-printer-fill"></i>
                            </a>
                            <a href="<?= url('kwitansi?action=verifikasi&kode=' . urlencode($k['no_kwitansi'])) ?>"
                               target="_blank"
                               class="btn btn-outline-success" title="Halaman Verifikasi QR">
                                <i class="bi bi-qr-code"></i>
                            </a>
                            <a href="<?= url('pengeluaran?action=detail&id=' . $k['id_pengeluaran']) ?>"
                               class="btn btn-outline-secondary" title="Lihat Pengeluaran">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
