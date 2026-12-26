@extends('layouts.app')

@section('title', 'Kategori')

@php
    $isAdmin = auth()->user()->isAdmin();
@endphp

@section('content')
    <header class="page-heading">
        <div>
            <h1>Kategori</h1>
            <p>{{ $isAdmin ? 'Kategori bawaan, dipakai bersama oleh semua user.' : 'Kelompokkan transaksi sesuai kebutuhanmu.' }}</p>
        </div>
        <a class="button primary-button" href="{{ route("{$routePrefix}.create") }}"><x-icon name="plus" /> Tambah kategori</a>
    </header>

    <section class="card" aria-labelledby="categories-title">
        <header class="card-heading">
            <div>
                <h2 id="categories-title">{{ $isAdmin ? 'Kategori bawaan' : 'Kategori pribadi' }}</h2>
                <p>{{ $isAdmin ? 'Perubahan langsung terlihat oleh semua user.' : 'Hanya kamu yang bisa melihat dan mengubahnya.' }}</p>
            </div>
        </header>

        @if ($categories->isEmpty())
            <p class="empty-note">Belum ada. {{ $isAdmin ? '' : 'Tambahkan kategori yang belum tersedia di bawah, misalnya Skincare atau Laundry.' }}</p>
        @else
            <div class="table-scroll">
                <table class="data-table category-table stack-table">
                    <thead><tr><th scope="col">Nama</th><th scope="col">Jenis</th><th scope="col">Dipakai</th><th scope="col" class="actions">Aksi</th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            @php
                                $hasTransactions = $category->transactions_count > 0;
                                $hasBudget = $category->category_budgets_count > 0;
                                $usage = implode(', ', array_filter([
                                    $hasTransactions ? number_format($category->transactions_count, 0, ',', '.').' transaksi' : null,
                                    $hasBudget ? 'ada budget' : null,
                                ]));

                                // Penjelasan di dialog Hapus: apa yang perlu dilepas dulu
                                $blocked = match (true) {
                                    $usage === '' => null,
                                    $isAdmin => "{$category->name} masih dipakai oleh user ({$usage}), jadi tidak bisa dihapus. Namanya tetap bisa diubah.",
                                    default => "{$category->name} masih dipakai ({$usage})."
                                        .($hasTransactions ? ' Pindahkan transaksinya ke kategori lain, atau hapus transaksinya.' : '')
                                        .($hasBudget ? ' Hapus budgetnya di halaman Budget dengan pilihan "Bulan ini dan seterusnya". Kategori yang pernah punya budget di bulan yang sudah lewat tetap disimpan sebagai riwayat.' : ''),
                                };
                            @endphp
                            <tr>
                                <th scope="row"><span class="cell-title"><x-category-icon :name="$category->name" :type="$category->type" />{{ $category->name }}</span></th>
                                <td>{{ $category->type === 'expense' ? 'Pengeluaran' : 'Pemasukan' }}{{ $category->is_fixed ? ' tetap' : '' }}</td>
                                <td class="wide">{{ $usage ?: 'Belum dipakai' }}</td>
                                <td class="actions">
                                    <div class="row-actions">
                                        <x-edit-link :href="route($routePrefix.'.edit', $category)" :title="'Ubah kategori '.$category->name" />
                                        <x-delete-button :id="'delete-category-'.$category->id" :action="route($routePrefix.'.destroy', $category)" :title="'Hapus kategori '.$category->name"
                                            :blocked="$blocked">
                                            Kategori ini tidak akan muncul lagi di pilihan {{ $isAdmin ? 'semua user' : 'kategorimu' }}.
                                        </x-delete-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @unless ($isAdmin)
        <section class="card">
            <header class="card-heading">
                <div>
                    <h2>Kategori bawaan</h2>
                    <p>Siap dipakai dan tidak bisa diubah.</p>
                </div>
            </header>
            <div class="card-grid default-categories">
                @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $type => $label)
                    <div>
                        <h3>{{ $label }}</h3>
                        <ul class="chip-list">
                            @foreach ($defaults[$type] ?? [] as $category)
                                <li @class(['chip', 'chip--income' => $category->type === 'income'])>{{ $category->name }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>
    @endunless
@endsection
