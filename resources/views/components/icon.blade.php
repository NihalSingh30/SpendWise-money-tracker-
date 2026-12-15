@props(['name'])

<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('brand')
            <path d="m3.5 14 5-5 3.5 3.5 7-7m-5 0h5v5M4 19h16"/>
            @break
        @case('overview')
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.4"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.4"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.4"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.4"/>
            @break
        @case('transactions')
            <path d="M4 7h15m-4-4 4 4-4 4m5 6H5m4-4-4 4 4 4"/>
            @break
        @case('wallet')
            <path d="M20 8V6a2 2 0 0 0-2-2H6a3 3 0 1 0 0 6h14a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H6a3 3 0 0 1-3-3V7m18 6h-4a2 2 0 0 0 0 4h4"/>
            @break
        @case('chart')
            <path d="M4 4v15a1 1 0 0 0 1 1h15M9 15l4-5 3 3 4-6"/>
            @break
        @case('report')
            <path d="M7 3h7l4 4v12a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm7 0v5h4M9 12h5m-5 4h5"/>
            @break
        @case('user')
            <circle cx="12" cy="8" r="3.5"/><path d="M4.5 20v-1a5 5 0 0 1 5-5h5a5 5 0 0 1 5 5v1"/>
            @break
        @case('logout')
            <path d="M11 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5m3-4 4-4-4-4m4 4H8"/>
            @break
        @case('calendar')
            <rect x="3.5" y="5.5" width="17" height="15" rx="2"/><path d="M8 3v5m8-5v5M4 11h16"/>
            @break
        @case('moon')
            <path d="M20.5 15.2A8.8 8.8 0 0 1 8.8 3.5 8.8 8.8 0 1 0 20.5 15.2Z"/>
            @break
        @case('sun')
            <circle cx="12" cy="12" r="4"/><path d="M12 2.5v2m0 15v2m9.5-9.5h-2m-15 0h-2m16.2-6.7-1.4 1.4M6.7 17.3l-1.4 1.4m13.4 0-1.4-1.4M6.7 6.7 5.3 5.3"/>
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14"/>
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16"/>
            @break
        @case('close')
            <path d="m6 6 12 12M6 18 18 6"/>
            @break
        @case('income')
            <path d="m6 6 12 12M18 9v9H9"/>
            @break
        @case('expense')
            <path d="M6 18 18 6M9 6h9v9"/>
            @break
        @case('arrow')
            <path d="M4 12h15m-6-6 6 6-6 6"/>
            @break
        @case('search')
            <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 4.5 4.5"/>
            @break
        @case('food')
            <path d="M5 3v6a3 3 0 0 0 6 0V3M8 3v18m10-18c-2 2-3 5-3 8h4m0-8v18"/>
            @break
        @case('transport')
            <rect x="5" y="4" width="14" height="14" rx="3"/><path d="M5 11h14M8 18l-1 3m9-3 1 3M8.5 14.5h.01m7 0h.01"/>
            @break
        @case('education')
            <path d="m3 9 9-5 9 5-9 5-9-5Zm4 2v5c3 2.5 7 2.5 10 0v-5m4-2v6"/>
            @break
        @case('info')
            <circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/>
            @break
    @endswitch
</svg>
