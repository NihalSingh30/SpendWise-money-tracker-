@php
    $limit = $summary->dailyLimit();
    $left = $summary->dailyLeft();
@endphp

<section @class(['card', 'focus-card', 'focus-card--over' => $left < 0])>
    <h2 class="figure-label">{{ $left < 0 ? 'Batas hari ini terlampaui' : 'Masih aman dibelanjakan hari ini' }}</h2>
    <p class="figure"><x-rupiah :amount="abs($left)" /></p>
    <progress value="{{ min($summary->spentToday(), $limit) }}" max="{{ max($limit, 1) }}" aria-label="Batas harian terpakai"></progress>
    <p class="figure-note">Terpakai <x-rupiah :amount="$summary->spentToday()" /> dari batas <x-rupiah :amount="$limit" /></p>
    @if ($summary->unpaidBills() > 0)
        <p class="figure-note"><x-rupiah :amount="$summary->unpaidBills()" /> sudah disisihkan untuk tagihan yang belum dibayar.</p>
    @endif
    @if ($limit === 0)
        <p class="figure-note">Tidak ada lagi uang yang bebas dibelanjakan bulan ini.</p>
    @endif
</section>
