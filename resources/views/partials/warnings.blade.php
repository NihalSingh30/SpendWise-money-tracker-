@if ($warnings = $summary->warnings())
    <section class="card">
        <header class="card-title"><x-icon-tile name="alert" /><h2>Perlu diperhatikan</h2></header>
        <ul class="warning-list">
            @foreach ($warnings as [$level, $text])
                <li class="status level-{{ $level }}">{{ $text }}</li>
            @endforeach
        </ul>
    </section>
@endif
