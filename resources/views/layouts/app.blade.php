@php
    $user = auth()->user();
    // Di form transaksi tombol "Catat transaksi" tidak diperlukan.
    $isTransactionForm = request()->routeIs('transactions.create', 'transactions.edit');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
</head>
<body @class(['has-mobile-action' => ! $user->isAdmin() && ! $isTransactionForm])>
    <a class="skip-link" href="#main-content">Langsung ke isi</a>
    @include('partials.toasts')
    @include('partials.sidebar')
    <button class="sidebar-backdrop" type="button" aria-label="Tutup menu" data-sidebar-close hidden></button>

    <div class="workspace">
        <header class="topbar">
            <div class="topbar-left">
                <button class="icon-button menu-open" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" data-sidebar-open><x-icon name="menu" /></button>
                <time datetime="{{ now()->toDateString() }}">{{ now()->translatedFormat('l, j F Y') }}</time>
            </div>
            <div class="topbar-right">
                <x-theme-toggle />
                <a class="account-link" href="{{ route('profile.edit') }}" aria-label="Profil {{ $user->name }}">
                    <span class="avatar" aria-hidden="true">{{ $user->initials() }}</span>
                    <span>{{ $user->name }}</span>
                </a>
            </div>
        </header>
        <main class="content" id="main-content" tabindex="-1">
            @yield('content')
        </main>
    </div>

    @unless ($user->isAdmin() || $isTransactionForm)
        <div class="mobile-action">
            <a class="button primary-button" href="{{ route('transactions.create') }}"><x-icon name="plus" /> Catat transaksi</a>
        </div>
    @endunless
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
