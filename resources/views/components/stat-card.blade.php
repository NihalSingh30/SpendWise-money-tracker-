@props(['label', 'icon', 'tone' => 'blue'])

<section {{ $attributes->class('card stat-card') }}>
    <header><x-icon-tile :name="$icon" :tone="$tone" /><h2 class="figure-label">{{ $label }}</h2></header>
    {{ $slot }}
</section>
