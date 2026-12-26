@extends('layouts.app')

@section('title', $transaction->exists ? 'Ubah transaksi' : 'Catat transaksi')

@section('content')
    <header class="page-heading">
        <div>
            <h1>@yield('title')</h1>
            <p>Isi jumlah dalam rupiah, tanpa koma.</p>
        </div>
    </header>

    <section class="card form-card">
        <form class="form-stack" action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}" method="POST" data-type-form>
            @csrf
            @if ($transaction->exists) @method('PUT') @endif

            <x-type-choice legend="Jenis transaksi" :selected="old('type', $transaction->type)" />
            <x-amount-input name="amount" label="Jumlah (Rp)" :value="$transaction->amount" />

            <div class="form-grid">
                <div class="field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
                        <option value="">Pilih kategori</option>
                        <x-category-options :categories="$categories" :selected="old('category_id', $transaction->category_id)" />
                    </select>
                    @error('category_id') <p class="field-error" id="category_id-error">{{ $message }}</p> @enderror
                    <p class="form-note">Belum ada yang cocok? <a href="{{ route('categories.create') }}">Tambah kategori</a></p>
                </div>
                <x-text-input name="transaction_date" label="Tanggal" type="date" :value="$transaction->transaction_date->toDateString()" min="2000-01-01" :max="today()->toDateString()" />
            </div>

            <x-text-input name="description" label="Deskripsi (opsional)" :value="$transaction->description" :required="false" maxlength="255" placeholder="Contoh: Makan siang di kantin" />

            <div class="form-actions">
                <button class="button primary-button" type="submit">Simpan</button>
                <a class="button" href="{{ session('transactions_url', route('transactions.index')) }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
