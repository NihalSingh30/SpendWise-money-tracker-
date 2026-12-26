@php
    // Judul kelompok => [nama route, ikon, teks]
    $menu = $user->isAdmin()
        ? [
            '' => [['admin.dashboard', 'overview', 'Dashboard']],
            'Kelola' => [['admin.users', 'user', 'User'], ['admin.categories.index', 'tag', 'Kategori']],
            'Pantau' => [['admin.analytics', 'chart', 'Statistik']],
        ]
        : [
            '' => [['dashboard', 'overview', 'Dashboard']],
            'Keuangan' => [['transactions.index', 'transactions', 'Transaksi'], ['budgets.index', 'wallet', 'Budget'], ['categories.index', 'tag', 'Kategori']],
            'Pantau' => [['analytics', 'chart', 'Analisis'], ['spending-control', 'cart', 'Cek belanja']],
            'Akun' => [['profile.edit', 'user', 'Profil']],
        ];
@endphp

<aside class="sidebar" id="sidebar" aria-label="Menu SpendWise" data-sidebar>
    <header class="sidebar-header">
        <a class="brand" href="{{ route($user->homeRoute()) }}"><img class="brand-mark" src="{{ asset('images/logo.png') }}" alt="" width="40" height="40">SpendWise</a>
        <button class="icon-button menu-close" type="button" aria-label="Tutup menu" data-sidebar-close><x-icon name="close" /></button>
    </header>
    <nav class="main-nav" aria-label="Navigasi utama">
        @foreach ($menu as $group => $links)
            @if ($group)
                <h2>{{ $group }}</h2>
            @endif
            <ul>
                @foreach ($links as [$route, $icon, $label])
                    <li><a href="{{ route($route) }}" @if (request()->routeIs(str_replace('.index', '.*', $route))) aria-current="page" @endif><span class="menu-icon"><x-icon :name="$icon" /></span> {{ $label }}</a></li>
                @endforeach
            </ul>
        @endforeach
    </nav>
    <form class="sidebar-footer" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"><span class="menu-icon"><x-icon name="logout" /></span> Keluar</button>
    </form>
</aside>
