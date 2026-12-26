@props(['used', 'limit', 'bar' => false])

{{-- Batas warna mengikuti requirement: 50, 60, 80, dan 100 persen. --}}
@php
    $percent = $limit > 0 ? $used / $limit * 100 : 0;
    [$level, $label] = match (true) {
        $percent > 100 => ['over', 'Terlampaui'],
        $percent >= 80 => ['almost', 'Hampir habis'],
        $percent >= 60 => ['careful', 'Hati-hati'],
        $percent >= 50 => ['watch', 'Mulai waspada'],
        default => ['safe', 'Aman'],
    };
@endphp

@if ($bar)
    <progress class="level-{{ $level }}" value="{{ min($used, $limit) }}" max="{{ $limit }}" aria-label="Budget terpakai">{{ floor($percent) }}%</progress>
@endif
<p class="status level-{{ $level }}">{{ $label }}, terpakai {{ floor($percent) }}%</p>
