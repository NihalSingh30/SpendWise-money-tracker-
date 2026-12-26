@extends('ui.layout')
@php
use App\Support\SpendWisePreview as P;
$rp = fn($n) => 'Rp'.number_format($n,0,',','.');
$month = $stats['today']->locale('id')->translatedFormat('F Y');
@endphp
@section('title','Ringkasan')
@section('content')
<div class="page-heading"><div><div class="eyebrow">{{ $month }}</div><h1>Halo, {{ explode(' ',$data['name'])[0] }}.</h1><p>Ini ringkasan keuanganmu bulan ini.</p></div>
<a class="button primary desktop-record" href="{{ P::url('transaction-create') }}">@include('ui.icon',['icon'=>'plus']) Catat transaksi</a></div>
@if($data['budget'] > 0)
<section class="daily-card">
    <div><div class="eyebrow blue">BATAS HARI INI</div><h2>Masih aman dibelanjakan hari ini</h2>
    <div class="daily-amount">{{ $rp(max(0,$stats['leftToday'])) }}</div>
    <p>{{ $stats['leftToday'] < 0 ? 'Terlampaui '.$rp(abs($stats['leftToday'])) : 'Dari batas '.$rp($stats['limit']).' hari ini' }}</p></div>
    <div class="daily-aside"><div class="muted">Sisa hari bulan ini</div><strong>{{ $stats['days'] }} hari</strong><p>Tagihan yang belum dibayar sudah disisihkan dari batas belanja.</p><a class="text-link" href="{{ P::url('spending-control') }}">Lihat kontrol belanja →</a></div>
</section>
<div class="two-grid">
    <section class="card"><div class="muted">Sisa budget bulanan</div><div class="card-number">{{ $rp($stats['remaining']) }}</div>
    @php [$label,$tone] = P::status($stats['expense'] / $data['budget'] * 100); @endphp
    <div class="progress"><span class="{{ $tone }}" style="width:{{ min(100,$stats['expense']/$data['budget']*100) }}%"></span></div>
    <p>{{ round($stats['expense']/$data['budget']*100) }}% terpakai · {{ $label }} · {{ round($stats['today']->day/$stats['today']->daysInMonth*100) }}% bulan berjalan</p></section>
    <section class="card"><div class="muted">Prediksi akhir bulan</div><div class="card-number">{{ $stats['forecast'] === null ? 'Data belum cukup' : $rp($stats['forecast']) }}</div>
    <p>{{ $stats['forecast'] === null ? 'Prediksi tersedia mulai tanggal 8.' : ($stats['forecast'] > $data['budget'] ? 'Prediksi melebihi budget bulanan.' : 'Prediksi dalam budget bulanan.') }}</p></section>
</div>
@else
<section class="card"><h2>Atur budget dulu</h2><p>Tambahkan budget untuk melihat batas harian dan prediksi.</p><a class="button primary" href="{{ P::url('budgets') }}">Atur budget</a></section>
@endif
<div class="three-grid">
@foreach(['Saldo keseluruhan'=>'balance','Pemasukan bulan ini'=>'income','Pengeluaran bulan ini'=>'expense'] as $label=>$key)
<section class="card"><div class="muted">{{ $label }}</div><div class="metric-number">{{ $rp($stats[$key]) }}</div></section>
@endforeach
</div>
<div class="two-grid lower">
<section class="card"><div class="section-head"><h2>Budget kategori</h2><a class="text-link" href="{{ P::url('budgets') }}">Kelola →</a></div>
@if($data['budget'] > 0) @include('ui.category-progress') @else <p>Atur budget untuk membagi kategori.</p> @endif
</section>
<section class="card"><div class="section-head"><h2>Arus bulanan</h2><a class="text-link" href="{{ P::url('analytics') }}">Analisis →</a></div>
@include('ui.month-chart')
</section>
</div>
<section class="card"><div class="section-head"><h2>Transaksi terbaru</h2><a class="text-link" href="{{ P::url('transactions') }}">Lihat semua →</a></div>
@include('ui.table',['rows'=>$recent,'actions'=>false])
</section>
@endsection
