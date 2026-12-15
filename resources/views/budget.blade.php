@extends('layouts.spendwise')

@section('title', 'Anggaran')
@section('period', 'September 2026')

@section('content')
    @php
        $total = array_sum(array_column($budgetCategories, 1));
        $spent = array_sum(array_column($budgetCategories, 2));
        $usedPercent = round($spent / $total * 100);
    @endphp

    <header class="page-heading">
        <div><h1>Anggaran</h1><p>Atur batas pengeluaran dan pantau pemakaian setiap kategori.</p></div>
        <a class="button primary-button" href="#category-form"><x-icon name="plus" /> Tambah kategori</a>
    </header>

    <section class="metric-grid" aria-label="Ringkasan anggaran">
        <dl class="metric-card balance-card">
            <dt><span class="metric-icon"><x-icon name="wallet" /></span> Anggaran bulanan</dt>
            <dd class="stat-value">Rp{{ number_format($total, 0, ',', '.') }}</dd>
            <dd class="stat-note">Batas pengeluaran September</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--expense"><x-icon name="expense" /></span> Terpakai</dt>
            <dd class="stat-value">Rp{{ number_format($spent, 0, ',', '.') }}</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--income"><x-icon name="income" /></span> Tersisa</dt>
            <dd class="stat-value">Rp{{ number_format($total - $spent, 0, ',', '.') }}</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--budget"><x-icon name="chart" /></span> Pemakaian</dt>
            <dd class="stat-value">{{ $usedPercent }}%</dd>
            <progress aria-label="Pemakaian anggaran bulanan" value="{{ $spent }}" max="{{ $total }}">{{ $usedPercent }}%</progress>
        </dl>
    </section>

    <div class="budget-layout">
        <section class="panel" aria-labelledby="category-list-title">
            <header class="panel-heading">
                <div><h2 id="category-list-title">Anggaran per kategori</h2><p>Pengeluaran dan sisa tiap kategori</p></div>
            </header>
            <div class="budget-table">
                @foreach ($budgetCategories as [$category, $limit, $used])
                    @php($percent = round($used / $limit * 100))
                    <article class="budget-row">
                        <div class="budget-row-heading"><h3>{{ $category }}</h3><strong @class(['budget-over' => $used > $limit])>{{ $percent }}%</strong></div>
                        <progress aria-label="Pemakaian anggaran {{ $category }}: {{ $percent }} persen" value="{{ min($used, $limit) }}" max="{{ $limit }}" @class(['progress-warning' => $percent >= 80])>{{ $percent }}%</progress>
                        <div class="budget-row-values">
                            <span>Rp{{ number_format($used, 0, ',', '.') }} dari Rp{{ number_format($limit, 0, ',', '.') }}</span>
                            <span @class(['budget-over' => $used > $limit])>{{ $used > $limit ? 'Terlewati' : 'Sisa' }} Rp{{ number_format(abs($limit - $used), 0, ',', '.') }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <div class="panel-stack">
            <section class="panel" aria-labelledby="monthly-budget-title">
                <header class="panel-heading"><div><h2 id="monthly-budget-title">Atur anggaran bulanan</h2><p>Perubahan pada form ini hanya demo.</p></div></header>
                <form class="budget-form" data-budget-form>
                    <div class="field"><label for="monthly-budget">Jumlah anggaran (Rp)</label><input id="monthly-budget" name="monthly_budget" type="number" min="1" step="1" value="{{ $total }}" inputmode="numeric" required></div>
                    <div class="field"><label for="budget-month">Periode</label><input id="budget-month" name="month" type="month" value="2026-09" required></div>
                    <button class="button primary-button" type="submit">Simpan anggaran</button>
                </form>
            </section>
            <section class="panel" id="category-form" tabindex="-1" aria-labelledby="category-budget-title">
                <header class="panel-heading"><div><h2 id="category-budget-title">Tambah kategori</h2><p>Perubahan pada form ini hanya demo.</p></div></header>
                <form class="budget-form" data-budget-form>
                    <div class="field">
                        <label for="category-name">Kategori pengeluaran</label>
                        <select id="category-name" name="category" required>
                            <option value="">Pilih kategori</option>
                            <option>Belanja</option><option>Tagihan</option><option>Kesehatan</option>
                        </select>
                    </div>
                    <div class="field"><label for="category-amount">Batas anggaran (Rp)</label><input id="category-amount" name="amount" type="number" min="1" step="1" placeholder="800000" inputmode="numeric" required></div>
                    <button class="button primary-button" type="submit">Tambah kategori</button>
                </form>
            </section>
        </div>
    </div>
@endsection
