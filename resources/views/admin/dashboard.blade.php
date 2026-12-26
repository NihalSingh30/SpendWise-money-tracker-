@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Ringkasan sistem</h1>
            <p>Jumlah total di SpendWise. Data keuangan pribadi user tidak ditampilkan.</p>
        </div>
    </header>
    <div class="card-grid card-grid--three">
        <section class="card"><h2 class="figure-label">User terdaftar</h2><p class="figure">{{ number_format($userCount, 0, ',', '.') }}</p></section>
        <section class="card"><h2 class="figure-label">Kategori bawaan</h2><p class="figure">{{ number_format($categoryCount, 0, ',', '.') }}</p></section>
        <section class="card"><h2 class="figure-label">Transaksi tercatat</h2><p class="figure">{{ number_format($transactionCount, 0, ',', '.') }}</p></section>
    </div>
@endsection
