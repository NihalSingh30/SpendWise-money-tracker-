@extends('layouts.app')

@section('title', 'Statistik')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Statistik sistem</h1>
            <p>Seberapa ramai SpendWise dipakai. Nominal uang user tidak ditampilkan.</p>
        </div>
    </header>

    <div class="card-grid">
        <x-stat-card label="User terdaftar" icon="user"><p class="figure">{{ number_format($userCount, 0, ',', '.') }}</p></x-stat-card>
        <x-stat-card label="Transaksi tercatat" icon="transactions"><p class="figure">{{ number_format($transactionCount, 0, ',', '.') }}</p></x-stat-card>
    </div>

    <div class="card-grid">
        <section class="card">
            <header class="card-heading"><div><h2>User baru</h2><p>14 hari terakhir</p></div></header>
            <x-bar-chart :points="$newUsers" :series="['count' => 'User baru']" unit="user" heading="Tanggal" />
        </section>
        <section class="card">
            <header class="card-heading"><div><h2>Transaksi baru</h2><p>14 hari terakhir, menurut waktu dicatat</p></div></header>
            <x-bar-chart :points="$newTransactions" :series="['count' => 'Transaksi baru']" unit="transaksi" heading="Tanggal" />
        </section>
    </div>

    <section class="card">
        <header class="card-heading"><div><h2>Kategori bawaan yang paling sering dipakai</h2><p>Kategori pribadi user tidak dihitung.</p></div></header>
        @if ($categories->isEmpty())
            <p class="empty-note">Belum ada transaksi.</p>
        @else
            <ul class="category-list">
                @foreach ($categories as $category)
                    <li class="category-item">
                        <x-category-icon :name="$category->name" :type="$category->type" />
                        <div>
                            <div class="category-line">
                                <h3>{{ $category->name }}</h3>
                                <span>{{ number_format($category->transactions_count, 0, ',', '.') }} transaksi</span>
                            </div>
                            <progress value="{{ $category->transactions_count }}" max="{{ $categories->first()->transactions_count }}" aria-label="Dibanding kategori teratas"></progress>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
