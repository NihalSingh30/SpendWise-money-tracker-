{{-- Saldo bulan lalu + pemasukan - pengeluaran = saldo sekarang. --}}
<x-stat-card label="Saldo" icon="balance">
    <p class="figure"><x-rupiah :amount="$balance" /></p>
    <dl class="cash-flow">
        @if ($previousBalance !== 0)
            <div><dt>Saldo bulan lalu</dt><dd><x-rupiah :amount="$previousBalance" /></dd></div>
        @endif
        <div><dt>Pemasukan bulan ini</dt><dd class="income-text"><x-rupiah :amount="$income" :signed="$income > 0" /></dd></div>
        <div><dt>Pengeluaran bulan ini</dt><dd><x-rupiah :amount="-$expense" /></dd></div>
    </dl>
    @if (! $hasIncome && $balance < 0)
        <p class="figure-note">Saldomu minus karena belum ada pemasukan yang dicatat.</p>
    @endif
</x-stat-card>
