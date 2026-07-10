<?php
/**
 * View: Detail Pemasukan
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-arrow-down-circle-fill me-2 text-success"></i>Detail Pemasukan
        </h4>
        <p class="text-muted mb-0 small font-monospace"><?= e($pemasukan['no_transaksi']) ?></p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('pemasukan?action=cetak&id=' . $pemasukan['id']) ?>"
           target="_blank" class="btn btn-sm btn-success">
            <i class="bi bi-printer-fill me-1"></i>Cetak Bukti
        </a>
        <a href="<?= url('pemasukan') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-2"></i>Informasi Transaksi</span>
                <?= statusBadge($pemasukan['status']) ?>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <?php
                    $fields = [
                        'No. Transaksi'  => '<span class="font-monospace fw-bold">' . e($pemasukan['no_transaksi']) . '</span>',
                        'Tanggal'        => tanggalIndonesia($pemasukan['tanggal']),
                        'Kategori'       => e($pemasukan['nama_kategori']),
                        'Rekening'       => e($pemasukan['nama_rekening']),
                        'Sumber Dana'    => e($pemasukan['nama_sumber_dana'] ?: '—'),
                        'Anggota'        => $pemasukan['nama_anggota']
                                            ? e($pemasukan['nama_anggota']) . ' <span class="text-muted small">(' . e($pemasukan['no_anggota'] ?? '') . ')</span>'
                                            : '—',
                        'Unit Usaha'     => e($pemasukan['nama_unit_usaha'] ?: '—'),
                        'Keterangan'     => e($pemasukan['keterangan'] ?: '—'),
                        'Dicatat oleh'   => e($pemasukan['nama_user']),
                        'Waktu Pencatatan' => datetimeIndonesia($pemasukan['created_at']),
                    ];
                    foreach ($fields as $label => $value):
                    ?>
                    <tr>
                        <td class="text-muted small" width="38%"><?= $label ?></td>
                        <td class="fw-semibold small"><?= $value ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <!-- Nominal -->
                <div class="bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 p-3 mt-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Nominal Pemasukan</div>
                            <div class="fs-4 fw-bold text-success">
                                <?= rupiahFormat((float)$pemasukan['nominal']) ?>
                            </div>
                            <div class="text-muted small mt-1">
                                <?= e(TerbilangHelper::convert((float)$pemasukan['nominal'])) ?>
                            </div>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-success opacity-25"></i>
                    </div>
                </div>

                <?php if (!empty($pemasukan['bukti'])): ?>
                <div class="mt-3">
                    <label class="form-label small text-muted">Bukti Pembayaran</label><br>
                    <a href="<?= url('uploads/' . e($pemasukan['bukti'])) ?>"
                       target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-earmark-fill me-1"></i>Lihat Bukti
                    </a>
                </div>
                <?php endif; ?>

                <!-- Aksi -->
                <?php if ($pemasukan['status'] !== 'Batal' && hasRole(['admin','bendahara','kasir'])): ?>
                <div class="mt-4 pt-3 border-top d-flex gap-2">
                    <a href="<?= url('pemasukan?action=form&id=' . $pemasukan['id']) ?>"
                       class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil-fill me-1"></i>Edit
                    </a>
                    <?php if (hasRole('admin')): ?>
                    <a href="<?= url('pemasukan?action=hapus&id=' . $pemasukan['id']) ?>"
                       class="btn btn-danger btn-sm"
                       data-confirm-delete="<?= e($pemasukan['no_transaksi']) ?>">
                        <i class="bi bi-x-circle-fill me-1"></i>Batalkan
                    </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
