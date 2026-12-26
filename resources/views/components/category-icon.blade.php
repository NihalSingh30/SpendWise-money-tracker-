@props(['name', 'type' => 'expense'])

{{-- Ikon untuk kategori bawaan. Kategori lain memakai ikon label. --}}
@php
    $icon = match (mb_strtolower($name)) {
        'makanan' => 'food',
        'transportasi' => 'transport',
        'pendidikan' => 'book',
        'hiburan' => 'play',
        'belanja' => 'cart',
        'tagihan' => 'report',
        'kesehatan' => 'heart',
        'uang saku', 'penghasilan' => 'wallet',
        'bonus/hadiah' => 'gift',
        default => 'tag',
    };
@endphp
<x-icon-tile :name="$icon" :tone="$type === 'income' ? 'teal' : 'blue'" {{ $attributes }} />
