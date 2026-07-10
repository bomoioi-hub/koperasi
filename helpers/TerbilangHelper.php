<?php
/**
 * Helper Terbilang
 * Mengkonversi angka ke ejaan kata dalam Bahasa Indonesia.
 * Contoh: 1250000 → "Satu Juta Dua Ratus Lima Puluh Ribu Rupiah"
 *
 * Mendukung nilai hingga ratusan triliun (999.999.999.999.999).
 */

class TerbilangHelper
{
    /** Satuan dasar dalam Bahasa Indonesia */
    private static array $satuan = [
        '', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima',
        'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh',
        'Sebelas', 'Dua Belas', 'Tiga Belas', 'Empat Belas', 'Lima Belas',
        'Enam Belas', 'Tujuh Belas', 'Delapan Belas', 'Sembilan Belas'
    ];

    /**
     * Mengkonversi angka menjadi terbilang dengan suffix "Rupiah".
     *
     * @param float $angka   Nilai nominal dalam Rupiah
     * @return string        Terbilang lengkap, misalnya "Satu Juta Rupiah"
     */
    public static function convert(float $angka): string
    {
        $angka = (int) round($angka); // Bulatkan ke satuan

        if ($angka === 0) {
            return 'Nol Rupiah';
        }

        $negatif = '';
        if ($angka < 0) {
            $negatif = 'Minus ';
            $angka   = abs($angka);
        }

        return $negatif . ucwords(strtolower(self::terbilang($angka))) . ' Rupiah';
    }

    /**
     * Logika utama konversi angka ke kata (rekursif).
     *
     * @param int $angka Angka bulat positif
     * @return string    Hasil terbilang (huruf kecil)
     */
    private static function terbilang(int $angka): string
    {
        if ($angka < 20) {
            return self::$satuan[$angka];
        }

        if ($angka < 100) {
            $puluhan = (int)($angka / 10);
            $sisa    = $angka % 10;
            return self::$satuan[$puluhan] . ' Puluh' . ($sisa > 0 ? ' ' . self::$satuan[$sisa] : '');
        }

        if ($angka < 200) {
            $sisa = $angka - 100;
            return 'Seratus' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
        }

        if ($angka < 1000) {
            $ratusan = (int)($angka / 100);
            $sisa    = $angka % 100;
            return self::$satuan[$ratusan] . ' Ratus' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
        }

        if ($angka < 2000) {
            $sisa = $angka - 1000;
            return 'Seribu' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
        }

        if ($angka < 1000000) {
            $ribuan = (int)($angka / 1000);
            $sisa   = $angka % 1000;
            return self::terbilang($ribuan) . ' Ribu' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
        }

        if ($angka < 1000000000) {
            $jutaan = (int)($angka / 1000000);
            $sisa   = $angka % 1000000;
            return self::terbilang($jutaan) . ' Juta' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
        }

        if ($angka < 1000000000000) {
            $miliar = (int)($angka / 1000000000);
            $sisa   = $angka % 1000000000;
            return self::terbilang($miliar) . ' Miliar' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
        }

        // Triliun
        $triliun = (int)($angka / 1000000000000);
        $sisa    = $angka % 1000000000000;
        return self::terbilang($triliun) . ' Triliun' . ($sisa > 0 ? ' ' . self::terbilang($sisa) : '');
    }
}
