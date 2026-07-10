<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #2e6b47;
            --primary-dark: #1a3c2b;
            --primary-light: #e8f5ee;
        }
        body {
            background: linear-gradient(135deg, #1a3c2b 0%, #2e6b47 50%, #3d8b5e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 16px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            padding: 36px 32px 28px;
            text-align: center;
            color: white;
        }
        .login-logo {
            width: 70px;
            height: 70px;
            background: rgba(255,255,255,.15);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 2rem;
            backdrop-filter: blur(10px);
        }
        .login-header h4 {
            font-weight: 700;
            margin: 0 0 4px;
            letter-spacing: -.02em;
        }
        .login-header p {
            opacity: .8;
            font-size: .85rem;
            margin: 0;
        }
        .login-body { padding: 32px; }
        .form-floating .form-control {
            border-radius: 10px;
            border-color: #dee2e6;
            font-size: .9rem;
        }
        .form-floating .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 .2rem rgba(46,107,71,.15);
        }
        .btn-login {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            border: none;
            border-radius: 10px;
            padding: 13px;
            font-weight: 600;
            font-size: .95rem;
            letter-spacing: .02em;
            transition: all .2s;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(46,107,71,.35);
        }
        .btn-login:active { transform: translateY(0); }
        .input-icon-wrapper { position: relative; }
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 4px;
            z-index: 5;
        }
        .toggle-password:hover { color: var(--primary); }
        .alert { border-radius: 10px; font-size: .875rem; }
        .login-footer {
            text-align: center;
            padding: 16px 32px 24px;
            color: #6c757d;
            font-size: .78rem;
            border-top: 1px solid #f0f0f0;
        }
        .default-cred {
            background: #f8fffe;
            border: 1px solid #c8ecd8;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: .8rem;
            color: #2e6b47;
        }
        .default-cred strong { display: block; margin-bottom: 6px; font-size: .82rem; }
        .cred-row {
            display: flex;
            justify-content: space-between;
            padding: 2px 0;
            font-family: monospace;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <!-- Header -->
        <div class="login-header">
            <div class="login-logo">
                <i class="bi bi-bank2"></i>
            </div>
            <h4><?= APP_NAME ?></h4>
            <p>Sistem Informasi Keuangan Koperasi</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <?php if ($timeout): ?>
            <div class="alert alert-warning">
                <i class="bi bi-clock me-2"></i>
                Sesi Anda telah berakhir karena tidak aktif. Silakan login kembali.
            </div>
            <?php endif; ?>

            <?php $flash = getFlash(); if ($flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?>">
                <i class="bi bi-<?= $flash['type'] === 'danger' ? 'exclamation-triangle' : 'check-circle' ?>-fill me-2"></i>
                <?= e($flash['message']) ?>
            </div>
            <?php endif; ?>

            <form action="<?= url('auth?action=process') ?>" method="POST" id="formLogin">
                <!-- CSRF Token -->
                <?= SecurityHelper::csrfField() ?>

                <!-- Username -->
                <div class="form-floating mb-3">
                    <input type="text"
                           class="form-control"
                           id="username"
                           name="username"
                           placeholder="Username"
                           value="<?= e($_POST['username'] ?? '') ?>"
                           required
                           autocomplete="username"
                           autofocus>
                    <label for="username">
                        <i class="bi bi-person-fill me-1"></i> Username
                    </label>
                </div>

                <!-- Password -->
                <div class="form-floating mb-4 input-icon-wrapper">
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           placeholder="Password"
                           required
                           autocomplete="current-password"
                           style="padding-right: 44px;">
                    <label for="password">
                        <i class="bi bi-lock-fill me-1"></i> Password
                    </label>
                    <button type="button" class="toggle-password" id="togglePwd" title="Tampilkan/sembunyikan password">
                        <i class="bi bi-eye-fill" id="eyeIcon"></i>
                    </button>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn btn-login btn-primary w-100 text-white" id="btnLogin">
                    <span id="btnText">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </span>
                    <span id="btnLoading" class="d-none">
                        <span class="spinner-border spinner-border-sm me-2"></span>Memproses…
                    </span>
                </button>
            </form>

            <!-- Informasi Akun Default (tampilkan hanya di development) -->
            <?php if (defined('APP_ENV') && APP_ENV === 'development'): ?>
            <div class="default-cred mt-4">
                <strong><i class="bi bi-info-circle me-1"></i> Akun Default (Development)</strong>
                <div class="cred-row"><span>admin</span><span>Admin@123</span></div>
                <div class="cred-row"><span>ketua</span><span>Admin@123</span></div>
                <div class="cred-row"><span>bendahara</span><span>Admin@123</span></div>
                <div class="cred-row"><span>kasir</span><span>Admin@123</span></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <i class="bi bi-shield-lock-fill me-1 text-success"></i>
            Dilindungi enkripsi &amp; CSRF Protection
            <br>
            &copy; <?= date('Y') ?> <?= APP_NAME ?> v<?= APP_VERSION ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle tampilkan/sembunyikan password
    document.getElementById('togglePwd').addEventListener('click', function () {
        const pwd  = document.getElementById('password');
        const icon = document.getElementById('eyeIcon');
        const show = pwd.type === 'password';
        pwd.type   = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
    });

    // Tampilkan loading state saat submit
    document.getElementById('formLogin').addEventListener('submit', function () {
        document.getElementById('btnText').classList.add('d-none');
        document.getElementById('btnLoading').classList.remove('d-none');
        document.getElementById('btnLogin').disabled = true;
    });
</script>
</body>
</html>
