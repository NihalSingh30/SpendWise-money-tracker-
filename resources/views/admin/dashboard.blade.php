@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Dashboard admin</h1>
            <p>Kelola SpendWise dari sini. Data keuangan user tidak ditampilkan.</p>
        </div>
    </header>
    <div class="card-grid card-grid--three">
        <x-stat-card label="User terdaftar" icon="user"><p class="figure">{{ number_format($userCount, 0, ',', '.') }}</p></x-stat-card>
        <x-stat-card label="Kategori bawaan" icon="tag"><p class="figure">{{ number_format($categoryCount, 0, ',', '.') }}</p></x-stat-card>
        <x-stat-card label="Transaksi tercatat" icon="transactions"><p class="figure">{{ number_format($transactionCount, 0, ',', '.') }}</p></x-stat-card>
    </div>
    <section class="card">
        <h2>Yang bisa kamu lakukan</h2>
        <ul class="item-list">
            <li><x-icon-tile name="tag" /><span>Kelola kategori bawaan<small>Kategori yang langsung tersedia untuk semua user.</small></span><a class="button" href="{{ route('admin.categories.index') }}">Buka<span class="sr-only"> Kategori</span></a></li>
            <li><x-icon-tile name="user" /><span>Lihat daftar user<small>Cari akun menurut nama atau email.</small></span><a class="button" href="{{ route('admin.users') }}">Buka<span class="sr-only"> User</span></a></li>
            <li><x-icon-tile name="chart" /><span>Lihat statistik<small>Seberapa ramai SpendWise dipakai.</small></span><a class="button" href="{{ route('admin.analytics') }}">Buka<span class="sr-only"> Statistik</span></a></li>
        </ul>
    </section>
@endsection
