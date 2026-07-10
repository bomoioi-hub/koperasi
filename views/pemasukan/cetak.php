<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pemasukan <?= e($pemasukan['no_transaksi']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { background: #f0f4f0; font-family: 'Segoe UI', Georgia, serif; }
        .bukti-wrapper { max-width: 700px; margin: 24px auto; }
        .bukti-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.1); overflow: hidden; }
        .bukti-header { background: linear-gradient(135deg, #1a3c2b, #2e6b47); color: white; padding: 20px 28px; display: flex; align-items: center; gap: 16px; }
        .bukti-body { padding: 24px 28px; }
        .kw-field { display: grid; grid-template-columns: 180px 12px 1fr; gap: 4px; margin-bottom: 10px; font-size: .9rem; }
        .kw-label { color: #555; font-weight: 500; }
        .nominal-box { border: 2px solid #28a745; border-radius: 8px; padding: 12px 18px; margin: 16px 0; background: #f8fffe; }
        .bukti-footer { background: #f8f9fa; border-top: 1px solid #e9ecef; padding: 12px 28px; text-align: right; font-size: .78rem; color: #6c757d; }
        @media print { body{background:white;} .no-print{display:none!important;} .bukti-card{box-shadow:none;} @page{margin:8mm;} }
    </style>
</head>
<body>
<div class="bukti-wrapper">
    <div class="no-print d-flex gap-2 mb-3">
        <button onclick="window.print()" class="btn btn-success btn-sm">
            <i class="bi bi-printer-fill me-1"></i>Cetak Bukti
        </button>
        <a href="<?= url('pemasukan?action=detail&id=' . $pemasukan['id']) ?>"
           class="btn btn-outline-secondary btn-sm">Kembali</a>
        <button onclick="window.close()" class="btn btn-outline-secondary btn-sm ms-auto">Tutup</button>
    </div>

    <div class="bukti-card">
        <div class="bukti-header">
            <div>
                <div style="font-size:1.15rem;font-weight:700;"><?= e($profil['nama_koperasi'] ?? '') ?></div>
                <div style="font-size:.78rem;opacity:.8;"><?= e($profil['alamat'] ?? '') ?></div>
            </div>
        </div>
        <div class="bukti-body">
            <div class="text-center mb-4">
                <h5 class="fw-bold text-uppercase" style="letter-spacing:.1em;color:#1a3c2b;">
                    Bukti Penerimaan
                </h5>
                <div class="text-muted small font-monospace"><?= e($pemasukan['no_transaksi']) ?></div>
            </div>

            <div class="kw-field">
                <div class="kw-label">Tanggal</div><div>:</div>
                <div><?= tanggalIndonesia($pemasukan['tanggal']) ?></div>
            </div>
            <div class="kw-field">
                <div class="kw-label">Kategori</div><div>:</div>
                <div><?= e($pemasukan['nama_kategori']) ?></div>
            </div>
            <?php if (!empty($pemasukan['nama_anggota'])): ?>
            <div class="kw-field">
                <div class="kw-label">Diterima dari</div><div>:</div>
                <div class="fw-semibold">
                    <?= e($pemasukan['nama_anggota']) ?>
                    <span class="text-muted small">(<?= e($pemasukan['no_anggota'] ?? '') ?>)</span>
                </div>
            </div>
            <?php endif; ?>
            <?php if (!empty($pemasukan['keterangan'])): ?>
            <div class="kw-field">
                <div class="kw-label">Keterangan</div><div>:</div>
                <div><?= e($pemasukan['keterangan']) ?></div>
            </div>
            <?php endif; ?>
            <div class="kw-field">
                <div class="kw-label">Rekening</div><div>:</div>
                <div><?= e($pemasukan['nama_rekening']) ?></div>
            </div>

            <div class="nominal-box">
                <div style="font-size:.75rem;color:#6c757d;text-transform:uppercase;">Uang Sejumlah</div>
                <div style="font-size:1.6rem;font-weight:800;color:#1a3c2b;">
                    <?= rupiahFormat((float)$pemasukan['nominal']) ?>
                </div>
                <div style="font-size:.82rem;color:#2e6b47;font-style:italic;">
                    — <?= e($pemasukan['terbilang']) ?> —
                </div>
            </div>

            <!-- Tanda Tangan Kasir -->
            <div class="d-flex justify-content-end mt-4">
                <div class="text-center" style="min-width:160px;">
                    <div class="small text-muted mb-1">Kasir</div>
                    <div style="height:50px;"></div>
                    <div class="border-top pt-1 fw-semibold small"><?= e($pemasukan['nama_user']) ?></div>
                </div>
            </div>
        </div>
        <div class="bukti-footer">
            Dicetak: <?= datetimeIndonesia(date('Y-m-d H:i:s')) ?> &nbsp;|&nbsp;
            Status: <?= e($pemasukan['status']) ?>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</body>
</html>
