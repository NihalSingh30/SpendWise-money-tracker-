@extends('ui.layout')
@php use App\Support\SpendWisePreview as P; @endphp
@section('title','Budget')
@section('content')
<div class="page-heading"><div><h1>Budget bulanan</h1><p>Atur batas pengeluaran dan alokasi kategori.</p></div></div>
<div class="two-grid"><section class="card"><div class="muted">Budget bulan ini</div><div class="card-number">Rp{{ number_format($data['budget'],0,',','.') }}</div></section>
<section class="card"><div class="muted">Belum dialokasikan</div><div class="card-number">Rp{{ number_format($data['budget']-array_sum($data['allocations']),0,',','.') }}</div></section></div>
<section class="card"><div class="section-head"><h2>Penggunaan kategori</h2></div>@include('ui.category-progress')</section>
<section class="card"><h2>Atur budget</h2><form class="stack" method="post" action="{{ route('preview.action','budget-save') }}">@csrf
<label>Budget bulanan (Rp)<input type="number" name="budget" min="1" step="1" required value="{{ old('budget',$data['budget']) }}"></label>
<fieldset><legend>Alokasi kategori pengeluaran</legend><p class="muted">Isi sesuai kebutuhan. Kos masuk kategori Tagihan.</p>
<div class="input-grid">@foreach($categories as $id=>$c) @if($c['type']==='expense')
<label>{{ $c['name'] }}<input type="number" name="allocations[{{ $id }}]" min="0" step="1" value="{{ old('allocations.'.$id,$data['allocations'][$id] ?? 0) }}"></label>
@endif @endforeach</div></fieldset>
<label>Berlaku untuk<select name="scope"><option value="month">Bulan ini saja</option><option value="ongoing">Bulan ini dan seterusnya</option></select></label>
<div class="form-actions"><button class="button primary">Simpan budget</button></div>
</form></section>
@endsection
