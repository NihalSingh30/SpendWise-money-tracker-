@props(['points', 'series', 'unit' => 'rupiah', 'heading' => 'Periode'])

{{--
    points: daftar titik berisi label, title, dan nilainya
    series: [nama kolom nilai => teks], paling banyak dua. Contoh: ['expense' => 'Pengeluaran']
    Nominal lengkap muncul saat batang diarahkan atau disentuh (lihat app.js), dan selalu ada di tabel.
--}}
@php
    $highest = max(1, $points->max(fn ($point) => max(array_map(fn ($key) => $point->$key, array_keys($series)))));
    $isDense = $points->count() > 12;
    $format = fn ($value) => $unit === 'rupiah' ? App\Support\Rupiah::format($value) : number_format($value, 0, ',', '.')." {$unit}";
    $short = fn ($value) => $unit === 'rupiah' ? App\Support\Rupiah::short($value) : $value;
    $describe = fn ($point) => $point->title.': '.implode(', ', array_map(
        fn ($key) => (count($series) > 1 ? mb_strtolower($series[$key]).' ' : '').$format($point->$key), array_keys($series)));
@endphp

@if (count($series) > 1)
    <ul class="chart-legend">
        @foreach (array_values($series) as $index => $name)
            <li><span class="legend-mark series-{{ $index + 1 }}" aria-hidden="true"></span>{{ $name }}</li>
        @endforeach
    </ul>
@endif

<div class="chart" data-chart>
    <ol @class(['bar-chart', 'bar-chart--dense' => $isDense]) style="--count: {{ $points->count() }}" aria-hidden="true">
        @foreach ($points as $point)
            <li data-chart-text="{{ $describe($point) }}">
                @if (! $isDense && count($series) === 1)
                    <span class="bar-value">{{ $short($point->{array_key_first($series)}) }}</span>
                @endif
                <span class="bar-space">
                    @foreach (array_keys($series) as $index => $key)
                        <span class="bar series-{{ $index + 1 }}" style="height: {{ round($point->$key / $highest * 100, 2) }}%"></span>
                    @endforeach
                </span>
                {{-- Di grafik yang rapat, hanya sebagian tanggal yang ditulis. --}}
                <span class="bar-label">{{ ! $isDense || $loop->first || $loop->iteration % 5 === 0 ? $point->label : '' }}</span>
            </li>
        @endforeach
    </ol>
    <p class="chart-readout" data-chart-readout aria-hidden="true">Arahkan atau sentuh batang untuk melihat angkanya.</p>
    <details class="chart-table">
        <summary>Lihat sebagai tabel</summary>
        <table>
            <thead><tr><th scope="col">{{ $heading }}</th>@foreach ($series as $name)<th scope="col" class="amount">{{ $name }}</th>@endforeach</tr></thead>
            <tbody>
                @foreach ($points as $point)
                    <tr><th scope="row">{{ $point->title }}</th>@foreach (array_keys($series) as $key)<td class="amount">{{ $format($point->$key) }}</td>@endforeach</tr>
                @endforeach
            </tbody>
        </table>
    </details>
</div>
