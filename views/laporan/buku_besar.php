<?php
/**
 * Controller: Laporan Buku Besar
 * Dipanggil dari LaporanController dengan $segment = 'buku-besar'
 *
 * Variabel yang diharapkan tersedia (dari controller):
 *   $dari, $sampai, $profil, $rekenings, $dataPerRekening, $periodeLabel
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-journal-bookmark-fill me-2 text-dark"></i>Laporan Buku Besar
        </h4>
        <p class="text-muted mb-0 small">
            Periode: <strong><?= tanggalIndonesia($dari) ?></strong> s/d <strong><?= tanggalIndonesia($sampai) ?></strong>
        </p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i>Cetak
        </button>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="<?= url('laporan') ?>">
            <input type="hidden" name="tipe" value="buku-besar">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm"
                           value="<?= e($dari) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm"
                           value="<?= e($sampai) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Rekening</label>
                    <select name="id_rekening" class="form-select form-select-sm">
                        <option value="">Semua Rekening</option>
                        <?php foreach ($rekenings as $r): ?>
                        <option value="<?= $r['id'] ?>"
                            <?= ($idRekening ?? '') == $r['id'] ? 'selected' : '' ?>>
                            <?= e($r['nama_rekening']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark btn-sm w-100">
                        <i class="bi bi-search me-1"></i>Tampilkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Kop Surat Cetak -->
<div class="d-none print-kop text-center mb-4 pb-3 border-bottom">
    <h5 class="fw-bold"><?= e($profil['nama_koperasi'] ?? '') ?></h5>
    <div class="small"><?= e($profil['alamat'] ?? '') ?></div>
    <h6 class="mt-3 fw-bold text-uppercase">BUKU BESAR</h6>
    <div class="small">Periode: <?= tanggalIndonesia($dari) ?> s/d <?= tanggalIndonesia($sampai) ?></div>
</div>

<?php foreach ($dataPerRekening as $namaRek => $data): ?>
<!-- Buku Besar per Rekening -->
<div class="card mb-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <span>
            <i class="bi bi-wallet2 me-2"></i>
            <strong><?= e($namaRek) ?></strong>
        </span>
        <span class="small">
            Saldo Awal: <strong><?= rupiahFormat((float)($data['saldo_awal'] ?? 0)) ?></strong>
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="110">Tanggal</th>
                        <th>Keterangan</th>
                        <th>Ref.</th>
                        <th class="text-end text-success">Debit (Masuk)</th>
                        <th class="text-end text-danger">Kredit (Keluar)</th>
                        <th class="text-end">Saldo</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris saldo awal -->
                    <tr class="table-secondary">
                        <td class="small"><?= tanggalIndonesia($dari) ?></td>
                        <td class="small fw-semibold" colspan="2">Saldo Awal</td>
                        <td class="text-end">—</td>
                        <td class="text-end">—</td>
                        <td class="text-end fw-bold"><?= rupiahFormat((float)($data['saldo_awal'] ?? 0)) ?></td>
                    </tr>

                    <?php if (empty($data['transaksi'])): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3 small">
                            Tidak ada transaksi pada rekening ini dalam periode yang dipilih.
                        </td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($data['transaksi'] as $t): ?>
                    <tr>
                        <td class="small"><?= tanggalIndonesia($t['tanggal']) ?></td>
                        <td class="small"><?= e($t['keterangan']) ?></td>
                        <td class="small font-monospace text-muted"><?= e($t['nomor']) ?></td>
                        <td class="text-end small <?= $t['jenis'] === 'Pemasukan' ? 'fw-semibold text-success' : 'text-muted' ?>">
                            <?= $t['jenis'] === 'Pemasukan' ? rupiahFormat((float)$t['nominal']) : '—' ?>
                        </td>
                        <td class="text-end small <?= $t['jenis'] === 'Pengeluaran' ? 'fw-semibold text-danger' : 'text-muted' ?>">
                            <?= $t['jenis'] === 'Pengeluaran' ? rupiahFormat((float)$t['nominal']) : '—' ?>
                        </td>
                        <td class="text-end small fw-bold
                            <?= (float)$t['saldo_berjalan'] >= 0 ? 'text-primary' : 'text-danger' ?>">
                            <?= rupiahFormat((float)$t['saldo_berjalan']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>

                    <!-- Baris saldo akhir -->
                    <tr class="table-dark text-white fw-bold">
                        <td colspan="3" class="text-end small">Saldo Akhir Periode</td>
                        <td class="text-end small text-success-emphasis">
                            <?= rupiahFormat((float)($data['total_masuk'] ?? 0)) ?>
                        </td>
                        <td class="text-end small text-danger-emphasis">
                            <?= rupiahFormat((float)($data['total_keluar'] ?? 0)) ?>
                        </td>
                        <td class="text-end small text-warning">
                            <?= rupiahFormat((float)($data['saldo_akhir'] ?? 0)) ?>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php if (empty($dataPerRekening)): ?>
<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>
    Tidak ada data transaksi dalam periode yang dipilih.
</div>
<?php endif; ?>

<style>
@media print {
    .no-print { display: none !important; }
    .print-kop { display: block !important; }
    .card { box-shadow: none !important; border: 1px solid #ccc !important; page-break-inside: avoid; }
    @page { margin: 10mm; size: A4 landscape; }
}
</style>
