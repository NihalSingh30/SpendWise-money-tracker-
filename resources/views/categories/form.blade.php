@extends('layouts.app')

@section('title', $category->exists ? 'Ubah kategori' : 'Tambah kategori')

@section('content')
    <header class="page-heading">
        <div>
            <h1>@yield('title')</h1>
            <p>{{ auth()->user()->isAdmin() ? 'Perubahan langsung terlihat oleh semua user.' : 'Kategori ini hanya terlihat olehmu.' }}</p>
        </div>
    </header>

    <section class="card form-card">
        <form class="form-stack" action="{{ $category->exists ? route("{$routePrefix}.update", $category) : route("{$routePrefix}.store") }}" method="POST" data-type-form>
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <x-text-input name="name" label="Nama kategori" :value="$category->name" maxlength="50" />

            @isset($backUrl)
                <input type="hidden" name="from" value="{{ request('from') }}">
            @endisset

            @if (isset($backUrl) && request('from') === 'budget')
                <div>
                    <input type="hidden" name="type" value="expense">
                    <p>Jenis: Pengeluaran</p>
                    <p class="form-note">Budget hanya untuk kategori pengeluaran.</p>
                </div>
            @elseif ($isUsed)
                <div>
                    <input type="hidden" name="type" value="{{ $category->type }}">
                    <p>Jenis: {{ $category->type === 'expense' ? 'Pengeluaran' : 'Pemasukan' }}</p>
                    <p class="form-note">Tidak bisa diubah karena kategori ini sudah digunakan.</p>
                    @error('type') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            @else
                <x-type-choice legend="Jenis kategori" :selected="old('type', $category->type)" />
            @endif

            <div data-for-type="expense">
                <label class="check-field"><input type="checkbox" name="is_fixed" value="1" @checked(old('_token') ? old('is_fixed') : $category->is_fixed)> Pengeluaran tetap</label>
                <p class="form-note">Untuk tagihan rutin seperti kos. Dihitung sekali dalam prediksi, tidak dirata-ratakan per hari.</p>
            </div>

            <div class="form-actions">
                <button class="button primary-button" type="submit">{{ isset($backUrl) ? 'Simpan dan lanjutkan' : 'Simpan' }}</button>
                <a class="button" href="{{ $backUrl ?? route("{$routePrefix}.index") }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
