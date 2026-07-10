<?php
/**
 * View: Laporan Arus Kas
 * Menampilkan seluruh arus masuk dan keluar dalam periode tertentu
 * beserta saldo berjalan (running balance).
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-arrow-left-right me-2 text-primary"></i>Laporan Arus Kas
        </h4>
        <p class="text-muted mb-0 small">
            Periode: <?= tanggalIndonesia($dari) ?> s/d <?= tanggalIndonesia($sampai) ?>
        </p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
        <a href="<?= url('laporan/arus-kas/excel?dari=' . $dari . '&sampai=' . $sampai) ?>"
           class="btn btn-sm btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i>Excel
        </a>
    </div>
</div>

<!-- Filter Periode -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= url('laporan') ?>">
            <input type="hidden" name="tipe" value="arus-kas">
            <div class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm"
                           value="<?= e($dari) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm"
                           value="<?= e($sampai) ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-filter me-1"></i>Tampilkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 bg-light">
            <div class="card-body text-center py-3">
                <div class="small text-muted">Saldo Awal</div>
                <div class="fw-bold"><?= rupiahFormat((float)$saldoAwal) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center py-3">
                <div class="small text-muted">Total Pemasukan</div>
                <div class="fw-bold text-success"><?= rupiahFormat($totalMasuk) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center py-3">
                <div class="small text-muted">Total Pengeluaran</div>
                <div class="fw-bold text-danger"><?= rupiahFormat($totalKeluar) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body text-center py-3">
                <div class="small text-muted">Saldo Akhir</div>
                <div class="fw-bold text-primary"><?= rupiahFormat($saldoAkhir) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Kop Surat (hanya saat cetak) -->
<div class="print-only d-none mb-4">
    <div class="text-center border-bottom pb-3">
        <h5 class="fw-bold"><?= e($profil['nama_koperasi'] ?? '') ?></h5>
        <div class="small"><?= e($profil['alamat'] ?? '') ?></div>
        <h6 class="mt-3 fw-bold text-uppercase">LAPORAN ARUS KAS</h6>
        <div class="small">Periode: <?= tanggalIndonesia($dari) ?> s/d <?= tanggalIndonesia($sampai) ?></div>
    </div>
</div>

<!-- Tabel Arus Kas -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table me-2"></i>
        Detail Arus Kas (<?= count($arusKas) ?> transaksi)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0" id="tblArusKas">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Dokumen</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th class="text-end text-success">Pemasukan</th>
                        <th class="text-end text-danger">Pengeluaran</th>
                        <th class="text-end">Saldo Berjalan</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris saldo awal -->
                    <tr class="table-secondary fw-semibold">
                        <td colspan="6">SALDO AWAL</td>
                        <td class="text-end"><?= rupiahFormat((float)$saldoAwal) ?></td>
                    </tr>

                    <?php if (empty($arusKas)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Tidak ada transaksi dalam periode ini.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php
                    $tanggalSebelumnya = '';
                    foreach ($arusKas as $baris):
                        $isMasuk = $baris['jenis'] === 'Pemasukan';
                        // Baris pemisah per tanggal
                        if ($baris['tanggal'] !== $tanggalSebelumnya && $tanggalSebelumnya !== ''):
                    ?>
                    <tr class="table-light">
                        <td colspan="7" class="py-1"></td>
                    </tr>
                    <?php
                        endif;
                        $tanggalSebelumnya = $baris['tanggal'];
                    ?>
                    <tr class="<?= $isMasuk ? '' : 'table-danger bg-opacity-10' ?>">
                        <td class="small"><?= tanggalIndonesia($baris['tanggal']) ?></td>
                        <td class="small font-monospace">
                            <span class="badge bg-<?= $isMasuk ? 'success' : 'danger' ?>-subtle
                                  text-<?= $isMasuk ? 'success' : 'danger' ?>-emphasis">
                                <?= $isMasuk ? 'IN' : 'OUT' ?>
                            </span>
                            <?= e($baris['nomor']) ?>
                        </td>
                        <td class="small"><?= e($baris['kategori']) ?></td>
                        <td class="small text-muted"><?= e(truncate($baris['keterangan'] ?? '', 45)) ?></td>
                        <td class="text-end small <?= $isMasuk ? 'text-success fw-semibold' : 'text-muted' ?>">
                            <?= $isMasuk ? rupiahFormat((float)$baris['nominal']) : '—' ?>
                        </td>
                        <td class="text-end small <?= !$isMasuk ? 'text-danger fw-semibold' : 'text-muted' ?>">
                            <?= !$isMasuk ? rupiahFormat((float)$baris['nominal']) : '—' ?>
                        </td>
                        <td class="text-end small fw-semibold
                            <?= (float)$baris['saldo_berjalan'] >= 0 ? 'text-primary' : 'text-danger' ?>">
                            <?= rupiahFormat((float)$baris['saldo_berjalan']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Baris total akhir -->
                    <tr class="table-dark fw-bold">
                        <td colspan="4">SALDO AKHIR PERIODE</td>
                        <td class="text-end text-success"><?= rupiahFormat($totalMasuk) ?></td>
                        <td class="text-end text-danger"><?= rupiahFormat($totalKeluar) ?></td>
                        <td class="text-end text-warning"><?= rupiahFormat($saldoAkhir) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    .print-only { display: block !important; }
    .card { box-shadow: none; border: 1px solid #ccc; }
    @page { margin: 10mm; size: A4 landscape; }
}
</style>
