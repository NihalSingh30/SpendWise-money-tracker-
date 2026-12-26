<section class="card">
    <h2 class="figure-label">Prediksi akhir bulan</h2>
    @if (is_null($summary->prediction()))
        <p class="figure">Data belum cukup</p>
        <p class="figure-note">Prediksi muncul mulai tanggal {{ App\Services\BudgetSummary::PREDICTION_START_DAY }}.</p>
    @else
        <p class="figure"><x-rupiah :amount="$summary->prediction()" /></p>
        <p class="figure-note">{{ $summary->prediction() > $summary->budget ? 'Melebihi' : 'Masih dalam' }} budget <x-rupiah :amount="$summary->budget" /></p>
    @endif
</section>
