@php
    // [nama route, ikon, teks]
    $menu = $user->isAdmin()
        ? [
            ['admin.dashboard', 'overview', 'Ringkasan'],
            ['admin.users', 'user', 'User'],
            ['admin.categories.index', 'tag', 'Kategori'],
            ['admin.analytics', 'chart', 'Statistik'],
        ]
        : [
            ['dashboard', 'overview', 'Ringkasan'],
            ['transactions.index', 'transactions', 'Transaksi'],
            ['budgets.index', 'wallet', 'Budget'],
            ['categories.index', 'tag', 'Kategori'],
            ['analytics', 'chart', 'Analisis'],
            ['spending-control', 'report', 'Cek belanja'],
            ['profile.edit', 'user', 'Profil'],
        ];
@endphp

<aside class="sidebar" id="sidebar" aria-label="Menu SpendWise" data-sidebar>
    <header class="sidebar-header">
        <a class="brand" href="{{ route($user->homeRoute()) }}"><span class="brand-mark"><x-icon name="brand" /></span>SpendWise</a>
        <button class="icon-button menu-close" type="button" aria-label="Tutup menu" data-sidebar-close><x-icon name="close" /></button>
    </header>
    <nav class="main-nav" aria-label="Navigasi utama">
        <ul>
            @foreach ($menu as [$route, $icon, $label])
                <li><a href="{{ route($route) }}" @if (request()->routeIs(str_replace('.index', '.*', $route))) aria-current="page" @endif><x-icon :name="$icon" /> {{ $label }}</a></li>
            @endforeach
        </ul>
    </nav>
    <form class="sidebar-footer" action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"><x-icon name="logout" /> Keluar</button>
    </form>
</aside>
