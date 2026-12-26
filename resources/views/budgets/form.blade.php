@extends('layouts.app')

@section('title', $budget->exists ? 'Ubah budget' : 'Atur budget')

@section('content')
    <header class="page-heading">
        <div>
            <h1>@yield('title')</h1>
            <p>Tentukan batas pengeluaranmu untuk {{ now()->translatedFormat('F Y') }}.</p>
        </div>
    </header>

    <section class="card form-card">
        <form class="form-stack" action="{{ $budget->exists ? route('budgets.update', $budget) : route('budgets.store') }}" method="POST">
            @csrf
            @if ($budget->exists) @method('PUT') @endif

            <x-amount-input name="amount" label="Budget sebulan (Rp)" :value="$budget->amount" />
            <x-scope-choice :selected="old('scope', $scope)" />
            <p class="form-note">Pilih "Bulan ini dan seterusnya" supaya budget terisi otomatis setiap bulan baru. Bulan yang sudah lewat tidak berubah.</p>

            <div class="form-actions">
                <button class="button primary-button" type="submit">Simpan</button>
                @if ($budget->exists) <a class="button" href="{{ route('budgets.index') }}">Batal</a> @endif
            </div>
        </form>
    </section>
@endsection
