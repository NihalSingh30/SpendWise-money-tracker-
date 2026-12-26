@extends('ui.layout')
@php use App\Support\SpendWisePreview as P; @endphp
@section('title','Cek belanja')
@section('content')
<div class="page-heading"><div><h1>Cek belanja</h1><p>Periksa dampak rencana pembelian sebelum membeli.</p></div></div>
@if($data['budget'] <= 0)
<section class="card"><h2>Atur budget dulu</h2><p>Batas belanja memerlukan budget bulanan.</p><a class="button primary" href="{{ P::url('budgets') }}">Atur budget</a></section>
@else
<section class="daily-card"><div><div class="eyebrow blue">BATAS HARI INI</div><h2>Sisa batas belanja</h2><div class="daily-amount">Rp{{ number_format(max(0,$stats['leftToday']),0,',','.') }}</div></div>
<div class="daily-aside"><div class="muted">Dana bebas</div><strong>Rp{{ number_format($stats['free'],0,',','.') }}</strong><p>Setelah menyisihkan tagihan yang belum dibayar.</p></div></section>
<div class="two-grid"><section class="card"><h2>Rencana pembelian</h2><form class="stack" method="post" action="{{ route('preview.action','affordability') }}">@csrf
<label>Nama barang<input name="item" required value="{{ old('item',$result['item'] ?? '') }}" placeholder="Contoh buku"></label>
<label>Harga (Rp)<input name="price" type="number" min="1" step="1" required value="{{ old('price',$result['price'] ?? '') }}"></label>
<button class="button primary">Cek belanja</button></form></section>
<section class="card"><h2>Hasil pengecekan</h2>
@if($result)<p><strong>{{ $result['item'] }}</strong> · <span class="status">{{ $result['status'] }}</span></p>
<dl class="details-list"><div><dt>Dampak budget</dt><dd>{{ $result['impact'] === null ? 'Tidak dihitung' : number_format($result['impact'],1,',','.').'%' }}</dd></div>
<div><dt>Sisa budget baru</dt><dd>Rp{{ number_format($result['remaining'],0,',','.') }}</dd></div>
<div><dt>Batas harian baru</dt><dd>Rp{{ number_format($result['limit'],0,',','.') }}</dd></div></dl>
@else<p class="muted">Hasil akan muncul setelah kamu mengisi nama dan harga barang.</p>@endif
<p class="muted">Pengecekan tidak membuat transaksi.</p></section></div>
@endif
@endsection
