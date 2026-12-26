<?php

namespace App\Support;

class Rupiah
{
    // 1250000 menjadi Rp1.250.000, dan -5000 menjadi −Rp5.000
    public static function format(int $amount, bool $signed = false): string
    {
        $sign = $amount < 0 ? '−' : ($signed ? '+' : '');

        return $sign.'Rp'.number_format(abs($amount), 0, ',', '.');
    }

    // Untuk label grafik yang sempit: 1650000 menjadi 1,6 jt, dan 45000 menjadi 45 rb. Dibulatkan ke bawah.
    public static function short(int $amount): string
    {
        foreach ([1000000000000 => 'T', 1000000000 => 'M', 1000000 => 'jt', 1000 => 'rb'] as $unit => $name) {
            if ($amount >= $unit) {
                return str_replace('.', ',', (string) (intdiv($amount * 10, $unit) / 10))." {$name}";
            }
        }

        return (string) $amount;
    }
}
