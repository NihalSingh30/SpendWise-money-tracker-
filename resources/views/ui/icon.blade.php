@php
$paths = [
'brand'=>'<path d="M4 15V8l5-3 6 4 5-4v11l-5 3-6-4-5 3"/>',
'grid'=>'<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
'arrows'=>'<path d="M4 8h15m-4-4 4 4-4 4M20 16H5m4-4-4 4 4 4"/>',
'wallet'=>'<rect x="3" y="5" width="18" height="15" rx="3"/><path d="M3 9h18m-6 5h3"/>',
'chart'=>'<path d="M4 20h16M7 16v-5m5 5V5m5 11V8"/>',
'check'=>'<rect x="5" y="4" width="14" height="17" rx="2"/><path d="m8 12 3 3 5-6"/>',
'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
'tag'=>'<path d="M3 4h9l9 9-8 8-10-10z"/><circle cx="8" cy="8" r="1"/>',
'plus'=>'<path d="M12 5v14M5 12h14"/>',
'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
'arrow'=>'<path d="M5 12h14m-6-6 6 6-6 6"/>',
];
@endphp
<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$icon] ?? '' !!}</svg>
