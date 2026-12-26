@if ($warnings = $summary->warnings())
    <section class="card">
        <h2>Perlu diperhatikan</h2>
        <ul class="warning-list">
            @foreach ($warnings as [$level, $text])
                <li class="status level-{{ $level }}">{{ $text }}</li>
            @endforeach
        </ul>
    </section>
@endif
