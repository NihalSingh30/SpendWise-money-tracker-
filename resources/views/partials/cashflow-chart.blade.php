@php
    $chartMaximum = 2000000;
@endphp
<figure class="cashflow">
    <figcaption class="chart-legend">
        <span><span class="legend-income" aria-hidden="true"></span>Pemasukan</span>
        <span><span class="legend-expense" aria-hidden="true"></span>Pengeluaran</span>
    </figcaption>
    <div class="chart">
        <div class="chart-scale" aria-hidden="true"><span>2 jt</span><span>1,5 jt</span><span>1 jt</span><span>500 rb</span><span>0</span></div>
        <div class="chart-plot" role="group" aria-label="Grafik arus keuangan September 2026">
            @foreach ($weeks as [$week, $income, $expense])
                <div class="chart-week" tabindex="0" aria-labelledby="week-{{ $loop->index }}" aria-describedby="chart-values-{{ $loop->index }}">
                    <div class="bars" aria-hidden="true">
                        <span class="income-bar" style="height: {{ $income / $chartMaximum * 100 }}%"></span>
                        <span class="expense-bar" style="height: {{ $expense / $chartMaximum * 100 }}%"></span>
                    </div>
                    <span class="chart-label" id="week-{{ $loop->index }}">{{ $week }}</span>
                    <span class="chart-tooltip" id="chart-values-{{ $loop->index }}">
                        <span>Masuk <strong>Rp{{ number_format($income, 0, ',', '.') }}</strong></span>
                        <span>Keluar <strong>Rp{{ number_format($expense, 0, ',', '.') }}</strong></span>
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</figure>
