<?php
/**
 * Helper Penomoran Otomatis
 * Menghasilkan nomor unik dan auto-increment untuk setiap jenis dokumen.
 *
 * Format:
 *   Pemasukan  : TRM-2026-000001
 *   Pengeluaran: KLR-2026-000001
 *   Kwitansi   : KWT-2026-000001
 *   Anggota    : AGT-2026-000001
 */

class NomorHelper
{
    /** Prefix untuk setiap jenis dokumen */
    private static array $prefix = [
        'pemasukan'   => 'TRM',
        'pengeluaran' => 'KLR',
        'kwitansi'    => 'KWT',
        'anggota'     => 'AGT',
    ];

    /**
     * Menghasilkan nomor dokumen berikutnya secara atomik.
     * Menggunakan transaksi database untuk mencegah nomor duplikat
     * dalam kondisi concurrent request.
     *
     * @param string $jenis Jenis dokumen (pemasukan/pengeluaran/kwitansi/anggota)
     * @return string       Nomor dokumen terformat, misal: KWT-2026-000001
     * @throws InvalidArgumentException Jika jenis tidak dikenali
     */
    public static function generate(string $jenis): string
    {
        if (!array_key_exists($jenis, self::$prefix)) {
            throw new InvalidArgumentException("Jenis dokumen '{$jenis}' tidak dikenali.");
        }

        $db     = Database::getInstance();
        $tahun  = (int) date('Y');
        $prefix = self::$prefix[$jenis];

        // Gunakan transaksi dengan SELECT ... FOR UPDATE untuk mencegah race condition
        $db->beginTransaction();
        try {
            // Cek apakah counter untuk tahun ini sudah ada
            $existing = $db->fetchOne(
                "SELECT id, counter FROM counter_nomor WHERE jenis = ? AND tahun = ? FOR UPDATE",
                [$jenis, $tahun]
            );

            if ($existing) {
                $counter = $existing['counter'] + 1;
                $db->execute(
                    "UPDATE counter_nomor SET counter = ? WHERE id = ?",
                    [$counter, $existing['id']]
                );
            } else {
                $counter = 1;
                $db->execute(
                    "INSERT INTO counter_nomor (jenis, tahun, counter) VALUES (?, ?, ?)",
                    [$jenis, $tahun, $counter]
                );
            }

            $db->commit();
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }

        // Format: PREFIX-TAHUN-000001 (6 digit dengan leading zero)
        return sprintf('%s-%d-%06d', $prefix, $tahun, $counter);
    }

    /**
     * Mendapatkan nomor counter saat ini tanpa increment.
     * Berguna untuk preview atau informasi saja.
     *
     * @param string $jenis Jenis dokumen
     * @return int          Counter saat ini (0 jika belum ada)
     */
    public static function getCurrent(string $jenis): int
    {
        $db    = Database::getInstance();
        $tahun = (int) date('Y');

        $result = $db->fetchOne(
            "SELECT counter FROM counter_nomor WHERE jenis = ? AND tahun = ?",
            [$jenis, $tahun]
        );

        return $result ? (int)$result['counter'] : 0;
    }
}
