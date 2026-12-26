@extends('layouts.app')

@section('title', 'Budget')

@php
    // Data contoh. Diganti data user saat fitur budget dibuat.
    $budget = 2500000;
    $categories = [
        ['name' => 'Makanan', 'used' => 560000, 'limit' => 800000],
        ['name' => 'Transportasi', 'used' => 260000, 'limit' => 400000],
        ['name' => 'Hiburan', 'used' => 155000, 'limit' => 300000],
        ['name' => 'Pendidikan', 'used' => 110000, 'limit' => 300000],
        ['name' => 'Lainnya', 'used' => 210000, 'limit' => 700000],
    ];
    $used = array_sum(array_column($categories, 'used'));
@endphp

@section('content')
    <header class="page-heading">
        <div>
            <h1>Budget</h1>
            <p>Atur batas pengeluaran bulanan dan per kategori.</p>
        </div>
    </header>

    @include('partials.demo-notice')

    <div class="card-grid card-grid--three">
        <section class="card"><h2 class="figure-label">Budget bulanan</h2><p class="figure"><x-rupiah :amount="$budget" /></p></section>
        <section class="card"><h2 class="figure-label">Terpakai</h2><p class="figure"><x-rupiah :amount="$used" /></p><x-budget-status :used="$used" :limit="$budget" /></section>
        <section class="card"><h2 class="figure-label">Tersisa</h2><p class="figure"><x-rupiah :amount="$budget - $used" /></p></section>
    </div>

    <div class="card-grid">
        <section class="card">
            <h2>Budget bulanan</h2>
            <form class="form-stack" data-demo-form>
                <div class="field"><label for="monthly-budget">Jumlah (Rp)</label><input id="monthly-budget" name="amount" type="number" min="1" step="1" value="{{ $budget }}" inputmode="numeric" required></div>
                <button class="button primary-button" type="submit">Simpan budget</button>
            </form>
        </section>
        <section class="card">
            <h2>Tambah budget kategori</h2>
            <form class="form-stack" data-demo-form>
                <div class="field"><label for="category-name">Kategori</label><select id="category-name" name="category" required><option value="">Pilih kategori</option><option>Belanja</option><option>Tagihan</option><option>Kesehatan</option></select></div>
                <div class="field"><label for="category-amount">Jumlah (Rp)</label><input id="category-amount" name="amount" type="number" min="1" step="1" placeholder="0" inputmode="numeric" required></div>
                <button class="button primary-button" type="submit">Tambah</button>
            </form>
        </section>
    </div>

    <section class="card">
        <h2>Budget per kategori</h2>
        <ul class="category-list">
            @foreach ($categories as $category)
                <li>
                    <div class="category-line">
                        <h3>{{ $category['name'] }}</h3>
                        <span><x-rupiah :amount="$category['used']" /> dari <x-rupiah :amount="$category['limit']" /></span>
                    </div>
                    <x-budget-status :used="$category['used']" :limit="$category['limit']" bar />
                </li>
            @endforeach
        </ul>
    </section>
@endsection
