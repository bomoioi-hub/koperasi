<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg: #f5f7fa;
            --surface: #ffffff;
            --raised: #f8fafc;
            --line: rgba(15, 30, 55, .08);
            --line-strong: rgba(15, 30, 55, .14);
            --text-1: #16202e;
            --text-2: #475467;
            --text-3: #687384;
            --accent: #1f6fbf;
            --accent-hover: #1a5ea6;
            --accent-soft: #e7f1fb;
            --ease: cubic-bezier(.2, 0, 0, 1);
        }
        body {
            background: var(--bg);
            color: var(--text-1);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'IBM Plex Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            font-size: .875rem;
            -webkit-font-smoothing: antialiased;
        }
        .login-wrapper { width: 100%; max-width: 400px; padding: 16px; }
        .login-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(15, 30, 55, .04), 0 12px 32px rgba(15, 30, 55, .06);
            overflow: hidden;
        }
        .login-header { padding: 32px 32px 8px; }
        .login-logo {
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 18px;
            color: #fff;
        }
        .login-header h1 { font-size: 1.5rem; font-weight: 500; line-height: 1.2; margin: 0 0 4px; }
        .login-header p { color: var(--text-2); font-size: .875rem; margin: 0; }
        .login-body { padding: 24px 32px 32px; }
        .form-floating > .form-control {
            border-radius: 8px;
            border-color: var(--line-strong);
            font-size: .875rem;
            height: 52px;
            min-height: 52px;
            transition: border-color 120ms var(--ease), box-shadow 120ms var(--ease);
        }
        .form-floating > label { color: var(--text-3); font-size: .875rem; }
        .form-floating > .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }
        .btn-login {
            background: var(--accent);
            border: 0;
            border-radius: 8px;
            height: 44px;
            font-weight: 500;
            font-size: .9375rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 120ms var(--ease), transform 120ms var(--ease);
        }
        .btn-login:hover, .btn-login:focus { background: var(--accent-hover); }
        .btn-login:active { transform: scale(.98); }
        .btn-login:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .input-icon-wrapper { position: relative; }
        .toggle-password {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: none;
            border: none;
            color: var(--text-3);
            cursor: pointer;
            z-index: 5;
            transition: background-color 120ms var(--ease), color 120ms var(--ease);
        }
        .toggle-password:hover { color: var(--text-1); background: var(--raised); }
        .alert { border-radius: 10px; font-size: .8125rem; }
        .login-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 32px;
            color: var(--text-3);
            font-size: .75rem;
            border-top: 1px solid var(--line);
            background: var(--raised);
        }
        .login-footer .ver { font-family: 'IBM Plex Mono', ui-monospace, monospace; }
        .default-cred {
            background: var(--raised);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: .8125rem;
            color: var(--text-2);
        }
        .default-cred strong { display: block; margin-bottom: 8px; font-size: .8125rem; font-weight: 500; color: var(--text-1); }
        .cred-row {
            display: flex;
            justify-content: space-between;
            padding: 2px 0;
            font-family: 'IBM Plex Mono', ui-monospace, monospace;
            font-size: .75rem;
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
            <h1>Masuk ke <?= APP_NAME ?></h1>
            <p>Sistem Informasi Keuangan Koperasi</p>
        </div>

        <!-- Body -->
        <div class="login-body">
            <?php if ($timeout): ?>
            <div class="alert alert-warning">
                <i class="bi bi-clock me-2"></i>
                Sesi berakhir karena tidak ada aktivitas. Silakan masuk kembali.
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
Username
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
Password
                    </label>
                    <button type="button" class="toggle-password" id="togglePwd" title="Tampilkan/sembunyikan password">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn btn-login btn-primary w-100 text-white" id="btnLogin">
                    <span id="btnText">
                        Masuk
                    </span>
                    <span id="btnLoading" class="d-none">
                        <span class="spinner-border spinner-border-sm me-2"></span>Memproses…
                    </span>
                </button>
            </form>

            <!-- Informasi Akun Default (tampilkan hanya di development) -->
            <?php if (defined('APP_ENV') && APP_ENV === 'development'): ?>
            <div class="default-cred mt-4">
                <strong>Akun default untuk pengembangan</strong>
                <div class="cred-row"><span>admin</span><span>Admin@123</span></div>
                <div class="cred-row"><span>ketua</span><span>Admin@123</span></div>
                <div class="cred-row"><span>bendahara</span><span>Admin@123</span></div>
                <div class="cred-row"><span>kasir</span><span>Admin@123</span></div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <span><i class="bi bi-shield-lock me-1"></i>Dilindungi CSRF</span>
            <span class="ver"><?= APP_NAME ?> v<?= APP_VERSION ?></span>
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
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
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
