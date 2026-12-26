<div class="transaction-list">
@forelse($rows as $key=>$t)
<div class="transaction-row">
    <div class="transaction-name"><span class="transaction-icon">@include('ui.icon',['icon'=>$t['type']==='income'?'wallet':'arrows'])</span>
    <div><strong>{{ $t['description'] ?: $categories[$t['category']]['name'] }}</strong><small>{{ $categories[$t['category']]['name'] }} · {{ \Carbon\Carbon::parse($t['date'])->locale('id')->translatedFormat('d M Y') }}</small></div></div>
    <div class="transaction-value"><strong>{{ $t['type']==='income' ? '+' : '−' }}Rp{{ number_format($t['amount'],0,',','.') }}</strong>
    @if($actions ?? false)<a class="text-link" href="{{ \App\Support\SpendWisePreview::url('transaction-detail',['id'=>$key]) }}">Detail</a>@endif</div>
</div>
@empty <p>Belum ada transaksi yang sesuai.</p> @endforelse
</div>
