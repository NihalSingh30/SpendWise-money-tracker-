@extends('layouts.app')

@section('title', 'Budget')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Budget {{ now()->translatedFormat('F Y') }}</h1>
            <p>
                @if ($defaultBudget)
                    Bulan depan memakai budget pokok <x-rupiah :amount="$defaultBudget->amount" />.
                @else
                    Budget ini hanya untuk bulan ini. Bulan depan perlu diatur lagi.
                @endif
            </p>
        </div>
        <a class="button primary-button" href="{{ route('budgets.edit', $budget) }}"><x-icon name="edit" /> Ubah budget</a>
    </header>

    <div class="card-grid card-grid--three">
        <section class="card">
            <h2 class="figure-label">Budget bulan ini</h2>
            <p class="figure"><x-rupiah :amount="$summary->budget" /></p>
            <p class="figure-note"><x-rupiah :amount="$summary->unallocated()" /> belum dialokasikan ke kategori</p>
        </section>
        <section class="card">
            <h2 class="figure-label">Terpakai</h2>
            <p class="figure"><x-rupiah :amount="$summary->spent()" /></p>
            <x-budget-status :used="$summary->spent()" :limit="$summary->budget" />
        </section>
        <section class="card">
            <h2 class="figure-label">Tersisa</h2>
            <p class="figure"><x-rupiah :amount="$summary->remaining()" /></p>
            <p class="figure-note">Bulan sudah berjalan {{ $summary->monthProgress() }}%</p>
        </section>
    </div>

    @include('partials.warnings')

    <section class="card">
        <header class="card-heading">
            <div><h2>Budget per kategori</h2><p>Bagi budget bulanan ke kategori yang ingin kamu jaga.</p></div>
            <a href="{{ route('budgets.categories.create', $budget) }}">Tambah kategori</a>
        </header>

        @if ($summary->budgetedCategories()->isEmpty())
            <p class="empty-note">Belum ada budget kategori. Bagian ini boleh dikosongkan.</p>
        @else
            <ul class="category-list">
                @foreach ($summary->budgetedCategories() as $category)
                    <li class="budget-item">
                        <div>
                            <div class="category-line">
                                <h3>{{ $category->name }}</h3>
                                <span><x-rupiah :amount="$category->spent" /> dari <x-rupiah :amount="$category->limit" /></span>
                            </div>
                            <x-budget-status :used="$category->spent" :limit="$category->limit" :fixed="$category->is_fixed" bar />
                        </div>
                        <div class="row-actions">
                            <x-edit-link :href="route('budgets.categories.edit', $category->category_budget_id)" :title="'Ubah budget '.$category->name" />
                            <x-delete-button :id="'delete-'.$category->category_budget_id" :action="route('budgets.categories.destroy', $category->category_budget_id)" :title="'Hapus budget '.$category->name">
                                Transaksinya tetap tersimpan. Yang dihapus hanya batas budget kategori ini.
                                <x-slot:fields><x-scope-choice selected="onward" legend="Hapus untuk" /></x-slot:fields>
                            </x-delete-button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($summary->spentWithoutCategoryBudget() > 0)
            <p class="empty-note">Pengeluaran di kategori lain yang tidak punya budget: <x-rupiah :amount="$summary->spentWithoutCategoryBudget()" />.</p>
        @endif
    </section>
@endsection
