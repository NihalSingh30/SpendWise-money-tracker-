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
        <x-stat-card label="Budget bulan ini" icon="wallet">
            <p class="figure"><x-rupiah :amount="$summary->budget" /></p>
            <p class="figure-note">Batas semua pengeluaranmu di {{ now()->translatedFormat('F') }}.</p>
        </x-stat-card>
        <x-stat-card label="Terpakai" icon="expense">
            <p class="figure"><x-rupiah :amount="$summary->spent()" /></p>
            <x-budget-status :used="$summary->spent()" :limit="$summary->budget" bar />
        </x-stat-card>
        <x-stat-card label="Tersisa" icon="balance">
            <p class="figure"><x-rupiah :amount="$summary->remaining()" /></p>
            <p class="figure-note">Untuk {{ $summary->daysLeft() }} hari lagi. Bulan sudah berjalan {{ $summary->monthProgress() }}%.</p>
        </x-stat-card>
    </div>

    <section class="card">
        <header class="card-heading">
            <div><h2>Budget per kategori</h2><p>Batasi pengeluaran untuk kategori tertentu, misalnya Makanan.</p></div>
            @if ($summary->budgetedCategories()->isNotEmpty())
                <a class="button primary-button" href="{{ route('budgets.categories.create', $budget) }}"><x-icon name="plus" /> Tambah budget kategori</a>
            @endif
        </header>

        @if ($summary->budgetedCategories()->isEmpty())
            <div class="empty-state empty-state--inside">
                <x-icon-tile name="tag" />
                <h3>Belum ada budget kategori</h3>
                <p>Kamu bisa membagi <x-rupiah :amount="$summary->budget" /> ke beberapa kategori supaya lebih mudah dijaga. Langkah ini opsional.</p>
                <a class="button primary-button" href="{{ route('budgets.categories.create', $budget) }}"><x-icon name="plus" /> Tambah budget kategori</a>
            </div>
        @else
            <dl class="split-summary">
                <div><dt>Sudah dibagi ke kategori</dt><dd><x-rupiah :amount="$summary->budget - $summary->unallocated()" /></dd></div>
                <div><dt>Belum dibagi</dt><dd><x-rupiah :amount="$summary->unallocated()" /></dd></div>
            </dl>
            <ul class="category-list">
                @foreach ($summary->budgetedCategories() as $category)
                    <li class="budget-item">
                        <x-category-icon :name="$category->name" />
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
    </section>

    @if ($summary->categoriesWithoutBudget()->isNotEmpty())
        <section class="card">
            <h2>Belanja tanpa budget kategori</h2>
            <p class="figure-note">Total <x-rupiah :amount="$summary->categoriesWithoutBudget()->sum('spent')" />. Tetap mengurangi budget bulanan, tetapi kategorinya belum punya batas.</p>
            <ul class="item-list">
                @foreach ($summary->categoriesWithoutBudget() as $category)
                    <li>
                        <x-category-icon :name="$category->name" />
                        <span>{{ $category->name }}<small>Terpakai <x-rupiah :amount="$category->spent" /></small></span>
                        @if ($summary->unallocated() > 0)
                            <a class="button" href="{{ route('budgets.categories.create', ['budget' => $budget, 'category' => $category->id]) }}">Beri budget<span class="sr-only"> untuk {{ $category->name }}</span></a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
