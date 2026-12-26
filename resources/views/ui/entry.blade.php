@extends('ui.layout')
@php
use App\Support\SpendWisePreview as P;
$editing = $page === 'transaction-edit';
$detail = $page === 'transaction-detail';
$type = old('type',$entry['type'] ?? 'expense');
@endphp
@section('title',$detail?'Detail transaksi':($editing?'Ubah transaksi':'Catat transaksi'))
@section('content')
<div class="page-heading"><div><a class="text-link" href="{{ P::url('transactions') }}">← Transaksi</a><h1>{{ $detail?'Detail transaksi':($editing?'Ubah transaksi':'Catat transaksi') }}</h1><p>{{ $detail?'Rincian catatan keuangan.':'Isi informasi transaksi secara manual.' }}</p></div></div>
<section class="card form-card">
@if($detail)
<dl class="details-list">
@foreach(['Jenis'=>$entry['type']==='income'?'Pemasukan':'Pengeluaran','Kategori'=>$categories[$entry['category']]['name'],'Nominal'=>'Rp'.number_format($entry['amount'],0,',','.'),'Tanggal'=>$entry['date'],'Deskripsi'=>$entry['description'] ?: '—'] as $label=>$value)
<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach
</dl>
<div class="form-actions"><a class="button primary" href="{{ P::url('transaction-edit',['id'=>$id]) }}">Ubah</a></div>
<details class="confirm"><summary>Hapus transaksi</summary><p>Hapus catatan ini dari demo?</p><form method="post" action="{{ route('preview.action','transaction-delete') }}">@csrf<input type="hidden" name="id" value="{{ $id }}"><button class="button danger">Ya, hapus</button></form></details>
@else
<form class="stack" method="post" action="{{ route('preview.action','transaction-save') }}">@csrf
@if($editing)<input type="hidden" name="id" value="{{ $id }}">@endif
<label>Jenis transaksi<select name="type" id="entry-type"><option value="expense" @selected($type==='expense')>Pengeluaran</option><option value="income" @selected($type==='income')>Pemasukan</option></select></label>
<label>Kategori<select name="category" id="entry-category" required>@foreach($categories as $cid=>$c)<option data-type="{{ $c['type'] }}" value="{{ $cid }}" @selected(old('category',$entry['category'] ?? '')==$cid)>{{ $c['name'] }} · {{ $c['type']==='income'?'Pemasukan':'Pengeluaran' }}</option>@endforeach</select></label>
<label>Nominal (Rp)<input name="amount" type="number" min="1" step="1" required value="{{ old('amount',$entry['amount'] ?? '') }}" placeholder="Contoh 25000"></label>
<label>Tanggal<input name="date" type="date" max="{{ $stats['today']->toDateString() }}" required value="{{ old('date',$entry['date'] ?? $stats['today']->toDateString()) }}"></label>
<label>Deskripsi <small>Opsional</small><input name="description" maxlength="200" value="{{ old('description',$entry['description'] ?? '') }}" placeholder="Contoh makan siang"></label>
<div class="form-actions"><button class="button primary">Simpan transaksi</button><a class="button" href="{{ P::url('transactions') }}">Batal</a></div>
</form>
<script src="{{ asset('js/entry-form.js') }}" defer></script>
@endif
</section>
@endsection
