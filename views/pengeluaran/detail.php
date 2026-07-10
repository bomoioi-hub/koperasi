<?php
/**
 * View: Detail Pengeluaran + Timeline Approval
 */
$roleUser = $_SESSION['user_role'];
$levelMap = ['bendahara' => 1, 'sekretaris' => 2, 'ketua' => 3];
$statusMap = [
    1 => 'Menunggu Bendahara',
    2 => 'Menunggu Sekretaris',
    3 => 'Menunggu Ketua',
];
$bisaApproval = isset($levelMap[$roleUser])
    && $pengeluaran['status'] === $statusMap[$levelMap[$roleUser]];
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-file-earmark-text-fill me-2 text-danger"></i>
            Detail Pengeluaran
        </h4>
        <p class="text-muted mb-0 small font-monospace"><?= e($pengeluaran['no_pengeluaran']) ?></p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= url('pengeluaran') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <?php if (in_array($pengeluaran['status'], ['Disetujui','Selesai']) && $kwitansi): ?>
        <a href="<?= url('kwitansi?action=cetak&no=' . urlencode($kwitansi['no_kwitansi'])) ?>"
           class="btn btn-sm btn-primary" target="_blank">
            <i class="bi bi-printer-fill me-1"></i>Cetak Kwitansi
        </a>
        <?php endif; ?>
        <?php if ($pengeluaran['status'] === 'Draft' && hasRole(['admin','kasir'])): ?>
        <a href="<?= url('pengeluaran?action=ajukan&id=' . $pengeluaran['id']) ?>"
           class="btn btn-sm btn-warning">
            <i class="bi bi-send-fill me-1"></i>Ajukan Approval
        </a>
        <?php endif; ?>
    </div>
</div>

<?php showFlash(); ?>

