@php
    $limit = $summary->dailyLimit();
    $left = $summary->dailyLeft();
@endphp

<section @class(['card', 'focus-card', 'focus-card--over' => $left < 0])>
    <div>
        <h2 class="figure-label">{{ $left < 0 ? 'Batas hari ini terlampaui' : 'Masih aman dibelanjakan hari ini' }}</h2>
        <p class="figure"><x-rupiah :amount="abs($left)" /></p>
        <progress value="{{ min($summary->spentToday(), $limit) }}" max="{{ max($limit, 1) }}" aria-label="Batas harian terpakai"></progress>
        <p class="figure-note">Terpakai <x-rupiah :amount="$summary->spentToday()" /> dari batas <x-rupiah :amount="$limit" /></p>
        @if ($limit === 0)
            <p class="figure-note">Tidak ada lagi uang yang bebas dibelanjakan bulan ini.</p>
        @endif
    </div>
    <div class="calculation">
        <h3>Dari mana angka batasnya?</h3>
        <dl>
            <div><dt>Sisa budget bulan ini</dt><dd><x-rupiah :amount="$summary->remaining()" /></dd></div>
            @if ($summary->spentToday() > 0)
                <div><dt>Ditambah transaksi hari ini</dt><dd><x-rupiah :amount="$summary->spentToday()" /></dd></div>
            @endif
            @if ($summary->unpaidBills() > 0)
                <div><dt>Tagihan yang belum dibayar</dt><dd><x-rupiah :amount="-$summary->unpaidBills()" /></dd></div>
            @endif
            <div><dt>Dibagi sisa hari</dt><dd>{{ $summary->daysLeft() }} hari</dd></div>
            <div><dt>Batas hari ini</dt><dd><x-rupiah :amount="$limit" /></dd></div>
        </dl>
    </div>
</section>
