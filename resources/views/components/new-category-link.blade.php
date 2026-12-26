@props(['from'])

<a class="new-category" href="{{ route('categories.create', ['from' => $from]) }}" data-keep-draft>
    <x-icon name="plus" />
    <span><strong>Buat kategori baru</strong><small>Kalau tidak ada yang cocok di daftar</small></span>
</a>
