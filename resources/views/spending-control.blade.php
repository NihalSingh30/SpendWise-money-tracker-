@extends('layouts.app')

@section('title', 'Cek belanja')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Cek belanja</h1>
            <p>Lihat dampaknya ke budget sebelum kamu membeli sesuatu.</p>
        </div>
    </header>

    @if (! $summary)
        @include('partials.no-budget')
    @else
        <section class="card">
            <h2>Mau beli apa?</h2>
            <form class="form-stack" action="{{ route('affordability') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <x-text-input name="item" label="Nama barang" maxlength="100" placeholder="Contoh: Sepatu olahraga" />
                    <x-amount-input name="price" label="Harga (Rp)" />
                </div>
                <button class="button primary-button" type="submit">Cek sekarang</button>
            </form>

            @if ($result)
                <div class="check-result" role="status">
                    <h3>{{ $purchase['item'] }}, <x-rupiah :amount="$result->price" /></h3>
                    <p class="status level-{{ $result->level }}">{{ $result->label }}</p>
                    <p>
                        @switch ($result->label)
                            @case('Aman') Harganya masih di dalam batas belanja hari ini. @break
                            @case('Pertimbangkan') Uangnya cukup, tetapi melewati batas hari ini. Batas harianmu setelah ini akan berkurang. @break
                            @default Harganya melebihi uang yang bebas dibelanjakan sampai akhir bulan.
                        @endswitch
                    </p>
                    <dl class="detail-list">
                        @if (! is_null($result->impact))
                            <div><dt>Bagian dari sisa budget</dt><dd>{{ str_replace('.', ',', $result->impact) }}%</dd></div>
                        @endif
                        <div><dt>Sisa budget setelah membeli</dt><dd><x-rupiah :amount="$result->remaining" /></dd></div>
                        <div><dt>Batas harian setelah membeli</dt><dd><x-rupiah :amount="$result->daily_limit" /></dd></div>
                    </dl>
                    <p class="form-note">Ini hanya simulasi, belum dicatat sebagai transaksi.</p>
                </div>
            @endif
        </section>

        @include('partials.daily-limit')
        <div class="card-grid">
            <section class="card">
                <h2 class="figure-label">Sisa budget bulan ini</h2>
                <p class="figure"><x-rupiah :amount="$summary->remaining()" /></p>
                <x-budget-status :used="$summary->spent()" :limit="$summary->budget" />
            </section>
            @include('partials.prediction')
        </div>
    @endif
@endsection
