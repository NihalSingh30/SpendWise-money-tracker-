@extends('layouts.spendwise')

@section('title', 'Dashboard')
@section('period', 'September 2026')
@section('content-class', 'overview-content')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Ringkasan keuanganmu</h1>
            <p>Ringkasan demo per {{ $daysPassed }} September 2026.</p>
        </div>
        <button class="button primary-button" type="button" data-modal-open><x-icon name="plus" /> Tambah transaksi</button>
    </header>

    <section class="metric-grid" aria-label="Posisi keuangan September 2026">
        <dl class="metric-card balance-card">
            <dt><span class="metric-icon"><x-icon name="wallet" /></span> Saldo tersedia</dt>
            <dd class="stat-value" data-count-rupiah="{{ $incomeTotal - $expenseTotal }}">Rp{{ number_format($incomeTotal - $expenseTotal, 0, ',', '.') }}</dd>
            <dd class="stat-note">Dari {{ $incomeCount + $expenseCount }} transaksi</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--income"><x-icon name="income" /></span> Pemasukan</dt>
            <dd class="stat-value" data-count-rupiah="{{ $incomeTotal }}">Rp{{ number_format($incomeTotal, 0, ',', '.') }}</dd>
            <dd class="stat-note">{{ $incomeCount }} transaksi masuk</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--expense"><x-icon name="expense" /></span> Pengeluaran</dt>
            <dd class="stat-value" data-count-rupiah="{{ $expenseTotal }}">Rp{{ number_format($expenseTotal, 0, ',', '.') }}</dd>
            <dd class="stat-note">{{ $expenseCount }} transaksi keluar</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--budget"><x-icon name="chart" /></span> Batas harian</dt>
            <dd class="stat-value" data-count-rupiah="{{ $dailyLimit }}">Rp{{ number_format($dailyLimit, 0, ',', '.') }}</dd>
            <dd class="stat-note"><a href="{{ route('spending-control') }}">Kontrol belanja</a> · {{ $remainingDays }} hari tersisa</dd>
        </dl>
    </section>

    <div class="dashboard-grid">
        <section class="panel" id="analytics" tabindex="-1" aria-labelledby="analytics-title">
            <header class="panel-heading">
                <div><h2 id="analytics-title">Arus keuangan</h2><p>Pemasukan dan pengeluaran per minggu</p></div>
                <a class="panel-link" href="{{ route('analytics') }}">Analisis <x-icon name="arrow" /></a>
            </header>
            @include('partials.cashflow-chart')
            <dl class="chart-summary">
                <div><dt>Rata-rata pengeluaran</dt><dd>Rp{{ number_format($averageSpending, 0, ',', '.') }} <span>/ hari</span></dd></div>
                <div><dt>Dibanding 1–{{ $daysPassed }} Agustus</dt><dd class="positive">Turun {{ number_format((1 - $expenseTotal / $previousExpense) * 100, 1, ',', '.') }}%</dd></div>
            </dl>
        </section>

        <section class="panel budget-panel" id="budget" tabindex="-1" aria-labelledby="budget-title">
            <header class="panel-heading">
                <div><h2 id="budget-title">Anggaran bulanan</h2><p>Pemakaian per kategori</p></div>
                <a class="icon-button" href="{{ route('budget') }}" aria-label="Kelola anggaran"><x-icon name="arrow" /></a>
            </header>
            @php($usedPercent = round($expenseTotal / $monthlyBudget * 100))
            <div class="budget-total">
                <div class="budget-ring" style="--used: {{ $usedPercent }}%" aria-hidden="true"><span>{{ $usedPercent }}%</span></div>
                <div><strong>Rp{{ number_format($remainingBudget, 0, ',', '.') }} tersisa</strong><p>{{ $usedPercent }}% dari Rp{{ number_format($monthlyBudget, 0, ',', '.') }} terpakai</p></div>
            </div>
            <ul class="budget-list">
                @foreach ($budgetCategories as [$category, $limit, $used])
                    @php($percent = round($used / $limit * 100))
                    <li>
                        <div><label for="budget-{{ $loop->index }}">{{ $category }}</label><span>{{ $percent }}%</span></div>
                        <progress id="budget-{{ $loop->index }}" value="{{ min($used, $limit) }}" max="{{ $limit }}" @class(['progress-warning' => $percent >= 80])>{{ $percent }}%</progress>
                    </li>
                @endforeach
            </ul>
            <aside class="budget-alert">
                <x-icon name="info" />
                <p>Kategori Lainnya melebihi anggaran.</p>
                <button class="icon-button" type="button" aria-label="Tutup peringatan anggaran" data-alert-close><x-icon name="close" /></button>
            </aside>
        </section>

        <section class="panel" id="transactions" tabindex="-1" aria-labelledby="transactions-title">
            <header class="panel-heading">
                <div><h2 id="transactions-title">Transaksi terbaru</h2></div>
                <a class="panel-link" href="{{ route('transactions') }}">Lihat semua <x-icon name="arrow" /></a>
            </header>
            @include('partials.transaction-table', ['transactions' => array_slice($transactions, 0, 4)])
        </section>

        <section class="panel report-panel" id="report" tabindex="-1" aria-labelledby="report-title">
            <header class="panel-heading">
                <div><h2 id="report-title">Prediksi akhir bulan</h2><p>Estimasi pengeluaran September</p></div>
                <a class="icon-button" href="{{ route('spending-control') }}" aria-label="Lihat kontrol belanja"><x-icon name="arrow" /></a>
            </header>
            <p class="stat-value">Rp{{ number_format($predictedExpense, 0, ',', '.') }}</p>
            <dl class="report-summary">
                <div><dt>Anggaran bulanan</dt><dd>Rp{{ number_format($monthlyBudget, 0, ',', '.') }}</dd></div>
                <div><dt>Perkiraan sisa anggaran</dt><dd>Rp{{ number_format($monthlyBudget - $predictedExpense, 0, ',', '.') }}</dd></div>
            </dl>
            <label class="sr-only" for="report-progress">Perkiraan pemakaian anggaran</label>
            <progress id="report-progress" value="{{ $predictedExpense }}" max="{{ $monthlyBudget }}">{{ round($predictedExpense / $monthlyBudget * 100) }}%</progress>
        </section>
    </div>
@endsection

@section('dialogs')
    @include('partials.transaction-dialog')
@endsection
