@php
use App\Support\SpendWisePreview as P;
$alloc = collect($data['allocations'])->map(function($amount,$id) use($stats,$categories) {
    return ['id'=>$id,'amount'=>$amount,'spent'=>$stats['byCategory'][$id] ?? 0,'percent'=>($stats['byCategory'][$id] ?? 0)/$amount*100];
})->sortByDesc('percent');
@endphp
@forelse($alloc as $row)
@php [$label,$tone] = P::status($row['percent']); @endphp
<div class="category-row"><div class="row-between"><strong>{{ $categories[$row['id']]['name'] }}</strong><span class="status"><i class="{{ $tone }}"></i>{{ $label }}</span></div>
<div class="progress"><span class="{{ $tone }}" style="width:{{ min(100,$row['percent']) }}%"></span></div>
<div class="row-between muted"><span>Rp{{ number_format($row['spent'],0,',','.') }} / Rp{{ number_format($row['amount'],0,',','.') }}</span><span>{{ round($row['percent']) }}%</span></div></div>
@empty <p>Belum ada alokasi kategori.</p> @endforelse
