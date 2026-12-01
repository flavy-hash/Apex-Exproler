<section class="ax-featured" aria-labelledby="featured-heading">
    <div class="ax-container ax-featured-grid">
        <div class="ax-featured-media" data-reveal>
            <img src="{{ $section['image'] }}" alt="Safari vehicle at sunset" loading="lazy" decoding="async">
            <span class="ax-featured-badge">
                <small>from</small>
                ${{ number_format($section['price']) }}
                <small>{{ $section['days'] }} days</small>
            </span>
        </div>

        <div data-reveal>
            <p class="ax-eyebrow">{{ $section['eyebrow'] }}</p>
            <h2 id="featured-heading" class="ax-heading text-white">
                {{ $section['title'] }}
                <span class="ax-script-inline">{{ $section['subtitle'] }}</span>
            </h2>
            <p class="mt-4 max-w-xl text-white/80">{{ $section['text'] }}</p>

            <ol class="ax-itinerary">
                @foreach ($section['itinerary'] as $stop)
                    <li>
                        <span class="ax-itinerary-day">{{ $stop['day'] }}</span>
                        <span class="ax-itinerary-place">{{ $stop['place'] }}</span>
                        <span class="ax-itinerary-note">{{ $stop['note'] }}</span>
                    </li>
                @endforeach
            </ol>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact', ['tour' => $section['slug'] ?? null]).'#request' }}" class="ax-btn-accent">Book this trip</a>
                <a href="{{ url($section['url']) }}" class="ax-btn-ghost">See full itinerary</a>
            </div>
        </div>
    </div>
</section>
