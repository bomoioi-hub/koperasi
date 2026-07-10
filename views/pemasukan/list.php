<?php
/**
 * View: Daftar Transaksi Pemasukan
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-arrow-down-circle-fill me-2 text-success"></i>Transaksi Pemasukan
        </h4>
        <p class="text-muted mb-0 small">
            Daftar seluruh pemasukan koperasi
        </p>
    </div>
    <?php if (hasRole(['admin', 'bendahara', 'kasir'])): ?>
    <a href="<?= url('pemasukan?action=form') ?>" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pemasukan
    </a>
    <?php endif; ?>
</div>

<?php showFlash(); ?>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-funnel-fill me-2"></i>Filter &amp; Pencarian
    </div>
    <div class="card-body">
        <form method="GET" action="<?= url('pemasukan') ?>">
            <input type="hidden" name="action" value="list">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control form-control-sm"
                           value="<?= e($filter['tanggal_dari']) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control form-control-sm"
                           value="<?= e($filter['tanggal_sampai']) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($kategoris as $k): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= $filter['id_kategori'] == $k['id'] ? 'selected' : '' ?>>
                            <?= e($k['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        <option value="Dikonfirmasi" <?= $filter['status'] === 'Dikonfirmasi' ? 'selected' : '' ?>>Dikonfirmasi</option>
                        <option value="Draft"        <?= $filter['status'] === 'Draft'        ? 'selected' : '' ?>>Draft</option>
                        <option value="Batal"        <?= $filter['status'] === 'Batal'        ? 'selected' : '' ?>>Batal</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Pencarian</label>
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="No. transaksi / keterangan..."
                           value="<?= e($filter['search']) ?>">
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

<!-- Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body py-3 text-center">
                <div class="fs-5 fw-bold text-success"><?= count($daftarPemasukan) ?></div>
                <div class="small text-muted">Total Transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body py-3 text-center">
                <div class="fs-5 fw-bold text-success"><?= rupiahFormat((float)$totalNominal) ?></div>
                <div class="small text-muted">Total Nominal</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body py-3 text-center">
                <?php
                $dikonfirmasi = count(array_filter($daftarPemasukan, fn($t) => $t['status'] === 'Dikonfirmasi'));
                ?>
                <div class="fs-5 fw-bold text-primary"><?= $dikonfirmasi ?></div>
                <div class="small text-muted">Dikonfirmasi</div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Pemasukan -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>Data Pemasukan</span>
        <div class="d-flex gap-2">
            <a href="<?= url('laporan/pemasukan?' . http_build_query($filter)) ?>"
               class="btn btn-sm btn-outline-secondary" title="Export Excel">
                <i class="bi bi-file-earmark-excel"></i>
            </a>
            <a href="<?= url('laporan/pemasukan/pdf?' . http_build_query($filter)) ?>"
               class="btn btn-sm btn-outline-danger" title="Export PDF">
                <i class="bi bi-file-earmark-pdf"></i>
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover dt-table mb-0" id="tblPemasukan">
                <thead class="table-light">
                    <tr>
                        <th width="30">#</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Anggota</th>
                        <th>Rekening</th>
                        <th class="text-end">Nominal</th>
                        <th>Status</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($daftarPemasukan)): ?>
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Tidak ada data pemasukan yang ditemukan.
                        <?php if (array_filter($filter)): ?>
                        <br><a href="<?= url('pemasukan') ?>" class="text-primary small">Hapus filter</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php else: ?>
                <?php foreach ($daftarPemasukan as $i => $t): ?>
                <tr>
                    <td class="text-muted small"><?= $i + 1 ?></td>
                    <td>
                        <a href="<?= url('pemasukan?action=detail&id=' . $t['id']) ?>"
                           class="badge bg-light text-dark border text-decoration-none font-monospace">
                            <?= e($t['no_transaksi']) ?>
                        </a>
                    </td>
                    <td class="small"><?= tanggalIndonesia($t['tanggal']) ?></td>
                    <td class="small"><?= e($t['nama_kategori']) ?></td>
                    <td class="small text-muted"><?= e($t['nama_anggota'] ?: '—') ?></td>
                    <td class="small"><?= e($t['nama_rekening']) ?></td>
                    <td class="text-end fw-semibold text-success small">
                        <?= rupiahFormat((float)$t['nominal']) ?>
                    </td>
                    <td><?= statusBadge($t['status']) ?></td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="<?= url('pemasukan?action=detail&id=' . $t['id']) ?>"
                               class="btn btn-outline-primary" title="Detail">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <?php if (hasRole(['admin', 'bendahara', 'kasir']) && $t['status'] !== 'Batal'): ?>
                            <a href="<?= url('pemasukan?action=form&id=' . $t['id']) ?>"
                               class="btn btn-outline-warning" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <?php endif; ?>
                            <a href="<?= url('pemasukan?action=cetak&id=' . $t['id']) ?>"
                               class="btn btn-outline-info" title="Cetak Bukti" target="_blank">
                                <i class="bi bi-printer-fill"></i>
                            </a>
                            <?php if (hasRole('admin') && $t['status'] !== 'Batal'): ?>
                            <a href="<?= url('pemasukan?action=hapus&id=' . $t['id']) ?>"
                               class="btn btn-outline-danger"
                               data-confirm-delete="<?= e($t['no_transaksi']) ?>"
                               title="Batalkan">
                                <i class="bi bi-x-circle-fill"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
                <?php if (!empty($daftarPemasukan)): ?>
                <tfoot>
                    <tr class="table-success fw-bold">
                        <td colspan="6" class="text-end">TOTAL</td>
                        <td class="text-end"><?= rupiahFormat((float)$totalNominal) ?></td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>
