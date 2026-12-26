@extends('layouts.app')

@section('title', 'Analisis')

@php
    $expense = $report->expense();
    $categories = $report->categories();
    $busiestDay = $report->busiestDay();
    $comparison = $report->comparison();
    $months = $report->months();
    $monthUrl = fn ($month) => route('analytics', ['month' => $month->format('Y-m'), 'period' => $period]);
@endphp

@section('content')
    <header class="page-heading">
        <div>
            <h1>Analisis {{ $month->translatedFormat('F Y') }}</h1>
            <p>Lihat ke mana saja uangmu keluar.</p>
        </div>
        <nav class="month-nav" aria-label="Pilih bulan">
            <a class="button" href="{{ $monthUrl($month->subMonth()) }}">Bulan sebelumnya</a>
            @unless ($month->isCurrentMonth())
                <a class="button" href="{{ $monthUrl($month->addMonth()) }}">Bulan berikutnya</a>
            @endunless
        </nav>
    </header>

    <div class="card-grid card-grid--three">
        <x-stat-card label="Pengeluaran" icon="expense">
            <p class="figure"><x-rupiah :amount="$expense" /></p>
            <p class="figure-note">
                @if ($comparison->previous === 0)
                    Tidak ada pengeluaran di {{ $comparison->period }} untuk dibandingkan.
                @elseif ($comparison->difference === 0)
                    Sama dengan {{ $comparison->period }}.
                @else
                    <x-rupiah :amount="abs($comparison->difference)" /> {{ $comparison->difference > 0 ? 'lebih banyak' : 'lebih sedikit' }} dari {{ $comparison->period }}.
                @endif
            </p>
        </x-stat-card>
        <x-stat-card label="Kategori terbesar" icon="tag">
            <p class="figure">{{ $categories->first()->name ?? 'Belum ada' }}</p>
            @if ($categories->isNotEmpty()) <p class="figure-note"><x-rupiah :amount="$categories->first()->total" /> di {{ $month->translatedFormat('F Y') }}</p> @endif
        </x-stat-card>
        <x-stat-card label="Hari paling boros" icon="calendar">
            <p class="figure">{{ $busiestDay?->date->translatedFormat('l, j M') ?? 'Belum ada' }}</p>
            @if ($busiestDay) <p class="figure-note"><x-rupiah :amount="$busiestDay->total" />, di luar tagihan</p> @endif
        </x-stat-card>
    </div>

    <section class="card" id="pengeluaran">
        <header class="card-heading">
            <div><h2>Pengeluaran</h2><p>{{ $period === 'month' ? '6 bulan terakhir' : $month->translatedFormat('F Y') }}</p></div>
            <nav class="tabs" aria-label="Kelompokkan grafik">
                @foreach ($periods as $value => $label)
                    <a href="{{ route('analytics', ['month' => $month->format('Y-m'), 'period' => $value]) }}#pengeluaran" @if ($period === $value) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </header>
        @if ($points->sum('expense') === 0)
            <p class="empty-note">Belum ada pengeluaran di periode ini.</p>
        @else
            <x-bar-chart :points="$points" :series="['expense' => 'Pengeluaran']" :heading="['day' => 'Tanggal', 'week' => 'Minggu', 'month' => 'Bulan'][$period]" />
        @endif
    </section>

    <div class="card-grid">
        <section class="card">
            <header class="card-heading"><div><h2>Pengeluaran per kategori</h2><p>{{ $month->translatedFormat('F Y') }}</p></div></header>
            @if ($categories->isEmpty())
                <p class="empty-note">Belum ada pengeluaran di bulan ini.</p>
            @else
                <ul class="category-list">
                    @foreach ($categories as $category)
                        <li class="category-item">
                            <x-category-icon :name="$category->name" />
                            <div>
                                <div class="category-line">
                                    <h3>{{ $category->name }}</h3>
                                    <span><x-rupiah :amount="$category->total" /> · {{ number_format($category->total / $expense * 100, 1, ',', '.') }}%</span>
                                </div>
                                <progress value="{{ $category->total }}" max="{{ $expense }}" aria-label="Bagian dari pengeluaran"></progress>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
        <section class="card">
            <header class="card-heading"><div><h2>Pemasukan dan pengeluaran</h2><p>6 bulan terakhir</p></div></header>
            @if ($months->sum('expense') + $months->sum('income') === 0)
                <p class="empty-note">Belum ada transaksi di periode ini.</p>
            @else
                <x-bar-chart :points="$months" :series="['expense' => 'Pengeluaran', 'income' => 'Pemasukan']" heading="Bulan" />
            @endif
        </section>
    </div>
@endsection
