@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Halo, {{ auth()->user()->name }}</h1>
            <p>Ini kondisi keuanganmu bulan ini.</p>
        </div>
        <a class="button primary-button desktop-action" href="{{ route('transactions.create') }}"><x-icon name="plus" /> Catat transaksi</a>
    </header>

    @include('partials.demo-notice')

    <section class="card focus-card">
        <h2 class="figure-label">Masih aman dibelanjakan hari ini</h2>
        <p class="figure"><x-rupiah :amount="$summary['daily_limit'] - $summary['spent_today']" /></p>
        <progress value="{{ $summary['spent_today'] }}" max="{{ $summary['daily_limit'] }}" aria-label="Batas harian terpakai"></progress>
        <p class="figure-note">Terpakai <x-rupiah :amount="$summary['spent_today']" /> dari batas <x-rupiah :amount="$summary['daily_limit']" /></p>
    </section>

    <div class="card-grid">
        <section class="card">
            <h2 class="figure-label">Sisa budget bulan ini</h2>
            <p class="figure"><x-rupiah :amount="$summary['budget'] - $summary['spent']" /></p>
            <x-budget-status :used="$summary['spent']" :limit="$summary['budget']" />
            <p class="figure-note">Bulan berjalan {{ $summary['month_progress'] }}%</p>
        </section>
        <section class="card">
            <h2 class="figure-label">Prediksi akhir bulan</h2>
            <p class="figure"><x-rupiah :amount="$summary['prediction']" /></p>
            <p class="figure-note">Masih di bawah budget <x-rupiah :amount="$summary['budget']" /></p>
        </section>
    </div>

    <div class="card-grid card-grid--three">
        <section class="card"><h2 class="figure-label">Saldo</h2><p class="figure"><x-rupiah :amount="$summary['balance']" /></p></section>
        <section class="card"><h2 class="figure-label">Pemasukan bulan ini</h2><p class="figure"><x-rupiah :amount="$summary['income']" /></p></section>
        <section class="card"><h2 class="figure-label">Pengeluaran bulan ini</h2><p class="figure"><x-rupiah :amount="$summary['spent']" /></p></section>
    </div>

    <section class="card">
        <header class="card-heading">
            <div><h2>Budget per kategori</h2><p>Yang paling perlu diperhatikan ada di atas.</p></div>
            <a href="{{ route('budgets.index') }}">Atur budget</a>
        </header>
        <ul class="category-list">
            @foreach ($categories as $category)
                <li>
                    <div class="category-line">
                        <h3>{{ $category['name'] }}</h3>
                        <span><x-rupiah :amount="$category['used']" /> dari <x-rupiah :amount="$category['limit']" /></span>
                    </div>
                    <x-budget-status :used="$category['used']" :limit="$category['limit']" bar />
                </li>
            @endforeach
        </ul>
    </section>

    <div class="card-grid">
        <section class="card">
            <header class="card-heading"><div><h2>Pengeluaran 6 bulan terakhir</h2><p>Dalam juta rupiah</p></div></header>
            @php($highest = max(array_column($months, 'total')))
            <ol class="bar-chart">
                @foreach ($months as $month)
                    <li>
                        <span>{{ number_format($month['total'] / 1000000, 1, ',', '.') }}</span>
                        <span class="bar-space" aria-hidden="true"><span class="bar" style="height: {{ round($month['total'] / $highest * 100) }}%"></span></span>
                        <span>{{ $month['label'] }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
        <section class="card">
            <header class="card-heading"><h2>Transaksi terbaru</h2><a href="{{ route('transactions.index') }}">Lihat semua</a></header>
            <ul class="item-list">
                @foreach ($transactions as $transaction)
                    <li>
                        <span>{{ $transaction['name'] }}<small>{{ $transaction['category'] }} · {{ $transaction['date'] }}</small></span>
                        <strong><x-rupiah :amount="$transaction['amount']" signed /></strong>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
