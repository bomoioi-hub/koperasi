<?php
/**
 * Controller Audit Trail
 * Menampilkan log seluruh aktivitas pengguna dalam sistem.
 * Hanya dapat diakses Administrator.
 */

require_once BASE_PATH . '/bootstrap.php';
requireLogin();
requireRole('admin');

$db     = Database::getInstance();
$search = SecurityHelper::sanitizeString($_GET['search'] ?? '');
$modul  = SecurityHelper::sanitizeString($_GET['modul']  ?? '');
$aksi   = SecurityHelper::sanitizeString($_GET['aksi']   ?? '');
$dari   = $_GET['dari']   ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$page   = max(1, (int)($_GET['page'] ?? 1));
$perPage = 50;
$offset  = ($page - 1) * $perPage;

$where  = [];
$params = [];

if (!SecurityHelper::validateDate($dari))   $dari   = date('Y-m-01');
if (!SecurityHelper::validateDate($sampai)) $sampai = date('Y-m-d');

$where[]  = 'at.created_at BETWEEN ? AND ?';
$params[] = $dari   . ' 00:00:00';
$params[] = $sampai . ' 23:59:59';

if ($search) {
    $where[]  = '(u.nama LIKE ? OR at.keterangan LIKE ?)';
    $term     = '%' . $search . '%';
    $params   = array_merge($params, [$term, $term]);
}
if ($modul) {
    $where[]  = 'at.modul = ?';
    $params[] = $modul;
}
if ($aksi) {
    $where[]  = 'at.aksi = ?';
    $params[] = $aksi;
}

$whereStr = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Hitung total untuk paginasi
$totalLog = $db->count("SELECT COUNT(*) FROM audit_trail at LEFT JOIN users u ON at.id_user=u.id $whereStr", $params);
$totalPage = ceil($totalLog / $perPage);

// Ambil data log dengan paginasi
$logsParams = array_merge($params, [$perPage, $offset]);
$logs = $db->fetchAll(
    "SELECT at.*, u.nama AS nama_user, r.nama_role
     FROM audit_trail at
     LEFT JOIN users u ON at.id_user = u.id
     LEFT JOIN roles r ON u.id_role = r.id
     $whereStr
     ORDER BY at.created_at DESC
     LIMIT ? OFFSET ?",
    $logsParams
);

// Data untuk filter dropdown
$modulList = $db->fetchAll("SELECT DISTINCT modul FROM audit_trail ORDER BY modul");
$aksiList  = $db->fetchAll("SELECT DISTINCT aksi  FROM audit_trail ORDER BY aksi");

$pageTitle   = 'Log Aktivitas';
$activePage  = 'audit';
$breadcrumbs = [['label' => 'Log Aktivitas', 'url' => '']];

require_once BASE_PATH . '/views/layouts/header.php';
require_once BASE_PATH . '/views/audit/index.php';
require_once BASE_PATH . '/views/layouts/footer.php';
