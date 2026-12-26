@extends('layouts.app')

@section('title', 'Detail transaksi')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Detail transaksi</h1>
            <p><a href="{{ session('transactions_url', route('transactions.index')) }}">Kembali ke daftar transaksi</a></p>
        </div>
    </header>

    <section class="card form-card">
        <h2 class="figure-label">{{ $transaction->type === 'expense' ? 'Pengeluaran' : 'Pemasukan' }}</h2>
        <p class="figure"><x-rupiah :amount="$transaction->signedAmount()" signed /></p>
        <dl class="detail-list">
            <div><dt>Kategori</dt><dd>{{ $transaction->category_name }}</dd></div>
            <div><dt>Tanggal</dt><dd>{{ $transaction->transaction_date->translatedFormat('l, j F Y') }}</dd></div>
            <div><dt>Deskripsi</dt><dd>{{ $transaction->description ?? 'Tidak diisi' }}</dd></div>
        </dl>
        <div class="form-actions">
            <a class="button primary-button" href="{{ route('transactions.edit', $transaction) }}">Ubah</a>
            <x-delete-button id="delete-transaction" :action="route('transactions.destroy', $transaction)" title="Hapus transaksi">
                {{ $transaction->description ?? $transaction->category_name }} sebesar <x-rupiah :amount="$transaction->amount" /> akan dihapus dan tidak bisa dikembalikan.
            </x-delete-button>
        </div>
    </section>
@endsection
