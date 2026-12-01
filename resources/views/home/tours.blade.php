@php $count = count($section['items']); @endphp

<section id="tours" class="ax-section scroll-mt-20" aria-labelledby="tours-heading" data-slider>
    <div class="ax-container">
        <div class="ax-section-head" data-reveal>
            <div>
                <p class="ax-eyebrow">{{ $section['eyebrow'] }}</p>
                <h2 id="tours-heading" class="ax-heading">{{ $section['title'] }}</h2>
            </div>
            <div class="ax-section-aside">
                <p>{{ $section['text'] }}</p>
                <div class="ax-slider-controls">
                    <p class="ax-slider-count" aria-live="polite">
                        <span data-slider-current>01</span><span class="opacity-40">/{{ str_pad($count, 2, '0', STR_PAD_LEFT) }}</span>
                    </p>
                    <button type="button" class="ax-round-btn" data-slider-prev aria-label="Previous tours">
                        <x-icon name="arrow-left" class="size-5" />
                    </button>
                    <button type="button" class="ax-round-btn" data-slider-next aria-label="Next tours">
                        <x-icon name="arrow-right" class="size-5" />
                    </button>
                </div>
            </div>
        </div>
    </div>

    <ul class="ax-slider-track" data-slider-track>
        @foreach ($section['items'] as $tour)
            <li class="ax-tour-card" data-slider-item>
                <div class="ax-tour-media">
                    <img src="{{ $tour['image'] }}" alt="{{ $tour['title'] }}" loading="lazy" decoding="async">
                    <span class="ax-tour-price"><small>from</small>${{ number_format($tour['price']) }}</span>
                    <span class="ax-tour-days">{{ $tour['days'] }} days</span>
                </div>
                <div class="ax-tour-rating" aria-label="Rated {{ $tour['rating'] }} out of 5">
                    @foreach (range(1, 5) as $i)
                        <x-icon name="star" @class(['size-4', 'opacity-25' => $i > round($tour['rating'])]) />
                    @endforeach
                    <span>{{ number_format($tour['rating'], 1) }}</span>
                </div>
                <h3 class="ax-tour-title">{{ $tour['title'] }}</h3>
                <p class="ax-tour-location"><x-icon name="pin" class="size-4" /> {{ $tour['location'] }}</p>
                <p class="ax-tour-summary">{{ $tour['summary'] }}</p>
                <div class="ax-tour-actions">
                    <a href="{{ route('contact', ['tour' => $tour['slug']]).'#request' }}" class="ax-btn-accent">Book</a>
                    <a href="{{ route('tours.show', $tour['slug']) }}" class="ax-link-arrow">Read more <x-icon name="arrow-right" class="size-4" /></a>
                </div>
            </li>
        @endforeach

        <li class="ax-tour-all">
            <a href="{{ url($section['all_url']) }}">
                <span class="ax-tour-all-title">All<br>tours</span>
                <span class="ax-tour-all-btn"><x-icon name="arrow-right" class="size-6" /></span>
                <span class="text-sm opacity-70">Safaris · climbs · beaches</span>
            </a>
        </li>
    </ul>

    <div class="ax-container">
        <div class="ax-slider-progress" aria-hidden="true"><span data-slider-bar></span></div>
    </div>
</section>
