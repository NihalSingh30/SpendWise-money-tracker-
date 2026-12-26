@extends('layouts.guest')

@section('title', 'Tahu berapa yang aman dibelanjakan')

@section('header-actions')
    <nav aria-label="Akun">
        @auth
            <a class="button primary-button" href="{{ route(auth()->user()->homeRoute()) }}">Dashboard</a>
        @else
            <a class="button" href="{{ route('login') }}">Masuk</a>
        @endauth
    </nav>
@endsection

@section('content')
    <main class="landing" id="main-content" tabindex="-1">
        <section class="landing-hero">
            <div>
                <h1>Berapa uang yang masih aman kamu belanjakan hari ini?</h1>
                <p>SpendWise menghitungnya dari budget dan pengeluaranmu, jadi kamu bisa memutuskan sebelum membeli.</p>
                @guest
                    <div class="landing-actions">
                        <a class="button primary-button" href="{{ route('register') }}">Buat akun gratis</a>
                        <a class="button" href="{{ route('login') }}">Sudah punya akun</a>
                    </div>
                @endguest
            </div>
            <figure class="preview">
                <div class="card focus-card">
                    <div>
                        <p class="figure-label">Masih aman dibelanjakan hari ini</p>
                        <p class="figure">Rp40.000</p>
                        <progress value="20000" max="60000" aria-label="Contoh batas harian terpakai"></progress>
                        <p class="figure-note">Terpakai Rp20.000 dari batas Rp60.000</p>
                    </div>
                </div>
                <div class="card category-item">
                    <x-category-icon name="Makanan" />
                    <div>
                        <div class="category-line"><strong>Makanan</strong><span>Rp390.000 dari Rp600.000</span></div>
                        <x-budget-status :used="390000" :limit="600000" bar />
                    </div>
                </div>
                <figcaption>Contoh tampilan di dashboard</figcaption>
            </figure>
        </section>

        <section>
            <h2>Cara kerjanya</h2>
            <ol class="how-list">
                <li><span class="step-number">1</span><h3>Atur budget</h3><p>Tentukan batas pengeluaranmu untuk sebulan.</p></li>
                <li><span class="step-number">2</span><h3>Catat transaksi</h3><p>Masukkan setiap uang yang masuk dan keluar.</p></li>
                <li><span class="step-number">3</span><h3>Lihat batas hari ini</h3><p>SpendWise memberi tahu berapa yang masih aman dibelanjakan.</p></li>
            </ol>
        </section>

        <section>
            <h2>Yang kamu dapatkan</h2>
            <ul class="feature-list">
                <li class="card"><x-icon-tile name="calendar" /><h3>Batas harian</h3><p>Sisa budget dibagi ke hari yang tersisa, dan menyesuaikan setiap hari.</p></li>
                <li class="card"><x-icon-tile name="chart" /><h3>Prediksi total pengeluaran bulan ini</h3><p>Lihat lebih awal apakah pengeluaranmu akan melewati budget.</p></li>
                <li class="card"><x-icon-tile name="cart" /><h3>Cek belanja</h3><p>Masukkan harga barang dan lihat dampaknya sebelum membeli.</p></li>
            </ul>
        </section>
    </main>
@endsection
