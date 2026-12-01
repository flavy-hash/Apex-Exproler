{{-- Big list of destinations; hovering or focusing a row shows its photo beside the list. --}}
<section class="ax-section ax-destinations" aria-labelledby="destinations-heading" data-destinations>
    <div class="ax-container ax-destinations-grid">
        <div>
            <p class="ax-eyebrow" data-reveal>{{ $section['eyebrow'] }}</p>
            <h2 id="destinations-heading" class="ax-heading" data-reveal>{{ $section['title'] }}</h2>

            <ol class="ax-dest-list">
                @foreach ($section['items'] as $place)
                    <li>
                        <a href="{{ url($place['url']) }}" @class(['ax-dest', 'is-active' => $loop->first]) data-dest="{{ $loop->index }}">
                            <span class="ax-dest-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="ax-dest-name">{{ $place['name'] }}</span>
                            <span class="ax-dest-note">{{ $place['note'] }}</span>
                            <x-icon name="arrow-right" class="ax-dest-arrow" />
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="ax-dest-visual" aria-hidden="true">
            @foreach ($section['items'] as $place)
                <figure @class(['is-active' => $loop->first]) data-dest-image="{{ $loop->index }}">
                    <img src="{{ $place['image'] }}" alt="" loading="lazy" decoding="async">
                    <figcaption>{{ $place['name'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
