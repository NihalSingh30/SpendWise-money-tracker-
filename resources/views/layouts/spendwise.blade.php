<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('description', 'Pengelolaan keuangan pribadi SpendWise.')">
    <title>@yield('title') — SpendWise</title>
    @include('partials.theme-assets')
</head>
<body class="dashboard-page">
    <a class="skip-link" href="#main-content">Langsung ke isi</a>
    <aside class="sidebar" id="sidebar" aria-label="Menu SpendWise" data-sidebar>
        <header class="sidebar-header">
            <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><x-icon name="brand" /></span>SpendWise</a>
            <button class="icon-button menu-close" type="button" aria-label="Tutup menu" data-sidebar-close><x-icon name="close" /></button>
        </header>
        <nav class="main-nav" aria-label="Navigasi utama">
            <p class="section-label">Keuangan</p>
            <ul>
                <li><a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="overview" /> Ringkasan</a></li>
                <li><a href="{{ route('transactions') }}" @if (request()->routeIs('transactions')) aria-current="page" @endif><x-icon name="transactions" /> Transaksi</a></li>
                <li><a href="{{ route('budget') }}" @if (request()->routeIs('budget')) aria-current="page" @endif><x-icon name="wallet" /> Anggaran</a></li>
                <li><a href="{{ route('analytics') }}" @if (request()->routeIs('analytics')) aria-current="page" @endif><x-icon name="chart" /> Analisis</a></li>
                <li><a href="{{ route('spending-control') }}" @if (request()->routeIs('spending-control')) aria-current="page" @endif><x-icon name="report" /> Kontrol Belanja</a></li>
            </ul>
            <p class="section-label">Akun</p>
            <ul>
                <li><a href="{{ route('profile') }}" @if (request()->routeIs('profile')) aria-current="page" @endif><x-icon name="user" /> Profil saya</a></li>
            </ul>
        </nav>
        <footer class="sidebar-footer">
            <a href="{{ route('login') }}"><x-icon name="logout" /> Keluar</a>
        </footer>
    </aside>
    <div class="sidebar-backdrop" aria-hidden="true" data-sidebar-close></div>
    <div class="workspace">
        <header class="topbar">
            <div class="topbar-left">
                <button class="icon-button menu-open" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" data-sidebar-open><x-icon name="menu" /></button>
                <p>@yield('title')</p>
            </div>
            <div class="account-nav">
                @hasSection('period')
                    <span class="period-chip"><x-icon name="calendar" /><time datetime="2026-09">September 2026</time></span>
                @endif
                @include('partials.theme-toggle')
                <a class="account-link" href="{{ route('profile') }}" aria-label="Profil Raka Aditya">
                    <span class="account-avatar" aria-hidden="true">RA</span>
                    <span class="account-name">Raka Aditya</span>
                </a>
            </div>
        </header>
        <main class="dashboard-content @yield('content-class')" id="main-content" tabindex="-1">
            @yield('content')
        </main>
        <footer class="dashboard-footer"><p>© {{ now()->year }} SpendWise</p></footer>
    </div>
    @yield('dialogs')
    <p class="toast" role="status" aria-live="polite" data-toast></p>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
