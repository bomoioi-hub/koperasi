<?php
/**
 * Controller API
 * Endpoint AJAX untuk notifikasi, pencarian real-time, dan data grafik.
 * Hanya merespons request XHR (XMLHttpRequest).
 */

require_once BASE_PATH . '/bootstrap.php';

// Hanya terima AJAX request
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) ||
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

requireLogin();

header('Content-Type: application/json; charset=utf-8');

$db       = Database::getInstance();
$endpoint = $_GET['endpoint'] ?? (explode('/', trim($_GET['route'] ?? ''), 2)[1] ?? '');

// Parsing dari URL /api/notifikasi, /api/dashboard, dll.
$uri      = $_SERVER['REQUEST_URI'] ?? '';
$segments = explode('/', trim(parse_url($uri, PHP_URL_PATH), '/'));
$apiSeg   = array_search('api', $segments);
$endpoint = $apiSeg !== false ? ($segments[$apiSeg + 1] ?? '') : $endpoint;

switch ($endpoint) {

    // ── GET /api/notifikasi ──────────────────────────────────────
    case 'notifikasi':
        $notifs = $db->fetchAll(
            "SELECT id, judul, pesan, tipe, url, dibaca, created_at
             FROM notifikasi
             WHERE id_user = ?
             ORDER BY created_at DESC
             LIMIT 15",
            [$_SESSION['user_id']]
        );

        $unread = $db->count(
            "SELECT COUNT(*) FROM notifikasi WHERE id_user=? AND dibaca=0",
            [$_SESSION['user_id']]
        );

        echo json_encode([
            'status' => 'ok',
            'unread' => $unread,
            'items'  => $notifs,
        ]);
        break;

    // ── POST /api/notifikasi/baca ─────────────────────────────────
    case 'notifikasi-baca':
        $idNotif = (int)($_POST['id'] ?? 0);
        if ($idNotif) {
            $db->execute(
                "UPDATE notifikasi SET dibaca=1 WHERE id=? AND id_user=?",
                [$idNotif, $_SESSION['user_id']]
            );
        } else {
            $db->execute(
                "UPDATE notifikasi SET dibaca=1 WHERE id_user=?",
                [$_SESSION['user_id']]
            );
        }
        echo json_encode(['status' => 'ok']);
        break;

    // ── GET /api/saldo ───────────────────────────────────────────
    case 'saldo':
        $saldo = $db->fetchOne(
            "SELECT COALESCE(SUM(saldo_sekarang),0) AS total FROM rekening_kas WHERE status=1"
        );
        echo json_encode([
            'status' => 'ok',
            'total'  => (float)$saldo['total'],
            'format' => rupiahFormat((float)$saldo['total']),
        ]);
        break;

    // ── GET /api/cari-anggota?q= ─────────────────────────────────
    case 'cari-anggota':
        $q = SecurityHelper::sanitizeString($_GET['q'] ?? '');
        if (strlen($q) < 2) {
            echo json_encode(['results' => []]);
            break;
        }
        $rows = $db->fetchAll(
            "SELECT id, no_anggota, nama FROM anggota
             WHERE status='Aktif' AND (nama LIKE ? OR no_anggota LIKE ?)
             LIMIT 10",
            ['%' . $q . '%', '%' . $q . '%']
        );
        echo json_encode(['results' => $rows]);
        break;

    // ── GET /api/rekening ────────────────────────────────────────
    case 'rekening':
        $rows = $db->fetchAll(
            "SELECT id, nama_rekening, jenis, saldo_sekarang FROM rekening_kas WHERE status=1"
        );
        echo json_encode(['status' => 'ok', 'data' => $rows]);
        break;

    // ── GET /api/terbilang?nominal= ──────────────────────────────
    case 'terbilang':
        $nominal = SecurityHelper::sanitizeDecimal($_GET['nominal'] ?? '0');
        echo json_encode([
            'status'    => 'ok',
            'terbilang' => TerbilangHelper::convert((float)($nominal ?? 0)),
        ]);
        break;

    // ── GET /api/stats ───────────────────────────────────────────
    case 'stats':
        $today = date('Y-m-d');
        $bulan = date('Y-m');
        echo json_encode([
            'status'             => 'ok',
            'pemasukan_hari_ini' => (float)$db->fetchOne(
                "SELECT COALESCE(SUM(nominal),0) AS t FROM transaksi_pemasukan WHERE tanggal=? AND status='Dikonfirmasi'",
                [$today]
            )['t'],
            'pengeluaran_bulan'  => (float)$db->fetchOne(
                "SELECT COALESCE(SUM(nominal),0) AS t FROM transaksi_pengeluaran WHERE DATE_FORMAT(tanggal,'%Y-%m')=? AND status IN ('Disetujui','Selesai')",
                [$bulan]
            )['t'],
            'menunggu_approval'  => $db->count(
                "SELECT COUNT(*) FROM transaksi_pengeluaran WHERE status IN ('Menunggu Bendahara','Menunggu Sekretaris','Menunggu Ketua')"
            ),
        ]);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint tidak ditemukan.']);
        break;
}
