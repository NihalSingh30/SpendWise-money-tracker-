@extends('layouts.app')

@section('title', $categoryBudget->exists ? 'Ubah budget '.$categoryBudget->category->name : 'Tambah budget kategori')

@section('content')
    <header class="page-heading">
        <div>
            <h1>@yield('title')</h1>
            <p>Bagian dari budget {{ now()->translatedFormat('F Y') }} sebesar <x-rupiah :amount="$budget->amount" />.</p>
        </div>
    </header>

    <section class="card form-card">
        <form class="form-stack" action="{{ $categoryBudget->exists ? route('budgets.categories.update', $categoryBudget) : route('budgets.categories.store', $budget) }}" method="POST">
            @csrf
            @if ($categoryBudget->exists) @method('PUT') @endif

            @unless ($categoryBudget->exists)
                <div class="field">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->optionLabel() }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="field-error" id="category_id-error">{{ $message }}</p> @enderror
                    <p class="form-note">Belum ada yang cocok? <a href="{{ route('categories.create') }}">Tambah kategori</a></p>
                </div>
            @endunless

            <x-amount-input name="amount" label="Budget kategori (Rp)" :value="$categoryBudget->amount" />
            <x-scope-choice :selected="old('scope', $scope)" />

            <div class="form-actions">
                <button class="button primary-button" type="submit">Simpan</button>
                <a class="button" href="{{ route('budgets.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection
