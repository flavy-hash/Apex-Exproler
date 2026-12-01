@php $brand = config('navigation.brand.name'); @endphp

<section class="ax-section ax-about" aria-labelledby="about-heading">
    <div class="ax-container ax-about-grid">
        <div class="ax-about-media" data-reveal>
            <img src="{{ $section['image'] }}" alt="{{ $section['image_alt'] }}" loading="lazy" decoding="async">
            <span class="ax-about-stamp" aria-hidden="true">Karibu<br>Tanzania</span>
        </div>

        <div data-reveal>
            <p class="ax-eyebrow">{{ $section['eyebrow'] }}</p>
            <h2 id="about-heading" class="ax-heading">{{ $section['title'] }}</h2>

            <div class="ax-about-text">
                @foreach ($section['paragraphs'] as $paragraph)
                    <p>{!! str_replace(':brand', '<strong class="notranslate" translate="no">'.e($brand).'</strong>', e($paragraph)) !!}</p>
                @endforeach
            </div>

            <ul class="ax-about-highlights">
                @foreach ($section['highlights'] as $item)
                    <li><x-icon name="check" class="size-5" /> {{ $item }}</li>
                @endforeach
            </ul>

            <a href="{{ url($section['url']) }}" class="ax-btn-primary mt-8">
                {{ $section['cta'] }} <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </div>
</section>
