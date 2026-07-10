<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(SecurityHelper::getCsrfToken()) ?>">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — <?= APP_NAME ?></title>

    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>

<!-- ============================================================
     SIDEBAR NAVIGASI
     ============================================================ -->
<div class="sidebar" id="sidebar">
    <!-- Logo & Nama Aplikasi -->
    <div class="sidebar-brand">
        <?php
        $profil = Database::getInstance()->fetchOne("SELECT nama_koperasi, logo FROM profil_koperasi LIMIT 1");
        ?>
        <?php if (!empty($profil['logo'])): ?>
        <img src="<?= url('uploads/logo/' . e($profil['logo'])) ?>" alt="Logo" class="sidebar-logo">
        <?php else: ?>
        <div class="sidebar-logo-placeholder">
            <i class="bi bi-bank2"></i>
        </div>
        <?php endif; ?>
        <div class="sidebar-brand-text">
            <span class="fw-bold"><?= APP_NAME ?></span>
            <small class="d-block text-truncate opacity-75" style="max-width:150px;">
                <?= e($profil['nama_koperasi'] ?? 'Koperasi') ?>
            </small>
        </div>
    </div>

    <!-- Profil Pengguna Mini -->
    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            <?php if (!empty($_SESSION['user_foto'])): ?>
            <img src="<?= url('uploads/foto_user/' . e($_SESSION['user_foto'])) ?>" alt="Foto">
            <?php else: ?>
            <i class="bi bi-person-circle"></i>
            <?php endif; ?>
        </div>
        <div class="sidebar-user-info">
            <div class="fw-semibold text-truncate" style="max-width:140px;">
                <?= e($_SESSION['user_nama'] ?? '') ?>
            </div>
            <small class="badge bg-success-subtle text-success-emphasis">
                <?= e($_SESSION['user_role_name'] ?? '') ?>
            </small>
        </div>
    </div>

    <!-- Menu Navigasi -->
    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>"
                   href="<?= url('dashboard') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- TRANSAKSI -->
            <li class="nav-section-title">TRANSAKSI</li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'pemasukan' ? 'active' : '' ?>"
                   href="<?= url('pemasukan') ?>">
                    <i class="bi bi-arrow-down-circle-fill text-success"></i>
                    <span>Pemasukan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'pengeluaran' ? 'active' : '' ?>"
                   href="<?= url('pengeluaran') ?>">
                    <i class="bi bi-arrow-up-circle-fill text-danger"></i>
                    <span>Pengeluaran</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'kwitansi' ? 'active' : '' ?>"
                   href="<?= url('kwitansi') ?>">
                    <i class="bi bi-receipt-cutoff text-primary"></i>
                    <span>Kwitansi</span>
                </a>
            </li>

            <!-- LAPORAN -->
            <li class="nav-section-title">LAPORAN</li>
            <li class="nav-item">
                <a class="nav-link collapsed <?= $activePage === 'laporan' ? 'active' : '' ?>"
                   href="#submenuLaporan" data-bs-toggle="collapse">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan Keuangan</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </a>
                <div id="submenuLaporan" class="collapse <?= $activePage === 'laporan' ? 'show' : '' ?>">
                    <ul class="nav flex-column ps-3">
                        <li><a class="nav-link" href="<?= url('laporan/harian') ?>">Harian</a></li>
                        <li><a class="nav-link" href="<?= url('laporan/bulanan') ?>">Bulanan</a></li>
                        <li><a class="nav-link" href="<?= url('laporan/tahunan') ?>">Tahunan</a></li>
                        <li><a class="nav-link" href="<?= url('laporan/arus-kas') ?>">Arus Kas</a></li>
                        <li><a class="nav-link" href="<?= url('laporan/buku-besar') ?>">Buku Besar</a></li>
                    </ul>
                </div>
            </li>

            <!-- MASTER DATA -->
            <li class="nav-section-title">MASTER DATA</li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'anggota' ? 'active' : '' ?>"
                   href="<?= url('anggota') ?>">
                    <i class="bi bi-people-fill"></i>
                    <span>Data Anggota</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'rekening' ? 'active' : '' ?>"
                   href="<?= url('master/rekening') ?>">
                    <i class="bi bi-wallet2"></i>
                    <span>Rekening & Kas</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'kategori' ? 'active' : '' ?>"
                   href="<?= url('master/kategori') ?>">
                    <i class="bi bi-tags-fill"></i>
                    <span>Kategori Transaksi</span>
                </a>
            </li>

            <?php if (hasRole(['admin', 'ketua', 'sekretaris'])): ?>
            <!-- ADMINISTRASI -->
            <li class="nav-section-title">ADMINISTRASI</li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'users' ? 'active' : '' ?>"
                   href="<?= url('users') ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Manajemen User</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'pengurus' ? 'active' : '' ?>"
                   href="<?= url('pengurus') ?>">
                    <i class="bi bi-person-check-fill"></i>
                    <span>Data Pengurus</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'profil' ? 'active' : '' ?>"
                   href="<?= url('profil') ?>">
                    <i class="bi bi-building"></i>
                    <span>Profil Koperasi</span>
                </a>
            </li>
            <?php endif; ?>

            <?php if (hasRole('admin')): ?>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'backup' ? 'active' : '' ?>"
                   href="<?= url('backup') ?>">
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                    <span>Backup & Restore</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $activePage === 'audit' ? 'active' : '' ?>"
                   href="<?= url('audit') ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Log Aktivitas</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Footer Sidebar -->
    <div class="sidebar-footer">
        <small class="text-muted"><?= APP_NAME ?> v<?= APP_VERSION ?></small>
    </div>
