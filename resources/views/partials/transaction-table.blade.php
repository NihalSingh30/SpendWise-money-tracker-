<div class="table-scroll" tabindex="0" role="region" aria-label="Tabel transaksi September">
    <table>
        <caption class="sr-only">Transaksi contoh September 2026</caption>
        <thead><tr><th scope="col">Transaksi</th><th scope="col" class="table-full-column">Kategori</th><th scope="col" class="table-full-column">Tanggal</th><th scope="col" class="amount">Jumlah</th>@if ($showDetails ?? false)<th scope="col"><span class="sr-only">Tindakan</span></th>@endif</tr></thead>
        <tbody>
            @foreach ($transactions as [$name, $method, $category, $icon, $day, $amount, $type])
                <tr data-transaction-type="{{ $type }}" data-category="{{ $category }}" data-date="2026-09-{{ sprintf('%02d', $day) }}" data-amount="{{ $amount }}">
                    <th scope="row">
                        <span class="transaction-name">
                            <span class="transaction-icon transaction-icon--{{ $icon }}"><x-icon :name="$icon" /></span>
                            <span>
                                <span>{{ $name }}</span>
                                <small>{{ $method }}</small>
                                <small class="table-compact-meta">{{ $category }} · <time datetime="2026-09-{{ sprintf('%02d', $day) }}">{{ $day }} Sep</time></small>
                            </span>
                        </span>
                    </th>
                    <td class="table-full-column"><span class="category-tag">{{ $category }}</span></td>
                    <td class="table-full-column"><time datetime="2026-09-{{ sprintf('%02d', $day) }}">{{ $day }} Sep</time></td>
                    <td class="amount amount--{{ $type }}">{{ $type === 'income' ? '+' : '−' }}Rp{{ number_format($amount, 0, ',', '.') }}</td>
                    @if ($showDetails ?? false)
                        <td class="details-cell">
                            <details class="transaction-details">
                                <summary aria-label="Detail {{ $name }}">Detail</summary>
                                <dl>
                                    <div><dt>Jenis</dt><dd>{{ $type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}</dd></div>
                                    <div><dt>Deskripsi</dt><dd>{{ $name }}</dd></div>
                                    <div><dt>Metode</dt><dd>{{ $method }}</dd></div>
                                </dl>
                            </details>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
