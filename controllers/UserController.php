<?php
/**
 * Controller Manajemen User
 * Mengelola akun pengguna sistem. Hanya Administrator yang dapat mengakses.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole('admin');

$userModel = new UserModel();
$db        = Database::getInstance();
$action    = $_GET['action'] ?? 'list';
$id        = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ============================================================
// LIST USER
// ============================================================
if ($action === 'list') {
    $daftarUser  = $userModel->getAll();
    $daftarRoles = $userModel->getAllRoles();

    // Hitung per role
    $perRole = [];
    foreach ($daftarUser as $u) {
        $perRole[$u['nama_role']] = ($perRole[$u['nama_role']] ?? 0) + 1;
    }

    $pageTitle   = 'Manajemen User';
    $activePage  = 'users';
    $breadcrumbs = [['label' => 'Manajemen User', 'url' => '']];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/users/list.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// FORM TAMBAH / EDIT USER
// ============================================================
} elseif ($action === 'form') {
    $user        = $id ? $userModel->findById($id) : null;
    $daftarRoles = $userModel->getAllRoles();

    if ($id && !$user) {
        setFlash('danger', 'Data pengguna tidak ditemukan.');
        redirect('users');
    }

    $pageTitle   = $id ? 'Edit Pengguna' : 'Tambah Pengguna';
    $activePage  = 'users';
    $breadcrumbs = [
        ['label' => 'Manajemen User', 'url' => 'users'],
        ['label' => $pageTitle,       'url' => ''],
    ];

    require_once BASE_PATH . '/views/layouts/header.php';
    require_once BASE_PATH . '/views/users/form.php';
    require_once BASE_PATH . '/views/layouts/footer.php';

// ============================================================
// SIMPAN USER
// ============================================================
} elseif ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    SecurityHelper::verifyCsrf();

    $nama     = SecurityHelper::sanitizeString($_POST['nama']     ?? '');
    $username = SecurityHelper::sanitizeString($_POST['username'] ?? '');
    $email    = SecurityHelper::sanitizeString($_POST['email']    ?? '');
    $idRole   = SecurityHelper::sanitizeInt($_POST['id_role']     ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['password_konfirm'] ?? '';

    $errors = [];
    if (empty($nama))     $errors[] = 'Nama wajib diisi.';
    if (empty($username)) $errors[] = 'Username wajib diisi.';
    if (empty($idRole))   $errors[] = 'Role wajib dipilih.';

    // Cek username unik
    if ($username && $userModel->isUsernameExists($username, $id ?: null)) {
        $errors[] = 'Username sudah digunakan pengguna lain.';
    }

    // Validasi email jika diisi
    if ($email && !SecurityHelper::validateEmail($email)) {
        $errors[] = 'Format email tidak valid.';
    }

    // Validasi password (wajib saat tambah baru, opsional saat edit)
    if (!$id) {
        if (empty($password))          $errors[] = 'Password wajib diisi untuk pengguna baru.';
        if (strlen($password) < 8)     $errors[] = 'Password minimal 8 karakter.';
        if ($password !== $konfirm)    $errors[] = 'Konfirmasi password tidak cocok.';
    } elseif (!empty($password)) {
        if (strlen($password) < 8)     $errors[] = 'Password baru minimal 8 karakter.';
        if ($password !== $konfirm)    $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if ($errors) {
        setFlash('danger', implode(' ', $errors));
        redirect('users?action=form' . ($id ? "&id={$id}" : ''));
    }

    // Upload foto
    $foto = $id ? ($userModel->findById($id)['foto'] ?? null) : null;
    if (!empty($_FILES['foto']['name'])) {
        $up = uploadFile($_FILES['foto'], 'foto_user');
        if ($up['success']) {
            if ($foto) @unlink(UPLOAD_PATH . '/foto_user/' . $foto);
            $foto = basename($up['filename']);
        } else {
            setFlash('danger', $up['error']);
            redirect('users?action=form' . ($id ? "&id={$id}" : ''));
        }
    }

    try {
        $data = [
            'id_role'     => $idRole,
            'nama'        => $nama,
            'username'    => $username,
            'email'       => $email,
            'no_identitas'=> SecurityHelper::sanitizeString($_POST['no_identitas'] ?? ''),
            'telepon'     => SecurityHelper::sanitizeString($_POST['telepon']      ?? ''),
            'status'      => (int)($_POST['status'] ?? 1),
        ];

        if ($id) {
            $lama = $userModel->findById($id);
            $userModel->update($id, $data);

            // Update foto
            if ($foto !== ($lama['foto'] ?? null)) {
                $userModel->updateFoto($id, $foto);
            }

            // Ganti password jika diisi
            if (!empty($password)) {
                $userModel->resetPassword($id, $password);
            }

            AuditHelper::log('edit', 'users', (string)$id, $lama, $data);
            setFlash('success', 'Data pengguna berhasil diperbarui.');
        } else {
            $data['password'] = $password;
            $newId = $userModel->create($data);

            if ($foto) {
                $userModel->updateFoto((int)$newId, $foto);
            }

            AuditHelper::log('tambah', 'users', (string)$newId, null, $data, "Pengguna baru: {$username}");
            setFlash('success', "Pengguna <strong>{$nama}</strong> berhasil ditambahkan.");
        }
    } catch (Throwable $e) {
        error_log('[UserController] ' . $e->getMessage());
        setFlash('danger', 'Gagal menyimpan data pengguna.');
    }

    redirect('users');

// ============================================================
// TOGGLE STATUS AKTIF / NONAKTIF
// ============================================================
} elseif ($action === 'toggle') {
    if ($id === 1) {
        setFlash('warning', 'Akun admin utama tidak dapat dinonaktifkan.');
        redirect('users');
    }

    $user = $userModel->findById($id);
    if (!$user) { setFlash('danger', 'Pengguna tidak ditemukan.'); redirect('users'); }

    $statusBaru = $user['status'] ? 0 : 1;
    $userModel->toggleStatus($id, $statusBaru);
    AuditHelper::log('edit', 'users', (string)$id, $user, ['status' => $statusBaru],
        "Status pengguna {$user['username']} diubah menjadi " . ($statusBaru ? 'Aktif' : 'Nonaktif'));
    setFlash('success', 'Status pengguna berhasil diperbarui.');
    redirect('users');

// ============================================================
// RESET PASSWORD (Admin reset password user lain)
// ============================================================
} elseif ($action === 'reset-password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    SecurityHelper::verifyCsrf();

    $user        = $userModel->findById($id);
    $newPassword = $_POST['new_password'] ?? '';

    if (!$user) { setFlash('danger', 'Pengguna tidak ditemukan.'); redirect('users'); }
    if (strlen($newPassword) < 8) {
        setFlash('danger', 'Password baru minimal 8 karakter.');
        redirect('users?action=form&id=' . $id);
    }

    $userModel->resetPassword($id, $newPassword);
    AuditHelper::log('edit', 'users', (string)$id, null, null, "Reset password untuk: {$user['username']}");
    setFlash('success', "Password pengguna <strong>{$user['nama']}</strong> berhasil direset.");
    redirect('users');

// ============================================================
// HAPUS USER
// ============================================================
} elseif ($action === 'hapus') {
    if ($id === 1 || $id === (int)$_SESSION['user_id']) {
        setFlash('danger', 'Tidak dapat menghapus akun sendiri atau akun admin utama.');
        redirect('users');
    }

    $user = $userModel->findById($id);
    if (!$user) { setFlash('danger', 'Pengguna tidak ditemukan.'); redirect('users'); }

    // Cek apakah user memiliki transaksi
    $cekTransaksi = $db->count(
        "SELECT COUNT(*) FROM transaksi_pemasukan WHERE id_user=?", [$id]
    ) + $db->count(
        "SELECT COUNT(*) FROM transaksi_pengeluaran WHERE id_user=?", [$id]
    );

    if ($cekTransaksi > 0) {
        // Nonaktifkan saja, jangan hapus
        $userModel->toggleStatus($id, 0);
        setFlash('warning', "Pengguna tidak dapat dihapus karena memiliki riwayat transaksi. Status diubah menjadi Nonaktif.");
    } else {
        $userModel->delete($id);
        setFlash('success', "Pengguna <strong>{$user['nama']}</strong> berhasil dihapus.");
    }

    AuditHelper::log('hapus', 'users', (string)$id, $user, null, "Hapus/nonaktif user: {$user['username']}");
    redirect('users');

} else {
    redirect('users');
}
