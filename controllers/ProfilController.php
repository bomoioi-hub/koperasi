<?php
/**
 * Controller Profil
 * Mengelola profil koperasi, profil akun pengguna, dan ganti password.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();

$db     = Database::getInstance();
// Aksi dari ?action=... atau dari URL bersih profil/<aksi> (dipakai menu pengguna)
$action = $_GET['action'] ?? ($segments[1] ?? '') ?: 'koperasi';

// ============================================================
// PROFIL KOPERASI
// ============================================================
if ($action === 'koperasi') {
    requireRole(['admin', 'ketua']);

    $profil = $db->fetchOne("SELECT * FROM profil_koperasi LIMIT 1");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();

        $lama = $profil;
        $data = [
            'nama_koperasi'   => SecurityHelper::sanitizeString($_POST['nama_koperasi']   ?? ''),
            'alamat'          => SecurityHelper::sanitizeString($_POST['alamat']           ?? ''),
            'telepon'         => SecurityHelper::sanitizeString($_POST['telepon']          ?? ''),
            'email'           => SecurityHelper::sanitizeString($_POST['email']            ?? ''),
            'website'         => SecurityHelper::sanitizeString($_POST['website']          ?? ''),
            'moto'            => SecurityHelper::sanitizeString($_POST['moto']             ?? ''),
            'no_badan_hukum'  => SecurityHelper::sanitizeString($_POST['no_badan_hukum']  ?? ''),
            'npwp'            => SecurityHelper::sanitizeString($_POST['npwp']             ?? ''),
            'tanggal_berdiri' => $_POST['tanggal_berdiri'] ?: null,
        ];

        // Upload logo
        if (!empty($_FILES['logo']['name'])) {
            $up = uploadFile($_FILES['logo'], 'logo');
            if ($up['success']) {
                $data['logo'] = basename($up['filename']);
                // Hapus logo lama
                if (!empty($profil['logo'])) {
                    @unlink(UPLOAD_PATH . '/logo/' . $profil['logo']);
                }
            } else {
                setFlash('danger', $up['error']);
                redirect('profil');
            }
        }

        // Upload stempel digital
        if (!empty($_FILES['stempel']['name'])) {
            $up = uploadFile($_FILES['stempel'], 'stempel');
            if ($up['success']) {
                $data['stempel'] = basename($up['filename']);
                if (!empty($profil['stempel'])) {
                    @unlink(UPLOAD_PATH . '/stempel/' . $profil['stempel']);
                }
            }
        }

        $setParts  = implode(', ', array_map(fn($k) => "`{$k}`=?", array_keys($data)));
        $setValues = array_values($data);

        if ($profil) {
            $db->execute("UPDATE profil_koperasi SET {$setParts} WHERE id=?",
                array_merge($setValues, [$profil['id']]));
        } else {
            $db->insert("INSERT INTO profil_koperasi (" . implode(',', array_keys($data)) . ")
                         VALUES (" . implode(',', array_fill(0, count($data), '?')) . ")",
                $setValues);
        }

        AuditHelper::log('edit', 'profil_koperasi', null, $lama, $data, 'Profil koperasi diperbarui');
        setFlash('success', 'Profil koperasi berhasil diperbarui.');
        redirect('profil');
    }

    $pageTitle   = 'Profil Koperasi';
    $activePage  = 'profil';
    $breadcrumbs = [['label' => 'Profil Koperasi', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/profil/koperasi.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// PROFIL AKUN PENGGUNA
// ============================================================
} elseif ($action === 'akun') {
    $userId = (int)$_SESSION['user_id'];
    $user   = $db->fetchOne("SELECT u.*, r.nama_role, r.kode_role FROM users u JOIN roles r ON u.id_role = r.id WHERE u.id = ?", [$userId]);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();

        $nama     = SecurityHelper::sanitizeString($_POST['nama']     ?? '');
        $email    = SecurityHelper::sanitizeString($_POST['email']    ?? '');
        $telepon  = SecurityHelper::sanitizeString($_POST['telepon']  ?? '');

        if (empty($nama)) {
            setFlash('danger', 'Nama tidak boleh kosong.');
            redirect('profil?action=akun');
        }

        // Upload foto profil
        $foto = $user['foto'];
        if (!empty($_FILES['foto']['name'])) {
            $up = uploadFile($_FILES['foto'], 'foto_user');
            if ($up['success']) {
                if ($foto) @unlink(UPLOAD_PATH . '/foto_user/' . $foto);
                $foto = basename($up['filename']);
            } else {
                setFlash('danger', $up['error']);
                redirect('profil?action=akun');
            }
        }

        // Upload tanda tangan digital
        $ttd = $user['tanda_tangan'];
        if (!empty($_FILES['tanda_tangan']['name'])) {
            $up = uploadFile($_FILES['tanda_tangan'], 'tanda_tangan');
            if ($up['success']) {
                if ($ttd) @unlink(UPLOAD_PATH . '/tanda_tangan/' . $ttd);
                $ttd = basename($up['filename']);
            }
        }

        $db->execute(
            "UPDATE users SET nama=?, email=?, telepon=?, foto=?, tanda_tangan=? WHERE id=?",
            [$nama, $email ?: null, $telepon ?: null, $foto, $ttd, $userId]
        );

        // Update nama di session
        $_SESSION['user_nama'] = $nama;
        $_SESSION['user_foto'] = $foto;

        AuditHelper::log('edit', 'profil_akun', (string)$userId, null, compact('nama','email'));
        setFlash('success', 'Profil akun berhasil diperbarui.');
        redirect('profil?action=akun');
    }

    $pageTitle   = 'Profil Saya';
    $activePage  = '';
    $breadcrumbs = [['label' => 'Profil Saya', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/profil/akun.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// GANTI PASSWORD
// ============================================================
} elseif ($action === 'ganti-password') {
    $userId = (int)$_SESSION['user_id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        SecurityHelper::verifyCsrf();

        $passLama = $_POST['password_lama']  ?? '';
        $passBaru = $_POST['password_baru']  ?? '';
        $konfirm  = $_POST['password_konfirm'] ?? '';

        $user = $db->fetchOne("SELECT password FROM users WHERE id=?", [$userId]);

        $errors = [];
        if (!SecurityHelper::verifyPassword($passLama, $user['password'])) {
            $errors[] = 'Password lama tidak sesuai.';
        }
        if (strlen($passBaru) < 8) {
            $errors[] = 'Password baru minimal 8 karakter.';
        }
        if (!preg_match('/[A-Z]/', $passBaru)) {
            $errors[] = 'Password baru harus mengandung minimal satu huruf kapital.';
        }
        if (!preg_match('/[0-9]/', $passBaru)) {
            $errors[] = 'Password baru harus mengandung minimal satu angka.';
        }
        if ($passBaru !== $konfirm) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        if ($errors) {
            setFlash('danger', implode(' ', $errors));
            redirect('profil?action=ganti-password');
        }

        $db->execute(
            "UPDATE users SET password=? WHERE id=?",
            [SecurityHelper::hashPassword($passBaru), $userId]
        );

        AuditHelper::log('edit', 'password', (string)$userId, null, null, 'Password diperbarui');
        setFlash('success', 'Password berhasil diubah. Silakan login kembali dengan password baru.');
        redirect('profil?action=ganti-password');
    }

    $pageTitle   = 'Ganti Password';
    $activePage  = '';
    $breadcrumbs = [['label' => 'Ganti Password', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/profil/ganti_password.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

} else {
    redirect('profil');
}
