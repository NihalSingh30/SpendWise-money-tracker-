@extends('layouts.app')

@section('title', 'Kalender transaksi')

@php
    $today = today();
    $income = $days->sum(fn ($day) => $day['income'] ?? 0);
    $expense = $days->sum(fn ($day) => $day['expense'] ?? 0);
    $before = $month->dayOfWeekIso - 1;
    $after = (7 - ($before + $month->daysInMonth) % 7) % 7;
@endphp

@section('content')
    <header class="page-heading">
        <div>
            <h1>Transaksi</h1>
            <p>Klik tanggal untuk melihat transaksinya.</p>
        </div>
        <a class="button primary-button desktop-action" href="{{ route('transactions.create') }}"><x-icon name="plus" /> Catat transaksi</a>
    </header>

    @include('transactions.view-tabs')

    <div class="calendar-layout">
        <section class="card" aria-labelledby="calendar-title">
            <header class="calendar-heading">
                <div class="calendar-month">
                    <a class="button" href="{{ route('transactions.calendar', ['month' => $month->subMonth()->format('Y-m')]) }}" aria-label="Bulan sebelumnya"><x-icon name="previous" /></a>
                    <h2 id="calendar-title">{{ $month->translatedFormat('F Y') }}</h2>
                    @if ($month->isCurrentMonth())
                        <span class="calendar-spacer"></span>
                    @else
                        <a class="button" href="{{ route('transactions.calendar', ['month' => $month->addMonth()->format('Y-m')]) }}" aria-label="Bulan berikutnya"><x-icon name="next" /></a>
                    @endif
                </div>
                <dl class="calendar-total">
                    <div><dt><i class="series-2"></i>Pemasukan</dt><dd class="income-text"><x-rupiah :amount="$income" :signed="$income > 0" /></dd></div>
                    <div><dt><i class="series-1"></i>Pengeluaran</dt><dd><x-rupiah :amount="-$expense" /></dd></div>
                </dl>
            </header>

            <div class="calendar">
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $name)
                    <span class="calendar-name" aria-hidden="true">{{ $name }}</span>
                @endforeach
                @for ($i = 0; $i < $before; $i++) <span class="calendar-day calendar-day--off"></span> @endfor
                @foreach (range(1, $month->daysInMonth) as $number)
                    @php
                        $current = $month->setDay($number);
                        $in = $days[$number]['income'] ?? 0;
                        $out = $days[$number]['expense'] ?? 0;
                        $label = $current->translatedFormat('l, j F Y')
                            .($in ? ', pemasukan '.App\Support\Rupiah::format($in) : '')
                            .($out ? ', pengeluaran '.App\Support\Rupiah::format($out) : '')
                            .($in || $out ? '' : ', tidak ada transaksi');
                    @endphp
                    @if ($current->gt($today))
                        <span class="calendar-day calendar-day--off"><b>{{ $number }}</b></span>
                    @else
                        <a @class(['calendar-day', 'calendar-day--today' => $current->isToday()]) href="{{ route('transactions.calendar', ['date' => $current->toDateString()]) }}#hari" aria-label="{{ $label }}" @if ($date?->isSameDay($current)) aria-current="date" @endif>
                            <b>{{ $number }}</b>
                            @if ($in) <span class="calendar-amount income-text">+{{ App\Support\Rupiah::short($in) }}</span> @endif
                            @if ($out) <span class="calendar-amount">−{{ App\Support\Rupiah::short($out) }}</span> @endif
                            <span class="calendar-dots">@if ($in)<i class="series-2"></i>@endif @if ($out)<i class="series-1"></i>@endif</span>
                        </a>
                    @endif
                @endforeach
                @for ($i = 0; $i < $after; $i++) <span class="calendar-day calendar-day--off"></span> @endfor
            </div>
        </section>

        <section class="card calendar-detail" id="hari" aria-labelledby="day-title">
            @if ($date)
                <header class="card-heading">
                    <div>
                        <h2 id="day-title">{{ $date->translatedFormat('l, j F Y') }}</h2>
                        <p>{{ $transactions->isEmpty() ? 'Tidak ada transaksi di tanggal ini.' : $transactions->count().' transaksi' }}</p>
                    </div>
                    <a class="button" href="{{ route('transactions.create', ['date' => $date->toDateString()]) }}"><x-icon name="plus" /> Catat di tanggal ini</a>
                </header>
                @if ($transactions->isNotEmpty())
                    <ul class="day-list">
                        @foreach ($transactions as $transaction)
                            @php
                                $name = $transaction->description ?? $transaction->category_name;
                            @endphp
                            <li>
                                <x-category-icon :name="$transaction->category_name" :type="$transaction->type" />
                                <span class="day-name">
                                    <a href="{{ route('transactions.show', $transaction) }}">{{ $name }}</a>
                                    @if ($transaction->description) <small>{{ $transaction->category_name }}</small> @endif
                                </span>
                                <strong @class(['amount', 'income-text' => $transaction->type === 'income'])><x-rupiah :amount="$transaction->signedAmount()" signed /></strong>
                                <div class="row-actions">
                                    <x-edit-link :href="route('transactions.edit', $transaction)" :title="'Ubah transaksi '.$name" />
                                    <x-delete-button :id="'delete-transaction-'.$transaction->id" :action="route('transactions.destroy', $transaction)" title="Hapus transaksi">
                                        {{ $name }} sebesar <x-rupiah :amount="$transaction->amount" /> akan dihapus dan tidak bisa dikembalikan.
                                    </x-delete-button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            @else
                <h2 id="day-title">Pilih tanggal</h2>
                <p>Klik salah satu tanggal di kalender untuk melihat transaksinya.</p>
            @endif
        </section>
    </div>
@endsection
