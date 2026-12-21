<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Tidak Valid — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f5f7fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: "IBM Plex Sans", system-ui, sans-serif;
        }
        .card-invalid {
            max-width: 400px;
            width: 100%;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(15,30,55,.08);
            padding: 36px 28px;
            text-align: center;
        }
    </style>
</head>
<body>
<div class="card-invalid">
    <div style="width:56px;height:56px;border-radius:50%;background:rgba(194,69,61,.1);color:#c2453d;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:24px;"><i class="bi bi-x-lg"></i></div>
    <h4 class="mt-3" style="font-weight:500;color:#16202e;">Kwitansi tidak valid</h4>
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
        Kembali ke beranda
    </a>
</div>
</body>
</html>
