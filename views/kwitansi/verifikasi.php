<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kwitansi — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background: #f5f7fa; font-family: "IBM Plex Sans", system-ui, sans-serif; min-height: 100vh;
               display: flex; align-items: center; justify-content: center; }
        .verify-card { max-width: 420px; width: 100%; background: white;
                       border-radius: 20px; overflow: hidden; box-shadow: 0 12px 32px rgba(15,30,55,.08); }
        .verify-header { background: #16365c;
                         padding: 28px 24px; text-align: center; color: white; }
        .verify-body { padding: 28px 24px; }
        .verify-row { display: flex; justify-content: space-between; padding: 8px 0;
                      border-bottom: 1px solid #f0f0f0; font-size: .88rem; }
        .verify-row:last-child { border-bottom: none; }
        .verify-label { color: #6c757d; }
        .verify-value { font-weight: 600; text-align: right; }
        .status-valid { background: #eaf5ef; border: 2px solid #2f8a5b; border-radius: 12px;
                        padding: 16px; text-align: center; margin-bottom: 20px; }
        .status-invalid { background: #fff5f5; border: 2px solid #dc3545; border-radius: 12px;
                          padding: 16px; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="verify-card">
    <div class="verify-header">
        <div style="width:48px;height:48px;border-radius:50%;background:rgba(255,255,255,.14);color:#fff;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:24px;"><i class="bi bi-search"></i></div>
        <h5 class="fw-bold mb-1">Verifikasi Kwitansi</h5>
        <div style="font-size:.8rem;opacity:.8;"><?= APP_NAME ?></div>
    </div>
    <div class="verify-body">
        <?php if (!$kwitansi): ?>
        <!-- Kwitansi tidak ditemukan -->
        <div class="status-invalid">
            <div style="width:44px;height:44px;border-radius:50%;background:rgba(194,69,61,.1);color:#c2453d;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:22px;"><i class="bi bi-x-lg"></i></div>
            <div class="fw-bold text-danger mt-2">Kwitansi Tidak Valid</div>
            <div class="text-muted small mt-1">
                Kode kwitansi tidak ditemukan dalam sistem.<br>
                Kemungkinan kwitansi ini tidak resmi.
            </div>
        </div>
        <div class="text-center">
            <small class="text-muted">
                Jika Anda mencurigai pemalsuan dokumen, segera hubungi pengurus koperasi.
            </small>
        </div>
        <?php else: ?>
        <!-- Kwitansi valid -->
        <div class="status-valid">
            <div style="width:44px;height:44px;border-radius:50%;background:rgba(47,138,91,.12);color:#2f8a5b;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:22px;"><i class="bi bi-check-lg"></i></div>
            <div class="fw-bold text-success mt-2">Kwitansi Valid</div>
            <div class="text-muted small mt-1">
                Dokumen ini telah diverifikasi dan sah.
            </div>
        </div>

        <div class="verify-row">
            <span class="verify-label">No. Kwitansi</span>
            <span class="verify-value font-monospace small"><?= e($kwitansi['no_kwitansi']) ?></span>
        </div>
        <div class="verify-row">
            <span class="verify-label">Tanggal</span>
            <span class="verify-value"><?= tanggalIndonesia($kwitansi['tanggal']) ?></span>
        </div>
        <?php if (empty($kwitansi['terbatas'])): ?>
        <div class="verify-row">
            <span class="verify-label">Keperluan</span>
            <span class="verify-value"><?= e(truncate($kwitansi['tujuan'], 35)) ?></span>
        </div>
        <?php endif; ?>
        <div class="verify-row">
            <span class="verify-label">Nominal</span>
            <span class="verify-value text-danger"><?= rupiahFormat((float)$kwitansi['nominal']) ?></span>
        </div>
        <div class="verify-row">
            <span class="verify-label">Status</span>
            <span class="verify-value"><?= statusBadge($kwitansi['status']) ?></span>
        </div>
        <div class="verify-row">
            <span class="verify-label">Diterbitkan oleh</span>
            <span class="verify-value"><?= e($kwitansi['nama_kasir']) ?></span>
        </div>
        <div class="verify-row">
            <span class="verify-label">Terakhir diverifikasi</span>
            <span class="verify-value small text-muted"><?= datetimeIndonesia(date('Y-m-d H:i:s')) ?></span>
        </div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="<?= url('') ?>" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-house-fill me-1"></i>Beranda
            </a>
        </div>
    </div>
</div>
</body>
</html>
