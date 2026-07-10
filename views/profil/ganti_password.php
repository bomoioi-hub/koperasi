<?php
/**
 * View: Ganti Password
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1"><i class="bi bi-key-fill me-2 text-warning"></i>Ganti Password</h4>
        <p class="text-muted mb-0 small">Perbarui password akun Anda secara berkala untuk keamanan.</p>
    </div>
</div>

<?php showFlash(); ?>

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-shield-lock-fill me-2 text-warning"></i>Formulir Ganti Password
            </div>
            <div class="card-body">
                <form method="POST" action="<?= url('profil?action=ganti-password') ?>" id="formGantiPass">
                    <?= SecurityHelper::csrfField() ?>

                    <div class="mb-3">
                        <label class="form-label">Password Lama <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password_lama" id="passLama"
                                   class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary toggle-vis" data-target="passLama">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password_baru" id="passBaru"
                                   class="form-control" required minlength="8">
                            <button type="button" class="btn btn-outline-secondary toggle-vis" data-target="passBaru">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>

                        <!-- Indikator kekuatan password -->
                        <div class="mt-2" id="strengthWrapper">
                            <div class="progress" style="height:5px;">
                                <div class="progress-bar" id="strengthBar" style="width:0%;transition:all .3s;"></div>
                            </div>
                            <small id="strengthLabel" class="text-muted mt-1 d-block"></small>
                        </div>

                        <!-- Checklist syarat -->
                        <div class="mt-2" id="passwordChecks">
                            <div class="small d-flex gap-2 mb-1" id="chkLen">
                                <i class="bi bi-x-circle-fill text-danger"></i> Minimal 8 karakter
                            </div>
                            <div class="small d-flex gap-2 mb-1" id="chkUpper">
                                <i class="bi bi-x-circle-fill text-danger"></i> Mengandung huruf kapital
                            </div>
                            <div class="small d-flex gap-2 mb-1" id="chkNum">
                                <i class="bi bi-x-circle-fill text-danger"></i> Mengandung angka
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" name="password_konfirm" id="passKonfirm"
                                   class="form-control" required>
                            <button type="button" class="btn btn-outline-secondary toggle-vis" data-target="passKonfirm">
                                <i class="bi bi-eye-fill"></i>
                            </button>
                        </div>
                        <small id="matchMsg" class="mt-1 d-block"></small>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 fw-semibold" id="btnGanti">
                        <i class="bi bi-shield-check me-2"></i>Ubah Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Tips Keamanan -->
        <div class="card mt-3 border-info">
            <div class="card-body small text-muted">
                <div class="fw-semibold text-info mb-2"><i class="bi bi-lightbulb-fill me-1"></i>Tips Keamanan Password</div>
                <p class="mb-1">Gunakan kombinasi huruf kapital, huruf kecil, angka, dan simbol.</p>
                <p class="mb-1">Jangan gunakan tanggal lahir, nama, atau kata mudah ditebak.</p>
                <p class="mb-0">Ganti password minimal setiap 3 bulan sekali.</p>
            </div>
        </div>
    </div>
</div>

<?php
$inlineScript = <<<'JS'
// Toggle tampilkan/sembunyikan password
document.querySelectorAll('.toggle-vis').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.getElementById(btn.dataset.target);
        const icon   = btn.querySelector('i');
        const show   = target.type === 'password';
        target.type  = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash-fill' : 'bi bi-eye-fill';
    });
});

// Evaluasi kekuatan password
const passBaru  = document.getElementById('passBaru');
const strengthBar  = document.getElementById('strengthBar');
const strengthLabel = document.getElementById('strengthLabel');

passBaru.addEventListener('input', () => {
    const val = passBaru.value;
    let score = 0;

    const chkLen   = document.getElementById('chkLen');
    const chkUpper = document.getElementById('chkUpper');
    const chkNum   = document.getElementById('chkNum');

    function setCheck(el, ok) {
        el.querySelector('i').className = ok
            ? 'bi bi-check-circle-fill text-success'
            : 'bi bi-x-circle-fill text-danger';
    }

    const hasLen   = val.length >= 8;
    const hasUpper = /[A-Z]/.test(val);
    const hasNum   = /[0-9]/.test(val);
    const hasSymbol= /[^A-Za-z0-9]/.test(val);

    setCheck(chkLen,   hasLen);
    setCheck(chkUpper, hasUpper);
    setCheck(chkNum,   hasNum);

    if (hasLen)    score++;
    if (hasUpper)  score++;
    if (hasNum)    score++;
    if (hasSymbol) score++;
    if (val.length >= 12) score++;

    const levels = [
        { label: '', color: '', w: '0%' },
        { label: 'Sangat Lemah', color: 'bg-danger',  w: '20%' },
        { label: 'Lemah',        color: 'bg-warning',  w: '40%' },
        { label: 'Sedang',       color: 'bg-info',     w: '60%' },
        { label: 'Kuat',         color: 'bg-primary',  w: '80%' },
        { label: 'Sangat Kuat',  color: 'bg-success',  w: '100%' },
    ];
    const lvl = levels[Math.min(score, 5)];
    strengthBar.style.width  = lvl.w;
    strengthBar.className    = 'progress-bar ' + lvl.color;
    strengthLabel.textContent = lvl.label;
    strengthLabel.className   = 'mt-1 d-block small text-' +
        (score <= 1 ? 'danger' : score <= 2 ? 'warning' : score <= 3 ? 'info' : 'success');

    checkMatch();
});

// Cek kecocokan password
const passKonfirm = document.getElementById('passKonfirm');
const matchMsg    = document.getElementById('matchMsg');

function checkMatch() {
    if (!passKonfirm.value) { matchMsg.textContent = ''; return; }
    const match = passBaru.value === passKonfirm.value;
    matchMsg.textContent  = match ? '✓ Password cocok' : '✗ Password tidak cocok';
    matchMsg.className    = 'mt-1 d-block small text-' + (match ? 'success' : 'danger');
}

passKonfirm.addEventListener('input', checkMatch);
JS;
?>
