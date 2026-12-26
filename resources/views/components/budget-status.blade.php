@props(['used', 'limit', 'bar' => false, 'fixed' => false])

{{-- Batas warna diatur di BudgetSummary::status(). --}}
@php
    [$level, $label, $percent] = App\Services\BudgetSummary::status($used, $limit, $fixed);
    $percentText = $used > 0 && $percent < 1 ? 'kurang dari 1' : floor($percent);
@endphp

@if ($bar)
    <progress class="level-{{ $level }}" value="{{ min($used, $limit) }}" max="{{ $limit }}" aria-label="Budget terpakai">{{ floor($percent) }}%</progress>
@endif
<p class="status level-{{ $level }}">{{ $label }}, terpakai {{ $percentText }}%</p>
