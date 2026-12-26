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
        <p @class(['limit-line', 'limit-line--over' => $summary->dailyLeft() < 0])>
            <span>{{ $summary->dailyLeft() < 0 ? 'Batas hari ini terlampaui' : 'Masih aman dibelanjakan hari ini' }} <strong><x-rupiah :amount="abs($summary->dailyLeft())" /></strong></span>
            <a href="{{ route('dashboard') }}">Lihat hitungannya</a>
        </p>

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
                <div class="check-result level-{{ $result->level }}" role="status">
                    <div class="verdict">
                        <div>
                            <h3>{{ $result->label }}</h3>
                            <p>
                                @if ($result->level === 'safe')
                                    Harganya masih di dalam batas belanja hari ini.
                                @elseif ($result->level === 'watch')
                                    Uangnya cukup, tetapi melewati batas hari ini. Batas harianmu setelah ini akan berkurang.
                                @elseif ($summary->freeMoney() > 0)
                                    Harganya melebihi uang yang bebas dibelanjakan sampai akhir bulan, yaitu <x-rupiah :amount="$summary->freeMoney()" />.
                                @else
                                    Tidak ada lagi uang yang bebas dibelanjakan bulan ini.
                                @endif
                                @if ($result->level === 'over' && $summary->unpaidBills() > 0)
                                    <x-rupiah :amount="$summary->unpaidBills()" /> dari sisa budgetmu sudah disisihkan untuk tagihan.
                                @endif
                            </p>
                        </div>
                        <p class="verdict-item"><span>{{ $purchase['item'] }}</span><strong><x-rupiah :amount="$result->price" /></strong></p>
                    </div>
                    <dl class="impact-list">
                        @if (! is_null($result->impact))
                            <div>
                                <dt>Memakai sisa budget</dt>
                                <dd>{{ str_replace('.', ',', $result->impact) }}%</dd>
                                <dd class="impact-note"><progress class="level-{{ $result->level }}" value="{{ min($result->impact, 100) }}" max="100" aria-hidden="true"></progress><x-rupiah :amount="$result->price" /> dari <x-rupiah :amount="$summary->remaining()" /></dd>
                            </div>
                        @endif
                        <div>
                            <dt>Sisa budget setelah membeli</dt>
                            <dd><x-rupiah :amount="$result->remaining" /></dd>
                            <dd class="impact-note">Sekarang <x-rupiah :amount="$summary->remaining()" /></dd>
                        </div>
                        <div>
                            <dt>Batas harian setelah membeli</dt>
                            <dd><x-rupiah :amount="$result->daily_limit" /></dd>
                            <dd class="impact-note">Sekarang <x-rupiah :amount="$summary->dailyLimit()" /></dd>
                        </div>
                    </dl>
                    <p class="form-note">Ini hanya simulasi, belum dicatat sebagai transaksi.</p>
                </div>
            @else
                <div class="result-guide">
                    <h3>Arti hasilnya</h3>
                    <ul>
                        <li><span class="status level-safe">Aman</span> Masih di dalam batas belanja hari ini.</li>
                        <li><span class="status level-watch">Pertimbangkan</span> Uangnya cukup, tetapi batas harianmu akan berkurang.</li>
                        <li><span class="status level-over">Tidak aman</span> Melebihi uang yang bebas dibelanjakan bulan ini.</li>
                    </ul>
                </div>
            @endif
        </section>
    @endif
@endsection
