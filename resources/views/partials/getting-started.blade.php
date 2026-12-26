{{-- Panduan untuk user baru. Hilang sendiri setelah budget dan transaksi pertama ada. --}}
@php
    $steps = [
        ['done' => $hasBudget, 'title' => 'Atur budget dulu', 'text' => 'Isi batas pengeluaranmu untuk sebulan. Dari sini batas harian dihitung.', 'url' => route('budgets.index'), 'action' => 'Atur budget'],
        ['done' => $hasTransactions, 'title' => 'Catat transaksi pertama', 'text' => 'Masukkan uang yang kamu terima atau belanjakan.', 'url' => route('transactions.create'), 'action' => 'Catat transaksi'],
    ];
    $next = collect($steps)->search(fn ($step) => ! $step['done']);
@endphp

<section class="card">
    <h2>Mulai dari sini</h2>
    <p class="figure-note">Dua langkah supaya SpendWise bisa menghitung batas belanjamu.</p>
    <ol class="steps">
        @foreach ($steps as $index => $step)
            <li @class(['step', 'step--done' => $step['done'], 'step--next' => $index === $next])>
                <span class="step-number">@if ($step['done'])<x-icon name="check" /><span class="sr-only">Selesai</span>@else{{ $index + 1 }}@endif</span>
                <div>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['text'] }}</p>
                </div>
                @unless ($step['done'])
                    <a @class(['button', 'primary-button' => $index === $next]) href="{{ $step['url'] }}">{{ $step['action'] }}</a>
                @endunless
            </li>
        @endforeach
    </ol>
</section>