<div class="row g-4">
    <!-- Kolom Kiri: Data Pengeluaran -->
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-2"></i>Informasi Pengeluaran</span>
                <?= statusBadge($pengeluaran['status']) ?>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td class="text-muted small" width="38%">No. Pengeluaran</td>
                        <td class="fw-semibold font-monospace"><?= e($pengeluaran['no_pengeluaran']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Tanggal</td>
                        <td><?= tanggalIndonesia($pengeluaran['tanggal']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Tujuan Pembayaran</td>
                        <td class="fw-semibold"><?= e($pengeluaran['tujuan']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Kategori</td>
                        <td><?= e($pengeluaran['nama_kategori']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Rekening</td>
                        <td><?= e($pengeluaran['nama_rekening']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Unit Usaha</td>
                        <td><?= e($pengeluaran['nama_unit_usaha'] ?: '—') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Keterangan</td>
                        <td><?= e($pengeluaran['keterangan'] ?: '—') ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Diajukan Oleh</td>
                        <td><?= e($pengeluaran['nama_user']) ?></td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Tanggal Pengajuan</td>
                        <td><?= datetimeIndonesia($pengeluaran['created_at']) ?></td>
                    </tr>
                </table>

                <!-- Nominal Besar -->
                <div class="bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-3 p-3 mt-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Nominal Pengeluaran</div>
                            <div class="fs-4 fw-bold text-danger">
                                <?= rupiahFormat((float)$pengeluaran['nominal']) ?>
                            </div>
                            <div class="text-muted small">
                                Terbilang: <?= TerbilangHelper::convert((float)$pengeluaran['nominal']) ?>
                            </div>
                        </div>
                        <i class="bi bi-cash-stack fs-1 text-danger opacity-25"></i>
                    </div>
                </div>

                <!-- Bukti -->
                <?php if (!empty($pengeluaran['bukti'])): ?>
                <div class="mt-3">
                    <label class="form-label small text-muted">Bukti Pendukung</label><br>
                    <a href="<?= url('uploads/' . e($pengeluaran['bukti'])) ?>"
                       target="_blank" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-file-earmark-fill me-1"></i>Lihat Bukti
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Form Approval (jika berwenang) -->
        <?php if ($bisaApproval): ?>
        <div class="card border-warning">
            <div class="card-header bg-warning bg-opacity-10">
                <i class="bi bi-shield-check me-2 text-warning"></i>
                Tindakan Persetujuan
            </div>
            <div class="card-body">
                <p class="small text-muted mb-3">
                    Sebagai <strong><?= e($_SESSION['user_role_name']) ?></strong>, Anda berwenang untuk
                    menyetujui atau menolak pengeluaran ini.
                </p>
                <form method="POST"
                      action="<?= url('pengeluaran?action=approval&id=' . $pengeluaran['id']) ?>">
                    <?= SecurityHelper::csrfField() ?>
                    <div class="mb-3">
                        <label class="form-label small">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-control" rows="2"
                                  placeholder="Catatan atau alasan keputusan..."></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="status_approval" value="setuju"
                                class="btn btn-success flex-fill"
                                onclick="return confirm('Yakin menyetujui pengeluaran ini?')">
                            <i class="bi bi-check-circle-fill me-2"></i>Setujui
                        </button>
                        <button type="submit" name="status_approval" value="tolak"
                                class="btn btn-danger flex-fill"
                                onclick="return confirm('Yakin menolak pengeluaran ini? Akan dikembalikan ke Draft.')">
                            <i class="bi bi-x-circle-fill me-2"></i>Tolak
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Kwitansi Info -->
        <?php if ($kwitansi): ?>
        <div class="card border-success mt-4">
            <div class="card-header bg-success bg-opacity-10">
                <i class="bi bi-receipt-cutoff me-2 text-success"></i>
                Kwitansi Tersedia
            </div>
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold font-monospace"><?= e($kwitansi['no_kwitansi']) ?></div>
                    <div class="small text-muted">Dicetak <?= $kwitansi['jumlah_cetak'] ?>x</div>
                </div>
                <a href="<?= url('kwitansi?action=cetak&no=' . urlencode($kwitansi['no_kwitansi'])) ?>"
                   target="_blank" class="btn btn-sm btn-success">
                    <i class="bi bi-printer-fill me-1"></i>Cetak PDF
                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Kolom Kanan: Timeline Approval -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-diagram-3-fill me-2 text-primary"></i>Alur Approval
            </div>
            <div class="card-body">
                <?php
                // Definisi 4 langkah dalam alur approval
                $steps = [
                    ['label' => 'Pengajuan',  'icon' => 'person-fill',       'role' => null,          'level' => 0],
                    ['label' => 'Bendahara',  'icon' => 'wallet2',            'role' => 'bendahara',   'level' => 1],
                    ['label' => 'Sekretaris', 'icon' => 'clipboard2-check',   'role' => 'sekretaris',  'level' => 2],
                    ['label' => 'Ketua',      'icon' => 'star-fill',          'role' => 'ketua',       'level' => 3],
                ];

                // Buat indeks approval yang sudah selesai berdasarkan level
                $approvedLevels = array_column($pengeluaran['riwayat_approval'], null, 'level_approval');

                $statusOrder = [
                    'Draft'               => 0,
                    'Menunggu Bendahara'  => 1,
                    'Menunggu Sekretaris' => 2,
                    'Menunggu Ketua'      => 3,
                    'Disetujui'           => 4,
                    'Selesai'             => 4,
                    'Batal'               => -1,
                ];
                $currentLevel = $statusOrder[$pengeluaran['status']] ?? 0;
                ?>

                <div class="approval-timeline">
                    <?php foreach ($steps as $i => $step): ?>
                    <?php
                        $isDone    = $i === 0 || (isset($approvedLevels[$step['level']]) && $approvedLevels[$step['level']]['status'] === 'Disetujui');
                        $isRejected= isset($approvedLevels[$step['level']]) && $approvedLevels[$step['level']]['status'] === 'Ditolak';
                        $isCurrent = ($currentLevel === $step['level']) && !$isDone && !$isRejected;
                        $color     = $isRejected ? 'danger' : ($isDone ? 'success' : ($isCurrent ? 'warning' : 'secondary'));
                    ?>
                    <div class="d-flex gap-3 mb-3 <?= $i < count($steps)-1 ? 'pb-3 border-bottom' : '' ?>">
                        <!-- Ikon step -->
                        <div class="flex-shrink-0">
                            <div class="bg-<?= $color ?> bg-opacity-15 border border-<?= $color ?>
                                         rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:40px;height:40px;">
                                <i class="bi bi-<?= $isRejected ? 'x-circle-fill' : ($isDone ? 'check-circle-fill' : "bi-{$step['icon']}") ?>
                                   text-<?= $color ?>"></i>
                            </div>
                        </div>
                        <!-- Konten step -->
                        <div class="flex-grow-1">
                            <div class="fw-semibold small"><?= $step['label'] ?></div>
                            <?php if ($i === 0): ?>
                                <div class="small text-muted">
                                    <?= e($pengeluaran['nama_user']) ?><br>
                                    <span class="text-success"><?= datetimeIndonesia($pengeluaran['created_at']) ?></span>
                                </div>
                            <?php elseif ($isDone && isset($approvedLevels[$step['level']])): ?>
                                <?php $ap = $approvedLevels[$step['level']]; ?>
                                <div class="small text-muted">
                                    <?= e($ap['nama_approver'] ?? '') ?><br>
                                    <span class="text-success"><?= datetimeIndonesia($ap['tanggal_approval']) ?></span>
                                    <?php if ($ap['catatan']): ?>
                                    <br><em>"<?= e($ap['catatan']) ?>"</em>
                                    <?php endif; ?>
                                </div>
                            <?php elseif ($isRejected && isset($approvedLevels[$step['level']])): ?>
                                <?php $ap = $approvedLevels[$step['level']]; ?>
                                <div class="small text-danger">
                                    Ditolak oleh <?= e($ap['nama_approver'] ?? '') ?><br>
                                    <?php if ($ap['catatan']): ?>
                                    <em>"<?= e($ap['catatan']) ?>"</em>
                                    <?php endif; ?>
                                </div>
                            <?php elseif ($isCurrent): ?>
                                <div class="small text-warning">
                                    <span class="spinner-border spinner-border-sm me-1"></span>Menunggu persetujuan…
                                </div>
                            <?php else: ?>
                                <div class="small text-muted">Belum diproses</div>
                            <?php endif; ?>
                        </div>
                        <!-- Badge status -->
                        <div class="flex-shrink-0">
                            <?php if ($isDone && $i > 0): ?>
                                <span class="badge bg-success-subtle text-success-emphasis">✓</span>
                            <?php elseif ($isRejected): ?>
                                <span class="badge bg-danger-subtle text-danger-emphasis">✗</span>
                            <?php elseif ($isCurrent): ?>
                                <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
