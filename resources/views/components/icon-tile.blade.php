@props(['name', 'tone' => 'blue'])

{{-- Warna punya arti: biru untuk pengeluaran dan budget, toska untuk pemasukan. --}}
<span {{ $attributes->class(['icon-tile', "tone-{$tone}"]) }} aria-hidden="true"><x-icon :name="$name" /></span>
