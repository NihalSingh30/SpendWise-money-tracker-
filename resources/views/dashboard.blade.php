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

    @if ($summary)
        @include('partials.daily-limit')
        @include('partials.warnings')

        <div class="card-grid">
            <section class="card">
                <h2 class="figure-label">Sisa budget bulan ini</h2>
                <p class="figure"><x-rupiah :amount="$summary->remaining()" /></p>
                <x-budget-status :used="$summary->spent()" :limit="$summary->budget" />
                <p class="figure-note">Bulan sudah berjalan {{ $summary->monthProgress() }}%</p>
            </section>
            @include('partials.prediction')
        </div>
    @else
        @include('partials.no-budget')
    @endif

    <div class="card-grid card-grid--three">
        <section class="card"><h2 class="figure-label">Saldo</h2><p class="figure"><x-rupiah :amount="$balance" /></p></section>
        <section class="card"><h2 class="figure-label">Pemasukan bulan ini</h2><p class="figure"><x-rupiah :amount="$income" /></p></section>
        <section class="card"><h2 class="figure-label">Pengeluaran bulan ini</h2><p class="figure"><x-rupiah :amount="$expense" /></p></section>
    </div>

    @if ($summary)
        <section class="card">
            <header class="card-heading">
                <div><h2>Budget per kategori</h2><p>Yang paling perlu diperhatikan ada di atas.</p></div>
                <a href="{{ route('budgets.index') }}">Atur budget</a>
            </header>
            @if ($summary->budgetedCategories()->isEmpty())
                <p class="empty-note">Belum ada budget kategori.</p>
            @else
                <ul class="category-list">
                    @foreach ($summary->budgetedCategories() as $category)
                        <li>
                            <div class="category-line">
                                <h3>{{ $category->name }}</h3>
                                <span><x-rupiah :amount="$category->spent" /> dari <x-rupiah :amount="$category->limit" /></span>
                            </div>
                            <x-budget-status :used="$category->spent" :limit="$category->limit" :fixed="$category->is_fixed" bar />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    <div class="card-grid">
        <section class="card">
            <header class="card-heading"><h2>Pengeluaran 6 bulan terakhir</h2><a href="{{ route('analytics') }}">Lihat analisis</a></header>
            @if ($months->sum('expense') === 0)
                <p class="empty-note">Belum ada pengeluaran.</p>
            @else
                <x-bar-chart :points="$months" :series="['expense' => 'Pengeluaran']" heading="Bulan" />
            @endif
        </section>
        <section class="card">
            <header class="card-heading"><h2>Transaksi terbaru</h2><a href="{{ route('transactions.index') }}">Lihat semua</a></header>
            @if ($transactions->isEmpty())
                <p class="empty-note">Belum ada transaksi.</p>
            @else
                <ul class="item-list">
                    @foreach ($transactions as $transaction)
                        <li>
                            <span>{{ $transaction->description ?? $transaction->category_name }}<small>{{ $transaction->category_name }} · {{ $transaction->transaction_date->translatedFormat('j M Y') }}</small></span>
                            <strong><x-rupiah :amount="$transaction->signedAmount()" signed /></strong>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
