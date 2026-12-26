@extends('ui.layout')
@php use App\Support\SpendWisePreview as P; @endphp
@section('title','Transaksi')
@section('content')
<div class="page-heading"><div><h1>Transaksi</h1><p>Catatan pemasukan dan pengeluaranmu.</p></div><a class="button primary desktop-record" href="{{ P::url('transaction-create') }}">@include('ui.icon',['icon'=>'plus']) Catat transaksi</a></div>
<section class="card">
<form class="filters" method="get">
<label>Cari deskripsi<input name="q" value="{{ request('q') }}" placeholder="Cari transaksi"></label>
<label>Jenis<select name="type"><option value="">Semua jenis</option><option value="income" @selected(request('type')==='income')>Pemasukan</option><option value="expense" @selected(request('type')==='expense')>Pengeluaran</option></select></label>
<label>Kategori<select name="category"><option value="">Semua kategori</option>@foreach($categories as $id=>$c)<option value="{{ $id }}" @selected(request('category')==$id)>{{ $c['name'] }} · {{ $c['type']==='income'?'Pemasukan':'Pengeluaran' }}</option>@endforeach</select></label>
<label>Tanggal<input type="date" name="date" value="{{ request('date') }}"></label>
<label>Urutan<select name="sort"><option value="date">Terbaru</option><option value="amount" @selected(request('sort')==='amount')>Nominal terbesar</option></select></label>
<button class="button" type="submit">Terapkan</button><a class="text-link" href="{{ P::url('transactions') }}">Reset</a>
</form></section>
<section class="card"><div class="section-head"><h2>Daftar transaksi</h2><span class="muted">{{ $items->total() }} transaksi</span></div>
@include('ui.table',['rows'=>$items,'actions'=>true])
<div class="pagination">@if($items->previousPageUrl())<a class="button" href="{{ $items->previousPageUrl() }}">Sebelumnya</a>@endif <span>Halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}</span> @if($items->nextPageUrl())<a class="button" href="{{ $items->nextPageUrl() }}">Berikutnya</a>@endif</div>
</section>
@endsection
