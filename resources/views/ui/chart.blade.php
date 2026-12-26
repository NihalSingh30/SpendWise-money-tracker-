@php
$daysInMonth = $stats['today']->daysInMonth;
$maxBar = max(1,...array_values($stats['byDay'] ?: [0]));
@endphp
<div class="chart" role="img" aria-label="Grafik pengeluaran harian bulan ini">
@for($d=1;$d<=$daysInMonth;$d++)
@php $date = $stats['today']->format('Y-m-').str_pad($d,2,'0',STR_PAD_LEFT); $value = $stats['byDay'][$date] ?? 0; @endphp
<div class="bar-slot" title="{{ $d }}: Rp{{ number_format($value,0,',','.') }}"><span style="height:{{ $value/$maxBar*100 }}%"></span></div>
@endfor
</div>
<div class="chart-labels"><span>1</span><span>10</span><span>20</span><span>{{ $daysInMonth }}</span></div>
<p class="muted">Pengeluaran per tanggal bulan ini</p>
