<?php

namespace App\Support;

class Rupiah
{
    public static function format(int $amount, bool $signed = false): string
    {
        $sign = $amount < 0 ? '−' : ($signed ? '+' : '');

        return $sign.'Rp'.number_format(abs($amount), 0, ',', '.');
    }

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
