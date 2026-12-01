@php
    $src = fn (string $path) => str_starts_with($path, 'http') ? $path : asset(ltrim($path, '/'));
    $url = route('accommodations.show', $stay['slug']);
@endphp

<article class="ax-stay-card">
    <a href="{{ $url }}" class="ax-stay-media" tabindex="-1" aria-hidden="true">
        <img src="{{ $src($stay['image']) }}" alt="" loading="lazy" decoding="async">
        <span class="ax-stay-location"><x-icon name="pin" class="size-4" /> {{ $config['locations'][$stay['location']] }}</span>
    </a>
    <div class="ax-stay-body">
        <h3 class="ax-stay-title"><a href="{{ $url }}">{{ $stay['name'] }}</a></h3>
        <ul class="ax-stay-chips">
            <li>{{ $stay['type'] }}</li>
            <li class="is-level">{{ $config['levels'][$stay['level']] }}</li>
        </ul>
        <p class="ax-stay-text">{{ $stay['summary'] }}</p>
        <a href="{{ $url }}" class="ax-link-arrow ax-stay-link">View stay & photos <x-icon name="arrow-right" class="size-4" /></a>
    </div>
</article>
