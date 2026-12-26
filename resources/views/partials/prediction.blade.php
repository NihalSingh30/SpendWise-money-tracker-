<x-stat-card label="Prediksi total pengeluaran bulan ini" icon="chart">
    @if (is_null($summary->prediction()))
        <p class="figure">Data belum cukup</p>
        <p class="figure-note">Prediksi muncul mulai tanggal {{ App\Services\BudgetSummary::PREDICTION_START_DAY }}, setelah ada cukup catatan belanja.</p>
    @else
        <p class="figure"><x-rupiah :amount="$summary->prediction()" /></p>
        <p @class(['status', $summary->prediction() > $summary->budget ? 'level-careful' : 'level-safe'])>{{ $summary->prediction() > $summary->budget ? 'Melebihi budget' : 'Masih dalam budget' }}</p>
        <p class="figure-note">Perkiraan sampai akhir bulan kalau pola belanjamu tetap sama.</p>
    @endif
</x-stat-card>
