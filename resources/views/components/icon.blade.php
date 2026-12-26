@props(['name'])

<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('moon')
            <path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.500 8.500 0 1 0 10.500 10.500Z"/>
            @break
        @case('sun')
            <circle cx="12" cy="12" r="4"/><path d="M12 2.500v2m0 15v2M2.500 12h2m15 0h2M5.300 5.300l1.400 1.400m10.600 10.600 1.400 1.400m0-13.400-1.400 1.400M6.700 17.300l-1.400 1.400"/>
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
        @case('previous')
            <path d="m14.5 6-6 6 6 6"/>
            @break
        @case('next')
            <path d="m9.5 6 6 6-6 6"/>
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
        @case('tag')
            <path d="M4 5v6.6a2 2 0 0 0 .6 1.4l7 7a2 2 0 0 0 2.8 0l5.6-5.6a2 2 0 0 0 0-2.8l-7-7A2 2 0 0 0 11.6 4H5a1 1 0 0 0-1 1Z"/><circle cx="8.5" cy="8.5" r="1"/>
            @break
        @case('edit')
            <path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4M13.5 6.5l4 4"/>
            @break
        @case('trash')
            <path d="M4 7h16M10 11v6m4-6v6M5.5 7l1 12a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/>
            @break
        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>
            @break
        @case('eye-off')
            <path d="M9.9 5.8A9 9 0 0 1 12 5.5c6 0 9.5 6.5 9.5 6.5a17 17 0 0 1-2.7 3.4M6.3 7.3A16.6 16.6 0 0 0 2.5 12S6 18.5 12 18.5a9.3 9.3 0 0 0 4.7-1.3M9.9 9.9a3 3 0 0 0 4.2 4.2M3.5 3.5l17 17"/>
            @break
        @case('calendar')
            <rect x="4" y="5.5" width="16" height="15" rx="2"/><path d="M4 10h16M8.5 3v4m7-4v4"/>
            @break
        @case('cart')
            <path d="M3 4h2.2l2.3 11h10.2L20 7.5H6"/><circle cx="9" cy="19" r="1.4"/><circle cx="16.5" cy="19" r="1.4"/>
            @break
        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7.5"/>
            @break
        @case('income')
            <path d="M12 4v11m-4.5-4.5L12 15l4.5-4.5M5 20h14"/>
            @break
        @case('expense')
            <path d="M12 15V4M7.5 8.5 12 4l4.5 4.5M5 20h14"/>
            @break
        @case('balance')
            <rect x="3" y="6" width="18" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M6.5 12h.01M17.5 12h.01"/>
            @break
        @case('food')
            <path d="M7 3v7m-2.5-7v4.5a2.5 2.5 0 0 0 5 0V3M7 10v11M17 21v-7m0 0V3c-2.2.8-3.5 3.300-3.500 6.500 0 2.500 1 4.500 3.500 4.500Z"/>
            @break
        @case('transport')
            <path d="M5 16V7a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3v9a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1Zm0-5h14M8 17v2.500m8-2.500v2.500M8.500 14h.01M15.500 14h.01"/>
            @break
        @case('book')
            <path d="M12 6.500C10.500 5 8 4.500 4 4.500V18c4 0 6.500.5 8 2 1.500-1.500 4-2 8-2V4.500c-4 0-6.500.5-8 2ZM12 6.500V20"/>
            @break
        @case('play')
            <rect x="3.500" y="5" width="17" height="14" rx="2"/><path d="m10.500 9.500 4 2.500-4 2.500Z"/>
            @break
        @case('heart')
            <path d="M12 20S4 15 4 9.300A4.300 4.300 0 0 1 12 7a4.300 4.300 0 0 1 8 2.300C20 15 12 20 12 20Z"/>
            @break
        @case('gift')
            <path d="M4 9h16v4H4zM5.500 13v7h13v-7M12 9v11M12 9S10.500 4 8.200 4A2.200 2.200 0 0 0 8.200 9H12Zm0 0s1.500-5 3.800-5a2.200 2.200 0 0 1 0 5H12Z"/>
            @break
        @case('lock')
            <rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5M12 14.5v2"/>
            @break
        @case('alert')
            <path d="M12 4 2.800 19.500h18.400L12 4Zm0 6v4.500m0 2.500h.01"/>
            @break
    @endswitch
</svg>
