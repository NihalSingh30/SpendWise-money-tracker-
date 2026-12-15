@extends('layouts.spendwise')

@section('title', 'Analisis')
@section('period', 'September 2026')

@section('content')
    @php
        arsort($categorySpending);
        $topCategory = array_key_first($categorySpending);
        $highestDay = array_search(max($dailySpending), $dailySpending);
        $change = (1 - $expenseTotal / $previousExpense) * 100;
    @endphp

    <header class="page-heading">
        <div><h1>Analisis pengeluaran</h1><p>Kenali pola belanjamu hingga {{ $daysPassed }} September 2026.</p></div>
        <a class="button" href="{{ route('transactions') }}">Lihat transaksi <x-icon name="arrow" /></a>
    </header>
    <section class="metric-grid metric-grid--three" aria-label="Temuan utama">
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--budget"><x-icon name="wallet" /></span> Kategori terbesar</dt>
            <dd class="stat-value">{{ $topCategory }}</dd>
            <dd class="stat-note">Rp{{ number_format($categorySpending[$topCategory], 0, ',', '.') }}</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--expense"><x-icon name="calendar" /></span> Hari tertinggi</dt>
            <dd class="stat-value">{{ $highestDay }} September</dd>
            <dd class="stat-note">Rp{{ number_format($dailySpending[$highestDay], 0, ',', '.') }} terpakai</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--income"><x-icon name="chart" /></span> Perubahan bulanan</dt>
            <dd class="stat-value">−{{ number_format($change, 1, ',', '.') }}%</dd>
            <dd class="stat-note">Dibanding 1–{{ $daysPassed }} Agustus</dd>
        </dl>
    </section>

    <div class="dashboard-grid">
        <section class="panel" aria-labelledby="weekly-title">
            <header class="panel-heading"><div><h2 id="weekly-title">Arus keuangan</h2><p>Pemasukan dan pengeluaran per minggu</p></div></header>
            @include('partials.cashflow-chart')
        </section>
        <section class="panel" aria-labelledby="category-spending-title">
            <header class="panel-heading"><div><h2 id="category-spending-title">Pengeluaran per kategori</h2><p>Bagian dari total pengeluaran September</p></div></header>
            <ul class="budget-list analytics-category">
                @foreach ($categorySpending as $category => $amount)
                    <li>
                        <div><label for="share-{{ $loop->index }}">{{ $category }}</label><span>Rp{{ number_format($amount, 0, ',', '.') }} · {{ round($amount / $expenseTotal * 100) }}%</span></div>
                        <progress id="share-{{ $loop->index }}" value="{{ $amount }}" max="{{ $expenseTotal }}"></progress>
                    </li>
                @endforeach
            </ul>
        </section>
        <section class="panel" aria-labelledby="daily-title">
            <header class="panel-heading"><div><h2 id="daily-title">Pengeluaran harian</h2><p>1–{{ $daysPassed }} September 2026</p></div></header>
            <div class="daily-chart" role="img" aria-label="Pengeluaran harian dengan puncak pada {{ $highestDay }} September">
                @foreach ($dailySpending as $day => $amount)
                    <span class="daily-bar" style="height: {{ $amount / max($dailySpending) * 100 }}%" title="{{ $day }} Sep · Rp{{ number_format($amount, 0, ',', '.') }}"></span>
                @endforeach
            </div>
            <div class="daily-scale" aria-hidden="true"><span>1 Sep</span><span>8 Sep</span><span>16 Sep</span><span>{{ $daysPassed }} Sep</span></div>
            <details class="daily-details">
                <summary>Lihat angka per hari</summary>
                <dl>
                    @foreach ($dailySpending as $day => $amount)
                        <div><dt>{{ $day }} Sep</dt><dd>Rp{{ number_format($amount, 0, ',', '.') }}</dd></div>
                    @endforeach
                </dl>
            </details>
        </section>
        <section class="panel" aria-labelledby="monthly-title">
            <header class="panel-heading"><div><h2 id="monthly-title">Perbandingan bulanan</h2><p>Pengeluaran pada tanggal 1–{{ $daysPassed }}</p></div></header>
            <ul class="budget-list analytics-category">
                <li>
                    <div><label for="august-spend">Agustus</label><span>Rp{{ number_format($previousExpense, 0, ',', '.') }}</span></div>
                    <progress id="august-spend" value="{{ $previousExpense }}" max="{{ max($previousExpense, $expenseTotal) }}"></progress>
                </li>
                <li>
                    <div><label for="september-spend">September</label><span>Rp{{ number_format($expenseTotal, 0, ',', '.') }}</span></div>
                    <progress id="september-spend" value="{{ $expenseTotal }}" max="{{ max($previousExpense, $expenseTotal) }}"></progress>
                </li>
            </ul>
        </section>
    </div>
@endsection
