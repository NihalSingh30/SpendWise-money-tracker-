@extends('layouts.spendwise')

@section('title', 'Kontrol Belanja')
@section('period', 'September 2026')

@section('content')
    <header class="page-heading">
        <div><h1>Kontrol belanja</h1><p>Pantau batas harian dan coba rencana pembelian dengan data demo per {{ $daysPassed }} September.</p></div>
        <a class="button" href="{{ route('budget') }}">Lihat anggaran <x-icon name="arrow" /></a>
    </header>
    <section class="metric-grid metric-grid--three" aria-label="Ringkasan kontrol belanja">
        <dl class="metric-card balance-card">
            <dt><span class="metric-icon"><x-icon name="chart" /></span> Batas harian</dt>
            <dd class="stat-value">Rp{{ number_format($dailyLimit, 0, ',', '.') }}</dd>
            <dd class="stat-note">{{ $remainingDays }} hari tersisa, termasuk hari ini</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--income"><x-icon name="wallet" /></span> Sisa anggaran</dt>
            <dd class="stat-value">Rp{{ number_format($remainingBudget, 0, ',', '.') }}</dd>
            <dd class="stat-note">Dari Rp{{ number_format($monthlyBudget, 0, ',', '.') }}</dd>
        </dl>
        <dl class="metric-card">
            <dt><span class="metric-icon metric-icon--budget"><x-icon name="report" /></span> Prediksi akhir bulan</dt>
            <dd class="stat-value">Rp{{ number_format($predictedExpense, 0, ',', '.') }}</dd>
            <dd class="stat-note">Berdasarkan pengeluaran hingga hari ini</dd>
        </dl>
    </section>

    <div class="spending-layout">
        <section class="panel" id="affordability" aria-labelledby="purchase-title">
            <header class="panel-heading"><div><h2 id="purchase-title">Apakah pembelian ini masuk anggaran?</h2><p>Simulasikan dampaknya pada sisa anggaran dan batas harian.</p></div></header>
            <form class="budget-form" data-purchase-form data-remaining-budget="{{ $remainingBudget }}" data-remaining-days="{{ $remainingDays }}">
                <div class="form-grid">
                    <label class="field"><span>Nama barang</span><input name="item" type="text" maxlength="100" pattern=".*\S.*" placeholder="Contoh: Buku kuliah" required></label>
                    <label class="field"><span>Harga (Rp)</span><input name="price" type="number" min="1" max="999999999999" step="1" inputmode="numeric" placeholder="125000" required></label>
                </div>
                <button class="button primary-button" type="submit">Hitung dampak</button>
            </form>
            <div class="purchase-result" role="status" aria-live="polite" data-purchase-result hidden>
                <div class="purchase-result-heading"><h3 data-purchase-item></h3><span class="purchase-status" data-purchase-status></span></div>
                <dl>
                    <div><dt>Dampak terhadap sisa anggaran</dt><dd data-purchase-impact></dd></div>
                    <div><dt>Sisa anggaran setelah pembelian</dt><dd data-purchase-budget></dd></div>
                    <div><dt>Batas harian sebelum pembelian</dt><dd>Rp{{ number_format($dailyLimit, 0, ',', '.') }}</dd></div>
                    <div><dt>Batas harian setelah pembelian</dt><dd data-purchase-daily></dd></div>
                </dl>
            </div>
        </section>
        <section class="panel report-panel" aria-labelledby="status-title">
            <header class="panel-heading"><div><h2 id="status-title">Status anggaran</h2><p>Prediksi masih di bawah batas bulanan.</p></div></header>
            <dl class="report-summary">
                <div><dt>Rata-rata pengeluaran per hari</dt><dd>Rp{{ number_format($averageSpending, 0, ',', '.') }}</dd></div>
                <div><dt>Perkiraan sisa akhir bulan</dt><dd>Rp{{ number_format($monthlyBudget - $predictedExpense, 0, ',', '.') }}</dd></div>
            </dl>
            <aside class="budget-alert"><x-icon name="info" /><p>Kategori Lainnya sudah melampaui batas.</p></aside>
        </section>
    </div>
@endsection
