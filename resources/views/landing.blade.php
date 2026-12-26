@extends('layouts.guest')

@section('title', 'Tahu berapa yang aman dibelanjakan')

@section('header-actions')
    <nav aria-label="Akun">
        @auth
            <a class="button primary-button" href="{{ route(auth()->user()->homeRoute()) }}">Buka SpendWise</a>
        @else
            <a class="button" href="{{ route('login') }}">Masuk</a>
        @endauth
    </nav>
@endsection

@section('content')
    <main class="landing" id="main-content" tabindex="-1">
        <h1>Berapa uang yang masih aman kamu belanjakan hari ini?</h1>
        <p>SpendWise menghitungnya dari budget dan pengeluaranmu, jadi kamu bisa memutuskan sebelum membeli.</p>
        @guest
            <div class="landing-actions">
                <a class="button primary-button" href="{{ route('register') }}">Buat akun</a>
            </div>
        @endguest
        <ul class="feature-list">
            <li class="card"><h2>Batas harian</h2><p>Sisa budget dibagi ke hari yang tersisa, dan menyesuaikan setiap kali kamu belanja.</p></li>
            <li class="card"><h2>Prediksi akhir bulan</h2><p>Lihat lebih awal apakah pengeluaranmu akan melewati budget.</p></li>
            <li class="card"><h2>Cek belanja</h2><p>Masukkan harga barang dan lihat dampaknya sebelum membeli.</p></li>
        </ul>
    </main>
@endsection
