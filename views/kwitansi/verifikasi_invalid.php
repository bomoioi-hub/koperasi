<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Tidak Valid — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #6c1f1f, #c0392b);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-invalid {
            max-width: 400px;
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            padding: 36px 28px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="card-invalid">
    <div style="font-size:5rem;">❌</div>
    <h4 class="fw-bold text-danger mt-3">Kwitansi Tidak Valid</h4>
    <p class="text-muted">
        Kode QR yang Anda pindai tidak ditemukan dalam sistem
        atau kode verifikasi tidak valid.
    </p>
    <div class="alert alert-warning small text-start mt-3">
        <strong>Kemungkinan penyebab:</strong><br>
        Kwitansi ini tidak diterbitkan oleh sistem kami, kode QR rusak atau tidak terbaca dengan benar,
        atau kwitansi ini adalah dokumen palsu yang perlu dilaporkan kepada pengurus koperasi.
    </div>
    <p class="text-muted small mt-3">
        Jika Anda menduga adanya pemalsuan dokumen, segera laporkan kepada pengurus
        koperasi dengan membawa dokumen tersebut.
    </p>
    <a href="<?= url('') ?>" class="btn btn-outline-danger btn-sm mt-2">
        Kembali ke Beranda
    </a>
</div>
</body>
</html>
