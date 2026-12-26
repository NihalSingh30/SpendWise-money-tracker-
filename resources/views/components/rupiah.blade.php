@props(['amount', 'signed' => false])
{{ $amount < 0 ? '−' : ($signed ? '+' : '') }}Rp{{ number_format(abs($amount), 0, ',', '.') }}
