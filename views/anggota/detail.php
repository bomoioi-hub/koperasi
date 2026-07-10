<?php
/**
 * View: Detail Anggota
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-person-circle me-2 text-primary"></i>Detail Anggota
        </h4>
        <p class="text-muted mb-0 small font-monospace"><?= e($anggota['no_anggota']) ?></p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if (hasRole(['admin','sekretaris'])): ?>
        <a href="<?= url('anggota?action=form&id=' . $anggota['id']) ?>"
           class="btn btn-sm btn-outline-warning">
            <i class="bi bi-pencil-fill me-1"></i>Edit
        </a>
        <?php endif; ?>
        <a href="<?= url('anggota') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<?php showFlash(); ?>

<div class="row g-4">
    <!-- Kartu Profil -->
    <div class="col-lg-4">
        <div class="card mb-4 text-center">
            <div class="card-body py-4">
                <?php if (!empty($anggota['foto'])): ?>
                <img src="<?= url('uploads/foto_anggota/' . e($anggota['foto'])) ?>"
                     class="rounded-circle object-fit-cover border border-3 border-primary mb-3"
                     width="100" height="100" alt="Foto">
                <?php else: ?>
                <div class="rounded-circle bg-primary bg-opacity-10 border border-3 border-primary
                            d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:100px;height:100px;">
                    <span class="text-primary fw-bold fs-2">
                        <?= strtoupper(substr($anggota['nama'], 0, 2)) ?>
                    </span>
                </div>
                <?php endif; ?>

                <h5 class="fw-bold mb-1"><?= e($anggota['nama']) ?></h5>
                <div class="badge font-monospace bg-primary bg-opacity-15 text-primary mb-2">
                    <?= e($anggota['no_anggota']) ?>
                </div>
                <div class="mt-1"><?= statusBadge($anggota['status']) ?></div>
            </div>
        </div>

        <!-- Statistik Keuangan -->
        <div class="card">
            <div class="card-header"><i class="bi bi-wallet2 me-2 text-success"></i>Statistik Keuangan</div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="small text-muted">Total Setoran</span>
                    <span class="fw-bold text-success"><?= rupiahFormat((float)$totalSetor) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="small text-muted">Jumlah Transaksi</span>
                    <span class="fw-bold"><?= count($riwayatTransaksi) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <span class="small text-muted">Bergabung</span>
                    <span class="fw-semibold small"><?= tanggalIndonesia($anggota['tanggal_masuk']) ?></span>
                </div>
                <?php if ($anggota['tanggal_keluar']): ?>
                <div class="d-flex justify-content-between align-items-center py-2 border-top">
                    <span class="small text-muted">Tanggal Keluar</span>
                    <span class="fw-semibold small text-danger"><?= tanggalIndonesia($anggota['tanggal_keluar']) ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan -->
    <div class="col-lg-8">
        <!-- Data Lengkap -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-info-circle me-2"></i>Data Identitas</div>
            <div class="card-body">
                <div class="row g-0">
                    <?php
                    $fields = [
                        'Nama Lengkap'   => $anggota['nama'],
                        'No. Anggota'    => $anggota['no_anggota'],
                        'NIK / KTP'      => $anggota['nik'] ?: '—',
                        'No. HP'         => $anggota['no_hp'] ?: '—',
                        'Email'          => $anggota['email'] ?: '—',
                        'Alamat'         => $anggota['alamat'] ?: '—',
                        'Status'         => $anggota['status'],
                        'Keterangan'     => $anggota['keterangan'] ?: '—',
                    ];
                    foreach ($fields as $label => $value):
                    ?>
                    <div class="col-12 py-2 border-bottom">
                        <div class="row align-items-start">
                            <div class="col-4 text-muted small"><?= $label ?></div>
                            <div class="col-8 fw-semibold small"><?= e($value) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Riwayat Transaksi -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</span>
                <span class="badge bg-secondary"><?= count($riwayatTransaksi) ?></span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($riwayatTransaksi)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-25"></i>
                    Belum ada riwayat transaksi untuk anggota ini.
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th class="text-end">Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($riwayatTransaksi as $t): ?>
                        <tr>
                            <td class="small font-monospace">
                                <a href="<?= url('pemasukan?action=detail&id=') ?>"
                                   class="text-decoration-none">
                                    <?= e($t['no_transaksi']) ?>
                                </a>
                            </td>
                            <td class="small"><?= tanggalIndonesia($t['tanggal']) ?></td>
                            <td class="small"><?= e($t['nama_kategori']) ?></td>
                            <td class="text-end fw-semibold text-success small">
                                <?= rupiahFormat((float)$t['nominal']) ?>
                            </td>
                            <td><?= statusBadge($t['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-success fw-bold">
                            <tr>
                                <td colspan="3" class="text-end small">TOTAL SETORAN</td>
                                <td class="text-end small"><?= rupiahFormat((float)$totalSetor) ?></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
