@extends('layouts.spendwise')

@section('title', 'Transaksi')
@section('period', 'September 2026')

@section('content')
    <header class="page-heading">
        <div><h1>Transaksi</h1><p>Telusuri pemasukan dan pengeluaranmu.</p></div>
        <button class="button primary-button" type="button" data-modal-open><x-icon name="plus" /> Tambah transaksi</button>
    </header>

    <section class="metric-grid metric-grid--three" aria-label="Ringkasan transaksi September">
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--income"><x-icon name="income" /></span> Total pemasukan</dt>
            <dd class="stat-value">Rp{{ number_format($incomeTotal, 0, ',', '.') }}</dd>
            <dd class="stat-note">{{ $incomeCount }} transaksi masuk</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--expense"><x-icon name="expense" /></span> Total pengeluaran</dt>
            <dd class="stat-value">Rp{{ number_format($expenseTotal, 0, ',', '.') }}</dd>
            <dd class="stat-note">{{ $expenseCount }} transaksi keluar</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--budget"><x-icon name="transactions" /></span> Total transaksi</dt>
            <dd class="stat-value">{{ count($transactions) }}</dd>
            <dd class="stat-note">Transaksi bulan ini</dd>
        </dl>
    </section>

    <section class="panel" aria-labelledby="transactions-title" data-transactions>
        <header class="panel-heading">
            <div><h2 id="transactions-title">Daftar transaksi</h2><p>{{ count($transactions) }} transaksi demo pada September 2026</p></div>
            <label class="search-field">
                <x-icon name="search" />
                <span class="sr-only">Cari transaksi</span>
                <input type="search" placeholder="Cari transaksi" data-transaction-search>
            </label>
        </header>
        <div class="transaction-filter" role="group" aria-label="Filter jenis transaksi">
            <button type="button" aria-pressed="true" data-transaction-filter="all">Semua</button>
            <button type="button" aria-pressed="false" data-transaction-filter="income">Pemasukan</button>
            <button type="button" aria-pressed="false" data-transaction-filter="expense">Pengeluaran</button>
        </div>
        <div class="filter-fields">
            <label class="field"><span>Kategori</span>
                <select data-transaction-category>
                    <option value="">Semua kategori</option>
                    @foreach (array_unique(array_column($transactions, 2)) as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field"><span>Tanggal</span><input type="date" data-transaction-date></label>
            <label class="field"><span>Urutkan</span>
                <select data-transaction-sort>
                    <option value="latest">Tanggal terbaru</option>
                    <option value="oldest">Tanggal terlama</option>
                    <option value="highest">Nominal tertinggi</option>
                    <option value="lowest">Nominal terendah</option>
                </select>
            </label>
        </div>
        @include('partials.transaction-table', ['showDetails' => true])
        <p class="empty-state" data-transaction-empty hidden>Tidak ada transaksi yang cocok.</p>
        <p class="sr-only" role="status" data-transaction-count></p>
    </section>
@endsection

@section('dialogs')
    @include('partials.transaction-dialog')
@endsection
