<?php

namespace App\Services;

class QrisDinamisService
{
    /**
     * Payload QRIS Statis Toko Kopi Sembilan (Kutorejo, Tuban - NMID: ID1026478034469)
     */
    public const DEFAULT_STATIC_QRIS = '00020101021126580013ID.CO.BRI.WWW01189360000200426194200208426194200303UMI51440014ID.CO.QRIS.WWW0215ID10264780344690303UMI5204581253033605802ID5918TOKO KOPI SEMBILAN6005TUBAN61056231162070703A01630401A3';

    /**
     * Konversi Payload QRIS Statis menjadi QRIS Dinamis ber-nominal otomatis
     *
     * @param string|null $staticQris
     * @param float|int $amount
     * @return string Payload QRIS Dinamis lengkap dengan CRC16 valid
     */
    public static function generateDynamicPayload(?string $staticQris, float|int $amount): string
    {
        $qris = trim($staticQris ?: self::DEFAULT_STATIC_QRIS);

        // Hapus Tag 6304 + 4 digit CRC jika sudah ada di ujung payload
        if (preg_match('/6304[A-Fa-f0-9]{4}$/', $qris)) {
            $qris = substr($qris, 0, -8);
        }

        // Ubah Tag 01 dari Statis (010211) menjadi Dinamis (010212)
        if (str_contains($qris, '010211')) {
            $qris = str_replace('010211', '010212', $qris);
        }

        // Hapus Tag 54 lama jika ada
        $qris = preg_replace('/54\d{2}\d+/', '', $qris);

        // Format nominal transaksi (integer tanpa desimal)
        $amountStr = (string)(int)$amount;
        $tag54 = '54' . sprintf('%02d', strlen($amountStr)) . $amountStr;

        // Sisipkan Tag 54 setelah Tag 53 (Currency Code IDR 360) atau sebelum Tag 58 (Country Code ID)
        if (str_contains($qris, '5303360')) {
            $pos = strpos($qris, '5303360') + 7;
            $qris = substr_replace($qris, $tag54, $pos, 0);
        } elseif (($pos58 = strpos($qris, '5802ID')) !== false) {
            $qris = substr_replace($qris, $tag54, $pos58, 0);
        } else {
            $qris .= $tag54;
        }

        // Tambahkan header Tag 6304 untuk penghitungan CRC16
        $qris .= '6304';

        // Hitung nilai checksum CRC16-CCITT
        $crcValue = self::calculateCrc16($qris);

        return $qris . strtoupper(sprintf('%04X', $crcValue));
    }

    /**
     * Algoritma Checksum CRC16-CCITT (Polynomial 0x1021, Seed 0xFFFF)
     */
    public static function calculateCrc16(string $str): int
    {
        $crc = 0xFFFF;
        $length = strlen($str);

        for ($i = 0; $i < $length; $i++) {
            $crc ^= (ord($str[$i]) << 8);
            for ($j = 0; $j < 8; $j++) {
                if ($crc & 0x8000) {
                    $crc = (($crc << 1) ^ 0x1021) & 0xFFFF;
                } else {
                    $crc = ($crc << 1) & 0xFFFF;
                }
            }
        }

        return $crc;
    }
}
