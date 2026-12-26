@extends('ui.layout')
@php use App\Support\SpendWisePreview as P; @endphp
@section('title','Analisis')
@section('content')
<div class="page-heading"><div><h1>Analisis</h1><p>Pola pengeluaran dan pemasukan bulan ini.</p></div></div>
<div class="two-grid">
<section class="card"><div class="muted">Pemasukan</div><div class="card-number">Rp{{ number_format($stats['income'],0,',','.') }}</div></section>
<section class="card"><div class="muted">Pengeluaran</div><div class="card-number">Rp{{ number_format($stats['expense'],0,',','.') }}</div></section></div>
<section class="card"><div class="section-head"><h2>Tren pengeluaran</h2></div>
@php
$period = in_array(request('period'), ['daily','weekly','monthly'], true) ? request('period') : 'daily';
$series = [];
if ($period === 'daily') {
    for ($d=1; $d <= $stats['today']->daysInMonth; $d++) {
        $date = $stats['today']->format('Y-m-').str_pad($d,2,'0',STR_PAD_LEFT);
        $series[] = ['label'=>(string)$d, 'amount'=>$stats['byDay'][$date] ?? 0];
    }
} elseif ($period === 'weekly') {
    for ($week=0; $week<5; $week++) {
        $amount = 0;
        foreach ($stats['byDay'] as $date=>$value) {
            if (intdiv((int)substr($date,-2)-1,7) === $week) $amount += $value;
        }
        $series[] = ['label'=>'M'.($week+1), 'amount'=>$amount];
    }
} else {
    for ($i=5; $i>=0; $i--) {
        $month = $stats['today']->startOfMonth()->subMonths($i);
        $amount = collect($data['transactions'])->filter(fn($t)=>$t['type']==='expense' && str_starts_with($t['date'],$month->format('Y-m')))->sum('amount');
        $series[] = ['label'=>$month->locale('id')->translatedFormat('M'), 'amount'=>$amount];
    }
}
$peak = max(1,...array_column($series,'amount'));
@endphp
<div class="period-links">
@foreach(['daily'=>'Harian','weekly'=>'Mingguan','monthly'=>'Bulanan'] as $key=>$label)
<a class="button {{ $period===$key ? 'selected' : '' }}" href="{{ P::url('analytics',['period'=>$key]) }}" @if($period===$key) aria-current="page" @endif>{{ $label }}</a>
@endforeach
</div>
<div class="chart" role="img" aria-label="Tren pengeluaran {{ $period }}">
@foreach($series as $point)<div class="bar-slot" title="{{ $point['label'] }}: Rp{{ number_format($point['amount'],0,',','.') }}"><span style="height:{{ $point['amount']/$peak*100 }}%"></span></div>@endforeach
</div>
<div class="chart-labels"><span>{{ $series[0]['label'] }}</span><span>{{ $series[count($series)-1]['label'] }}</span></div>
</section>
<div class="two-grid">
<section class="card"><h2>Pengeluaran per kategori</h2>
@forelse(collect($stats['byCategory'])->sortDesc() as $id=>$amount)
<div class="category-row"><div class="row-between"><strong>{{ $categories[$id]['name'] }}</strong><span>{{ $stats['expense'] ? round($amount/$stats['expense']*100,1) : 0 }}%</span></div><div class="progress"><span style="width:{{ $amount/max(1,$stats['expense'])*100 }}%"></span></div><span class="muted">Rp{{ number_format($amount,0,',','.') }}</span></div>
@empty<p>Belum ada pengeluaran.</p>@endforelse
</section>
<section class="card"><h2>Ringkasan periode</h2>
@php
$largest = collect($stats['byCategory'])->sortDesc()->keys()->first();
$day = collect($stats['byDay'])->sortDesc()->keys()->first();
$previous = $stats['today']->startOfMonth()->subMonth()->format('Y-m');
$prevExpense = collect($data['transactions'])->filter(fn($t)=>$t['type']==='expense' && str_starts_with($t['date'],$previous))->sum('amount');
@endphp
<dl class="details-list"><div><dt>Kategori terbesar</dt><dd>{{ $largest ? $categories[$largest]['name'] : 'Belum ada' }}</dd></div><div><dt>Hari paling boros</dt><dd>{{ $day ?: 'Belum ada' }}</dd></div><div><dt>Pengeluaran bulan lalu</dt><dd>Rp{{ number_format($prevExpense,0,',','.') }}</dd></div></dl>
</section></div>
@endsection
