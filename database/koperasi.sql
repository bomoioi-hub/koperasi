-- ============================================================
-- SISTEM INFORMASI KEUANGAN KOPERASI
-- File    : koperasi.sql
-- Versi   : 2.0
-- Dibuat  : 2026
-- Deskripsi: Schema database lengkap dengan relasi, index,
--            constraint, dan normalisasi hingga 3NF
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+07:00";

-- Database tidak dibuat di sini: pilih database tujuan saat impor
-- (installer, phpMyAdmin, atau: mysql -u root -p NAMA_DATABASE < koperasi.sql)

-- ============================================================
-- TABEL: profil_koperasi
-- Menyimpan informasi identitas koperasi
-- ============================================================
CREATE TABLE `profil_koperasi` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_koperasi`   VARCHAR(200) NOT NULL,
    `logo`            VARCHAR(255) DEFAULT NULL,
    `alamat`          TEXT NOT NULL,
    `telepon`         VARCHAR(20) DEFAULT NULL,
    `email`           VARCHAR(100) DEFAULT NULL,
    `website`         VARCHAR(100) DEFAULT NULL,
    `moto`            VARCHAR(255) DEFAULT NULL,
    `no_badan_hukum`  VARCHAR(100) DEFAULT NULL,
    `npwp`            VARCHAR(30) DEFAULT NULL,
    `tanggal_berdiri` DATE DEFAULT NULL,
    `stempel`         VARCHAR(255) DEFAULT NULL,
    `saldo_awal`      DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `created_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Menyimpan profil dan identitas koperasi';