</div>
<!-- END SIDEBAR -->

<!-- ============================================================
     KONTEN UTAMA
     ============================================================ -->
<div class="main-content" id="mainContent">

    <!-- NAVBAR ATAS -->
    <nav class="top-navbar navbar sticky-top">
        <div class="container-fluid">
            <!-- Tombol Toggle Sidebar -->
            <button class="btn btn-sm btn-outline-secondary me-3" id="sidebarToggle" title="Toggle Sidebar">
                <i class="bi bi-list fs-5"></i>
            </button>

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= url('dashboard') ?>">
                            <i class="bi bi-house-fill"></i>
                        </a>
                    </li>
                    <?php if (!empty($breadcrumbs)): ?>
                        <?php foreach ($breadcrumbs as $bc): ?>
                        <?php if (!empty($bc['url'])): ?>
                        <li class="breadcrumb-item">
                            <a href="<?= url($bc['url']) ?>"><?= e($bc['label']) ?></a>
                        </li>
                        <?php else: ?>
                        <li class="breadcrumb-item active"><?= e($bc['label']) ?></li>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ol>
            </nav>

            <div class="ms-auto d-flex align-items-center gap-2">
                <!-- Toggle Dark Mode -->
                <button class="btn btn-sm btn-outline-secondary" id="darkModeToggle" title="Ganti Tema">
                    <i class="bi bi-moon-fill"></i>
                </button>

                <!-- Notifikasi -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary position-relative" data-bs-toggle="dropdown">
                        <i class="bi bi-bell-fill"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notif-badge d-none">
                            0
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notif-dropdown" style="width:320px;">
                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                            <strong>Notifikasi</strong>
                            <a href="<?= url('notifikasi/baca-semua') ?>" class="text-muted small">Tandai semua dibaca</a>
                        </div>
                        <div id="notifList">
                            <div class="text-center py-3 text-muted">
                                <i class="bi bi-bell-slash fs-4 d-block mb-1"></i>
                                Tidak ada notifikasi baru
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Menu User -->
                <div class="dropdown">
                    <button class="btn btn-sm d-flex align-items-center gap-2 user-menu-btn"
                            data-bs-toggle="dropdown">
                        <?php if (!empty($_SESSION['user_foto'])): ?>
                        <img src="<?= url('uploads/foto_user/' . e($_SESSION['user_foto'])) ?>"
                             class="rounded-circle" width="28" height="28" alt="Foto">
                        <?php else: ?>
                        <div class="avatar-circle-sm">
                            <?= strtoupper(substr($_SESSION['user_nama'] ?? 'U', 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                        <span class="d-none d-md-inline fw-semibold">
                            <?= e($_SESSION['user_nama'] ?? '') ?>
                        </span>
                        <i class="bi bi-chevron-down small"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <span class="dropdown-item-text">
                                <small class="text-muted">Login sebagai</small><br>
                                <strong><?= e($_SESSION['user_role_name'] ?? '') ?></strong>
                            </span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="<?= url('profil/akun') ?>">
                                <i class="bi bi-person-circle me-2"></i>Profil Saya
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= url('profil/ganti-password') ?>">
                                <i class="bi bi-key-fill me-2"></i>Ganti Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="<?= url('auth?action=logout') ?>">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <!-- END NAVBAR -->

    <!-- AREA KONTEN HALAMAN -->
    <div class="page-content">
