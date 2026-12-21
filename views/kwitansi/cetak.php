<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi <?= e($kwitansi['no_kwitansi']) ?></title>
    <!-- Bootstrap 5 untuk tampilan di layar -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- QR Code Generator via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style>
        /* ─── Tampilan Layar ─── */
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Georgia, serif;
        }
        .kwitansi-wrapper {
            max-width: 800px;
            margin: 30px auto;
        }
        .no-print {
            margin-bottom: 16px;
        }

        /* ─── Kartu Kwitansi ─── */
        .kwitansi-card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,.12);
            overflow: hidden;
            position: relative;
        }

        /* Watermark "LUNAS" di background */
        .kwitansi-card::before {
            content: 'LUNAS';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 8rem;
            font-weight: 900;
            color: rgba(31,111,191,.05);
            letter-spacing: .2em;
            pointer-events: none;
            z-index: 0;
        }

        .kwitansi-card > * { position: relative; z-index: 1; }

        /* Header Koperasi */
        .kwitansi-header {
            background: #16365c;
            color: white;
            padding: 24px 32px;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .kop-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255,255,255,.1);
            padding: 4px;
            flex-shrink: 0;
        }
        .kop-logo-placeholder {
            width: 72px;
            height: 72px;
            background: rgba(255,255,255,.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            flex-shrink: 0;
        }
        .kop-nama { font-size: 1.3rem; font-weight: 700; line-height: 1.2; }
        .kop-moto { font-size: .82rem; opacity: .8; margin-top: 2px; }
        .kop-alamat { font-size: .78rem; opacity: .75; margin-top: 6px; }
        .kop-norek { font-size: .75rem; opacity: .7; margin-top: 3px; }

        /* Judul Kwitansi */
        .kwitansi-title {
            text-align: center;
            padding: 16px 32px 0;
            border-bottom: 2px solid #1f6fbf;
            margin: 0 32px;
        }
        .kwitansi-title h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #16365c;
            letter-spacing: .08em;
            margin: 0 0 4px;
        }
        .kwitansi-no {
            font-family: monospace;
            font-size: .85rem;
            color: #6c757d;
            padding-bottom: 12px;
        }

        /* Body Kwitansi */
        .kwitansi-body { padding: 20px 32px; }

        .kw-field {
            display: grid;
            grid-template-columns: 180px 12px 1fr;
            align-items: start;
            gap: 4px;
            margin-bottom: 10px;
            font-size: .9rem;
        }
        .kw-label { color: #555; font-weight: 500; }
        .kw-sep   { color: #555; }
        .kw-value { font-weight: 600; }

        /* Box Nominal */
        .nominal-box {
            border: 2px solid #1f6fbf;
            border-radius: 10px;
            padding: 14px 20px;
            margin: 16px 0;
            background: #f8fafc;
        }
        .nominal-box .nominal-label { font-size: .78rem; color: #6c757d; text-transform: uppercase; }
        .nominal-box .nominal-angka {
            font-size: 1.8rem;
            font-weight: 800;
            color: #16365c;
            line-height: 1.1;
        }
        .nominal-box .nominal-terbilang {
            font-size: .83rem;
            color: #1f6fbf;
            font-style: italic;
            margin-top: 4px;
        }

        /* Area Tanda Tangan */
        .ttd-area {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin: 20px 0 16px;
        }
        .ttd-box {
            text-align: center;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 12px 8px;
        }
        .ttd-jabatan { font-size: .72rem; font-weight: 700; color: #16365c; text-transform: uppercase; }
        .ttd-space {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 8px 0;
        }
        .ttd-space img {
            max-height: 60px;
            max-width: 100%;
            object-fit: contain;
        }
        .ttd-nama   { font-size: .78rem; font-weight: 600; border-top: 1px solid #dee2e6; padding-top: 6px; }
        .ttd-sub    { font-size: .7rem; color: #6c757d; }

        /* Footer Kwitansi */
        .kwitansi-footer {
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            padding: 12px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .qr-section { text-align: center; }
        .qr-section canvas, .qr-section img { width: 80px; height: 80px; }
        .qr-label { font-size: .68rem; color: #6c757d; margin-top: 4px; }

        .validity-info { font-size: .75rem; color: #6c757d; }
        .validity-info strong { display: block; color: #2f8a5b; }

        /* ─── Print Styles ─── */
        @media print {
            body { background: white; margin: 0; }
            .no-print { display: none !important; }
            .kwitansi-wrapper { margin: 0; max-width: 100%; }
            .kwitansi-card {
                box-shadow: none;
                border-radius: 0;
                border: none;
            }
            @page { margin: 10mm; size: A4 portrait; }
        }
    </style>
</head>
<body>
<div class="kwitansi-wrapper">

    <!-- Toolbar (tidak tercetak) -->
    <div class="no-print d-flex gap-2 mb-3">
        <button onclick="window.print()" class="btn btn-primary" style="background:#1f6fbf;border-color:#1f6fbf;">
            <i class="bi bi-printer me-2"></i>Cetak kwitansi
        </button>
        <a href="<?= url('pengeluaran?action=detail&id=' . $kwitansi['id_pengeluaran']) ?>"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke detail
        </a>
        <button onclick="window.close()" class="btn btn-outline-secondary ms-auto">Tutup</button>
    </div>

    <!-- KWITANSI -->
    <div class="kwitansi-card">

        <!-- Header Kop Surat -->
        <div class="kwitansi-header">
            <?php $profil = $kwitansi['profil']; ?>
            <?php if (!empty($profil['logo'])): ?>
            <img src="<?= url('uploads/logo/' . e($profil['logo'])) ?>" alt="Logo" class="kop-logo">
            <?php else: ?>
            <div class="kop-logo-placeholder"><i class="bi bi-bank2"></i></div>
            <?php endif; ?>
            <div>
                <div class="kop-nama"><?= e($profil['nama_koperasi'] ?? 'Koperasi') ?></div>
                <?php if (!empty($profil['moto'])): ?>
                <div class="kop-moto"><em>"<?= e($profil['moto']) ?>"</em></div>
                <?php endif; ?>
                <div class="kop-alamat">
                    <i class="bi bi-geo-alt"></i> <?= e($profil['alamat'] ?? '') ?>
                </div>
                <div class="kop-norek">
                    <?= !empty($profil['telepon']) ? 'Telp. ' . e($profil['telepon']) : '' ?>
                    <?= !empty($profil['email'])   ? ' · ' . e($profil['email']) : '' ?>
                    <?= !empty($profil['no_badan_hukum']) ? ' | No. BH: ' . e($profil['no_badan_hukum']) : '' ?>
                </div>
            </div>
        </div>

        <!-- Judul -->
        <div class="kwitansi-title">
            <h3>K W I T A N S I</h3>
            <div class="kwitansi-no">Nomor: <?= e($kwitansi['no_kwitansi']) ?></div>
        </div>

        <!-- Body -->
        <div class="kwitansi-body">
            <div class="kw-field">
                <div class="kw-label">Tanggal</div>
                <div class="kw-sep">:</div>
                <div class="kw-value"><?= tanggalIndonesia($kwitansi['tanggal']) ?></div>
            </div>
            <div class="kw-field">
                <div class="kw-label">Telah diterima dari</div>
                <div class="kw-sep">:</div>
                <div class="kw-value"><?= e($profil['nama_koperasi'] ?? '') ?></div>
            </div>
            <div class="kw-field">
                <div class="kw-label">Untuk keperluan</div>
                <div class="kw-sep">:</div>
                <div class="kw-value"><?= e($kwitansi['tujuan']) ?></div>
            </div>
            <?php if (!empty($kwitansi['keterangan'])): ?>
            <div class="kw-field">
                <div class="kw-label">Keterangan</div>
                <div class="kw-sep">:</div>
                <div class="kw-value"><?= e($kwitansi['keterangan']) ?></div>
            </div>
            <?php endif; ?>
            <div class="kw-field">
                <div class="kw-label">Melalui rekening</div>
                <div class="kw-sep">:</div>
                <div class="kw-value"><?= e($kwitansi['nama_rekening']) ?></div>
            </div>

            <!-- Nominal -->
            <div class="nominal-box">
                <div class="nominal-label">Uang Sejumlah</div>
                <div class="nominal-angka"><?= rupiahFormat((float)$kwitansi['nominal']) ?></div>
                <div class="nominal-terbilang">
                    — <?= e($kwitansi['terbilang']) ?> —
                </div>
            </div>

            <!-- Area Tanda Tangan -->
            <div class="ttd-area">
                <?php
                $jabatanOrder = ['Ketua', 'Sekretaris', 'Bendahara', 'Kasir'];
                $pengurusMap  = array_column($kwitansi['pengurus'], null, 'jabatan');

                foreach ($jabatanOrder as $jab):
                    $p = $pengurusMap[$jab] ?? null;
                ?>
                <div class="ttd-box">
                    <div class="ttd-jabatan"><?= $jab ?></div>
                    <div class="ttd-space">
                        <?php if ($p && !empty($p['tanda_tangan'])): ?>
                        <img src="<?= url('uploads/tanda_tangan/' . e($p['tanda_tangan'])) ?>"
                             alt="TTD <?= $jab ?>">
                        <?php endif; ?>
                    </div>
                    <div class="ttd-nama">
                        <?= e($p['nama'] ?? '(.........................)') ?>
                    </div>
                    <?php if ($p && !empty($p['nip_nik'])): ?>
                    <div class="ttd-sub"><?= e($p['nip_nik']) ?></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Footer: QR Code + Info Verifikasi -->
        <div class="kwitansi-footer">
            <div class="validity-info">
                <strong>✓ Dokumen Sah</strong>
                Dicetak: <?= datetimeIndonesia(date('Y-m-d H:i:s')) ?><br>
                Oleh: <?= e($kwitansi['nama_kasir']) ?><br>
                No. Pengeluaran: <?= e($kwitansi['no_pengeluaran']) ?>
            </div>
            <div class="qr-section">
                <canvas id="qrCanvas"></canvas>
                <div class="qr-label">Scan untuk verifikasi</div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
    // Generate QR Code yang mengarah ke halaman verifikasi
    const verifikasiUrl = <?= json_encode(TransaksiModel::urlVerifikasi($kwitansi['no_kwitansi'], $kwitansi['kode_verifikasi'] ?? null)) ?>;
    QRCode.toCanvas(document.getElementById('qrCanvas'), verifikasiUrl, {
        width  : 80,
        margin : 1,
        color  : { dark: '#16365c', light: '#ffffff' },
    });
</script>
</body>
</html>
