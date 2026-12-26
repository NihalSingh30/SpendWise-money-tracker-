<nav class="view-tabs" aria-label="Pilih tampilan transaksi">
    <a href="{{ route('transactions.calendar') }}" @if (request()->routeIs('transactions.calendar')) aria-current="page" @endif>Kalender</a>
    <a href="{{ route('transactions.index') }}" @if (request()->routeIs('transactions.index')) aria-current="page" @endif>Daftar</a>
</nav>