-- ============================================================
-- TABEL: roles
-- Mendefinisikan peran pengguna dalam sistem
-- ============================================================
CREATE TABLE `roles` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_role`   VARCHAR(50) NOT NULL,
    `kode_role`   VARCHAR(20) NOT NULL,
    `deskripsi`   VARCHAR(255) DEFAULT NULL,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_kode_role` (`kode_role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Mendefinisikan peran pengguna dalam sistem';

-- ============================================================
-- TABEL: users
-- Menyimpan akun pengguna sistem
-- ============================================================
CREATE TABLE `users` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_role`       INT UNSIGNED NOT NULL,
    `nama`          VARCHAR(150) NOT NULL,
    `username`      VARCHAR(50) NOT NULL,
    `email`         VARCHAR(100) DEFAULT NULL,
    `password`      VARCHAR(255) NOT NULL,
    `foto`          VARCHAR(255) DEFAULT NULL,
    `tanda_tangan`  VARCHAR(255) DEFAULT NULL,
    `no_identitas`  VARCHAR(30) DEFAULT NULL,
    `telepon`       VARCHAR(20) DEFAULT NULL,
    `status`        TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Aktif, 0=Nonaktif',
    `last_login`    DATETIME DEFAULT NULL,
    `last_ip`       VARCHAR(45) DEFAULT NULL,
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_username` (`username`),
    UNIQUE KEY `uk_email` (`email`),
    KEY `fk_users_role` (`id_role`),
    CONSTRAINT `fk_users_role` FOREIGN KEY (`id_role`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Akun pengguna sistem';

-- ============================================================
-- TABEL: pengurus
-- Menyimpan data pengurus aktif koperasi
-- ============================================================
CREATE TABLE `pengurus` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user`       INT UNSIGNED DEFAULT NULL,
    `nama`          VARCHAR(150) NOT NULL,
    `nip_nik`       VARCHAR(30) DEFAULT NULL,
    `jabatan`       ENUM('Ketua','Sekretaris','Bendahara','Kasir','Pengawas') NOT NULL,
    `foto`          VARCHAR(255) DEFAULT NULL,
    `tanda_tangan`  VARCHAR(255) DEFAULT NULL,
    `periode_mulai` DATE DEFAULT NULL,
    `periode_akhir` DATE DEFAULT NULL,
    `status`        TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `fk_pengurus_user` (`id_user`),
    CONSTRAINT `fk_pengurus_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Data pengurus koperasi aktif';

-- ============================================================
-- TABEL: anggota
-- Menyimpan data anggota koperasi
-- ============================================================
CREATE TABLE `anggota` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `no_anggota`     VARCHAR(20) NOT NULL,
    `nama`           VARCHAR(150) NOT NULL,
    `nik`            VARCHAR(20) DEFAULT NULL,
    `alamat`         TEXT DEFAULT NULL,
    `no_hp`          VARCHAR(20) DEFAULT NULL,
    `email`          VARCHAR(100) DEFAULT NULL,
    `foto`           VARCHAR(255) DEFAULT NULL,
    `tanggal_masuk`  DATE NOT NULL,
    `tanggal_keluar` DATE DEFAULT NULL,
    `status`         ENUM('Aktif','Tidak Aktif','Keluar') NOT NULL DEFAULT 'Aktif',
    `keterangan`     TEXT DEFAULT NULL,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_no_anggota` (`no_anggota`),
    UNIQUE KEY `uk_nik` (`nik`),
    KEY `idx_status` (`status`),
    KEY `idx_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Data anggota koperasi';

-- ============================================================
-- TABEL: rekening_kas
-- Master rekening dan kas koperasi
-- ============================================================
CREATE TABLE `rekening_kas` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_rekening`   VARCHAR(100) NOT NULL,
    `jenis`           ENUM('Kas','Bank','Deposito') NOT NULL DEFAULT 'Kas',
    `nama_bank`       VARCHAR(100) DEFAULT NULL,
    `no_rekening`     VARCHAR(50) DEFAULT NULL,
    `atas_nama`       VARCHAR(150) DEFAULT NULL,
    `saldo_awal`      DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `saldo_sekarang`  DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `status`          TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Master rekening dan kas koperasi';

-- ============================================================
-- TABEL: kategori_transaksi
-- Kategori pemasukan dan pengeluaran
-- ============================================================
CREATE TABLE `kategori_transaksi` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama`        VARCHAR(100) NOT NULL,
    `jenis`       ENUM('Pemasukan','Pengeluaran') NOT NULL,
    `kode`        VARCHAR(10) DEFAULT NULL,
    `deskripsi`   TEXT DEFAULT NULL,
    `status`      TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_jenis` (`jenis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Kategori transaksi pemasukan dan pengeluaran';

-- ============================================================
-- TABEL: sumber_dana
-- Master sumber dana koperasi
-- ============================================================
CREATE TABLE `sumber_dana` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama`        VARCHAR(100) NOT NULL,
    `deskripsi`   TEXT DEFAULT NULL,
    `status`      TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Master sumber dana';

-- ============================================================
-- TABEL: unit_usaha
-- Unit usaha koperasi
-- ============================================================
CREATE TABLE `unit_usaha` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama`        VARCHAR(150) NOT NULL,
    `kode`        VARCHAR(20) DEFAULT NULL,
    `deskripsi`   TEXT DEFAULT NULL,
    `penanggung`  VARCHAR(150) DEFAULT NULL,
    `status`      TINYINT(1) NOT NULL DEFAULT 1,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Unit usaha koperasi';

-- ============================================================
-- TABEL: transaksi_pemasukan
-- Mencatat semua transaksi pemasukan
-- ============================================================
CREATE TABLE `transaksi_pemasukan` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `no_transaksi`   VARCHAR(30) NOT NULL,
    `id_rekening`    INT UNSIGNED NOT NULL,
    `id_kategori`    INT UNSIGNED NOT NULL,
    `id_sumber_dana` INT UNSIGNED DEFAULT NULL,
    `id_anggota`     INT UNSIGNED DEFAULT NULL,
    `id_unit_usaha`  INT UNSIGNED DEFAULT NULL,
    `id_user`        INT UNSIGNED NOT NULL,
    `tanggal`        DATE NOT NULL,
    `nominal`        DECIMAL(15,2) NOT NULL,
    `keterangan`     TEXT DEFAULT NULL,
    `bukti`          VARCHAR(255) DEFAULT NULL,
    `status`         ENUM('Draft','Dikonfirmasi','Batal') NOT NULL DEFAULT 'Dikonfirmasi',
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_no_transaksi` (`no_transaksi`),
    KEY `idx_tanggal` (`tanggal`),
    KEY `idx_status` (`status`),
    KEY `fk_masuk_rekening` (`id_rekening`),
    KEY `fk_masuk_kategori` (`id_kategori`),
    KEY `fk_masuk_sumber` (`id_sumber_dana`),
    KEY `fk_masuk_anggota` (`id_anggota`),
    KEY `fk_masuk_unit` (`id_unit_usaha`),
    KEY `fk_masuk_user` (`id_user`),
    CONSTRAINT `fk_masuk_rekening` FOREIGN KEY (`id_rekening`) REFERENCES `rekening_kas` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_masuk_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_transaksi` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_masuk_sumber` FOREIGN KEY (`id_sumber_dana`) REFERENCES `sumber_dana` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_masuk_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_masuk_unit` FOREIGN KEY (`id_unit_usaha`) REFERENCES `unit_usaha` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_masuk_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Transaksi pemasukan koperasi';

-- ============================================================
-- TABEL: transaksi_pengeluaran
-- Mencatat semua transaksi pengeluaran
-- ============================================================
CREATE TABLE `transaksi_pengeluaran` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `no_pengeluaran`  VARCHAR(30) NOT NULL,
    `id_rekening`     INT UNSIGNED NOT NULL,
    `id_kategori`     INT UNSIGNED NOT NULL,
    `id_unit_usaha`   INT UNSIGNED DEFAULT NULL,
    `id_user`         INT UNSIGNED NOT NULL,
    `tanggal`         DATE NOT NULL,
    `tujuan`          VARCHAR(255) NOT NULL,
    `nominal`         DECIMAL(15,2) NOT NULL,
    `keterangan`      TEXT DEFAULT NULL,
    `bukti`           VARCHAR(255) DEFAULT NULL,
    `status`          ENUM('Draft','Menunggu Bendahara','Menunggu Sekretaris','Menunggu Ketua','Disetujui','Batal','Selesai') NOT NULL DEFAULT 'Draft',
    `created_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_no_pengeluaran` (`no_pengeluaran`),
    KEY `idx_tanggal` (`tanggal`),
    KEY `idx_status` (`status`),
    KEY `fk_keluar_rekening` (`id_rekening`),
    KEY `fk_keluar_kategori` (`id_kategori`),
    KEY `fk_keluar_unit` (`id_unit_usaha`),
    KEY `fk_keluar_user` (`id_user`),
    CONSTRAINT `fk_keluar_rekening` FOREIGN KEY (`id_rekening`) REFERENCES `rekening_kas` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_keluar_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_transaksi` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_keluar_unit` FOREIGN KEY (`id_unit_usaha`) REFERENCES `unit_usaha` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT `fk_keluar_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Transaksi pengeluaran koperasi';

-- ============================================================
-- TABEL: approval_pengeluaran
-- Riwayat proses approval pengeluaran
-- ============================================================
CREATE TABLE `approval_pengeluaran` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_pengeluaran`   INT UNSIGNED NOT NULL,
    `id_approver`      INT UNSIGNED NOT NULL,
    `level_approval`   TINYINT NOT NULL COMMENT '1=Bendahara,2=Sekretaris,3=Ketua',
    `status`           ENUM('Disetujui','Ditolak') NOT NULL,
    `catatan`          TEXT DEFAULT NULL,
    `tanggal_approval` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `fk_approval_pengeluaran` (`id_pengeluaran`),
    KEY `fk_approval_user` (`id_approver`),
    CONSTRAINT `fk_approval_pengeluaran` FOREIGN KEY (`id_pengeluaran`) REFERENCES `transaksi_pengeluaran` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_approval_user` FOREIGN KEY (`id_approver`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Riwayat approval pengeluaran';

-- ============================================================
-- TABEL: kwitansi
-- Data kwitansi yang dihasilkan dari transaksi pengeluaran
-- ============================================================
CREATE TABLE `kwitansi` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `no_kwitansi`    VARCHAR(30) NOT NULL,
    `id_pengeluaran` INT UNSIGNED NOT NULL,
    `id_user`        INT UNSIGNED NOT NULL,
    `barcode`        VARCHAR(100) DEFAULT NULL,
    `kode_verifikasi` CHAR(20) DEFAULT NULL COMMENT 'Token acak di QR; kwitansi lama bernilai NULL',
    `qr_data`        TEXT DEFAULT NULL,
    `tanggal_cetak`  DATETIME DEFAULT NULL,
    `jumlah_cetak`   INT NOT NULL DEFAULT 0,
    `created_at`     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_no_kwitansi` (`no_kwitansi`),
    UNIQUE KEY `uk_id_pengeluaran` (`id_pengeluaran`),
    KEY `fk_kwitansi_user` (`id_user`),
    CONSTRAINT `fk_kwitansi_pengeluaran` FOREIGN KEY (`id_pengeluaran`) REFERENCES `transaksi_pengeluaran` (`id`) ON UPDATE CASCADE,
    CONSTRAINT `fk_kwitansi_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Data kwitansi pengeluaran';

-- ============================================================
-- TABEL: audit_trail
-- Log seluruh aktivitas pengguna
-- ============================================================
CREATE TABLE `audit_trail` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user`     INT UNSIGNED DEFAULT NULL,
    `aksi`        VARCHAR(50) NOT NULL COMMENT 'login,logout,tambah,edit,hapus,cetak,approval,dll',
    `modul`       VARCHAR(50) NOT NULL,
    `id_referensi` VARCHAR(50) DEFAULT NULL,
    `data_lama`   LONGTEXT DEFAULT NULL,
    `data_baru`   LONGTEXT DEFAULT NULL,
    `keterangan`  TEXT DEFAULT NULL,
    `ip_address`  VARCHAR(45) DEFAULT NULL,
    `user_agent`  TEXT DEFAULT NULL,
    `created_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_id_user` (`id_user`),
    KEY `idx_aksi` (`aksi`),
    KEY `idx_modul` (`modul`),
    KEY `idx_created` (`created_at`),
    CONSTRAINT `fk_audit_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Log aktivitas pengguna untuk audit trail';

-- ============================================================
-- TABEL: notifikasi
-- Notifikasi sistem untuk pengguna
-- ============================================================
CREATE TABLE `notifikasi` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user`    INT UNSIGNED NOT NULL,
    `judul`      VARCHAR(200) NOT NULL,
    `pesan`      TEXT NOT NULL,
    `tipe`       ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
    `url`        VARCHAR(255) DEFAULT NULL,
    `dibaca`     TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `fk_notif_user` (`id_user`),
    KEY `idx_dibaca` (`dibaca`),
    CONSTRAINT `fk_notif_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Notifikasi sistem';

-- ============================================================
-- TABEL: pengaturan
-- Pengaturan umum sistem
-- ============================================================
CREATE TABLE `pengaturan` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `kunci`       VARCHAR(100) NOT NULL,
    `nilai`       TEXT DEFAULT NULL,
    `keterangan`  VARCHAR(255) DEFAULT NULL,
    `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_kunci` (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Pengaturan umum sistem';

-- ============================================================
-- TABEL: counter_nomor
-- Counter otomatis untuk penomoran dokumen
-- ============================================================
CREATE TABLE `counter_nomor` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `jenis`       VARCHAR(20) NOT NULL COMMENT 'pemasukan,pengeluaran,kwitansi,anggota',
    `tahun`       YEAR NOT NULL,
    `counter`     INT UNSIGNED NOT NULL DEFAULT 0,
    `updated_at`  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_jenis_tahun` (`jenis`, `tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='Counter otomatis untuk penomoran dokumen';

-- ============================================================
-- DATA AWAL (SEED DATA)
-- ============================================================

-- Roles
INSERT INTO `roles` (`nama_role`, `kode_role`, `deskripsi`) VALUES
('Administrator', 'admin', 'Akses penuh ke seluruh sistem'),
('Ketua', 'ketua', 'Ketua koperasi, approver level tertinggi'),
('Sekretaris', 'sekretaris', 'Sekretaris koperasi, approver level 2'),
('Bendahara', 'bendahara', 'Bendahara koperasi, approver level 1'),
('Kasir', 'kasir', 'Kasir, operator transaksi harian'),
('Anggota', 'anggota', 'Anggota koperasi, hanya melihat rekap keuangan');

-- Users default (password: Admin@123)
INSERT INTO `users` (`id_role`, `nama`, `username`, `email`, `password`, `status`) VALUES
(1, 'Administrator Sistem', 'admin', 'admin@koperasi.local', '$2y$12$AJ4YfasgN194ldorZ4ydI.uK0NeReMQ0R0tqE2OMjP6ZSwMWoXLoe', 1),
(2, 'Budi Santoso', 'ketua', 'ketua@koperasi.local', '$2y$12$HKAwGE2p2u1lhKXuZoy/ZO7C5OvkN6D2nuh2SYMA.kc9Usz7zH.gS', 1),
(3, 'Sari Dewi', 'sekretaris', 'sekretaris@koperasi.local', '$2y$12$CmdxqKcooHpTZ3a7nS4gUeEpNRp54w3gg6m1fPXbIXocHWAxDbu42', 1),
(4, 'Ahmad Riyadi', 'bendahara', 'bendahara@koperasi.local', '$2y$12$SYZZNf2oIObiYDFJFr15E.dkSZNDM.hdsCo.w2nlmtFhhv2dmnG3.', 1),
(5, 'Nina Kusuma', 'kasir', 'kasir@koperasi.local', '$2y$12$ik5hwCPJ.FaUE8O/aJct2..Pl53/M5YvGpGcOodRzMPamMxqiOMGy', 1),
(6, 'Rina Anggota', 'anggota', 'anggota@koperasi.local', '$2y$12$k.vev0OPy6pLJ8tsqqFdbe.yBKsTFv4ogg7gWBq5.WAEXsIGhq3VW', 1);

-- Profil koperasi default
INSERT INTO `profil_koperasi` (`nama_koperasi`, `alamat`, `telepon`, `email`, `moto`, `tanggal_berdiri`, `saldo_awal`) VALUES
('Koperasi Simpan Pinjam Sejahtera Mandiri', 'Jl. Pahlawan No. 10, Kota Medan, Sumatera Utara', '061-1234567', 'info@koperasi.local', 'Bersama Menuju Kesejahteraan', '2010-01-15', 50000000.00);

-- Rekening kas default
INSERT INTO `rekening_kas` (`nama_rekening`, `jenis`, `saldo_awal`, `saldo_sekarang`) VALUES
('Kas Utama', 'Kas', 50000000.00, 50000000.00),
('Bank BRI', 'Bank', 0.00, 0.00),
('Bank BNI', 'Bank', 0.00, 0.00);

-- Kategori transaksi
INSERT INTO `kategori_transaksi` (`nama`, `jenis`, `kode`) VALUES
('Simpanan Pokok', 'Pemasukan', 'SP'),
('Simpanan Wajib', 'Pemasukan', 'SW'),
('Simpanan Sukarela', 'Pemasukan', 'SS'),
('Angsuran Pinjaman', 'Pemasukan', 'AP'),
('Jasa Pinjaman', 'Pemasukan', 'JP'),
('Donasi & Hibah', 'Pemasukan', 'DH'),
('Pendapatan Lain-lain', 'Pemasukan', 'PL'),
('Pengeluaran Operasional', 'Pengeluaran', 'PO'),
('Gaji & Honorarium', 'Pengeluaran', 'GH'),
('Pembelian Perlengkapan', 'Pengeluaran', 'PP'),
('Biaya Administrasi', 'Pengeluaran', 'BA'),
('Biaya Rapat', 'Pengeluaran', 'BR'),
('Pinjaman Anggota', 'Pengeluaran', 'PA'),
('Pengeluaran Lain-lain', 'Pengeluaran', 'PLL');

-- Sumber dana
INSERT INTO `sumber_dana` (`nama`) VALUES
('Kas Koperasi'),
('Iuran Anggota'),
('Pinjaman Bank'),
('Bantuan Pemerintah'),
('Donasi');

-- Unit usaha
INSERT INTO `unit_usaha` (`nama`, `kode`) VALUES
('Simpan Pinjam', 'USP'),
('Toko Koperasi', 'TK'),
('Kantin', 'KNT');

-- Pengaturan sistem
INSERT INTO `pengaturan` (`kunci`, `nilai`, `keterangan`) VALUES
('saldo_minimum_warning', '5000000', 'Saldo minimum sebelum notifikasi'),
('nominal_besar_warning', '10000000', 'Nominal pengeluaran besar yang memicu notifikasi'),
('session_timeout', '3600', 'Waktu timeout sesi dalam detik'),
('max_upload_size', '5', 'Ukuran maksimal upload dalam MB'),
('format_tanggal', 'd F Y', 'Format tanggal tampilan'),
('timezone', 'Asia/Jakarta', 'Timezone sistem'),
('versi', '2.0', 'Versi aplikasi'),
('nama_aplikasi', 'SiKUAN - Sistem Informasi Keuangan Koperasi', 'Nama aplikasi');

COMMIT;
