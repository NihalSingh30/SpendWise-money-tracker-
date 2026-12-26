@php
$months = [];
for ($i=5; $i>=0; $i--) {
    $date = $stats['today']->startOfMonth()->subMonths($i);
    $rows = collect($data['transactions'])->filter(fn($t)=>str_starts_with($t['date'],$date->format('Y-m')));
    $months[] = ['label'=>$date->locale('id')->translatedFormat('M'), 'in'=>$rows->where('type','income')->sum('amount'), 'out'=>$rows->where('type','expense')->sum('amount')];
}
$peak = max(1,...array_merge(array_column($months,'in'),array_column($months,'out')));
@endphp
<div class="legend"><span><i></i>Pemasukan</span><span><i></i>Pengeluaran</span></div>
<div class="month-chart" role="img" aria-label="Pemasukan dan pengeluaran enam bulan terakhir">
@foreach($months as $m)
<div class="month-group" title="{{ $m['label'] }}: pemasukan Rp{{ number_format($m['in'],0,',','.') }}, pengeluaran Rp{{ number_format($m['out'],0,',','.') }}">
<div class="month-bars"><span style="height:{{ $m['in']/$peak*100 }}%"></span><span style="height:{{ $m['out']/$peak*100 }}%"></span></div>
<small>{{ $m['label'] }}</small></div>
@endforeach
</div>
<p class="muted">Enam bulan terakhir</p>
