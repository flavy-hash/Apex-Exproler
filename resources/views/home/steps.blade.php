{{-- Numbered steps; the active one (on scroll, hover or click) swaps the round image. --}}
<section class="ax-section" aria-labelledby="steps-heading" data-steps>
    <div class="ax-container ax-steps-grid">
        <div>
            <p class="ax-eyebrow" data-reveal>{{ $section['eyebrow'] }}</p>
            <h2 id="steps-heading" class="ax-heading" data-reveal>{{ $section['title'] }}</h2>

            <ol class="ax-steps">
                @foreach ($section['items'] as $step)
                    <li>
                        <button type="button" @class(['ax-step', 'is-active' => $loop->first]) data-step="{{ $loop->index }}"
                                aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                            <span class="ax-step-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>
                                <span class="ax-step-title">{{ $step['title'] }}</span>
                                <span class="ax-step-text">{{ $step['text'] }}</span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="ax-steps-visual" aria-hidden="true">
            @foreach ($section['items'] as $step)
                <img src="{{ $step['image'] }}" alt="" loading="lazy" decoding="async"
                     @class(['is-active' => $loop->first]) data-step-image="{{ $loop->index }}">
            @endforeach
            <span class="ax-steps-counter" data-step-counter>01</span>
        </div>
    </div>
</section>
