<section class="ax-stats" aria-labelledby="stats-heading">
    <img src="{{ $section['image'] }}" alt="" loading="lazy" decoding="async" class="ax-stats-bg">
    <div class="ax-container relative">
        <h2 id="stats-heading" class="ax-heading text-white" data-reveal>{{ $section['title'] }}</h2>
        <dl class="ax-stats-grid">
            @foreach ($section['items'] as $stat)
                <div data-reveal>
                    <dt>{{ $stat['label'] }}</dt>
                    <dd>{{ $stat['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
