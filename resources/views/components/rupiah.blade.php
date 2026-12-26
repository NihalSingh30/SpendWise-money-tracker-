@props(['amount', 'signed' => false])
{{ App\Support\Rupiah::format($amount, $signed) }}