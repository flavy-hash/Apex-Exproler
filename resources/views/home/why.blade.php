{{-- "Sticker" cards scattered around a round photo. --}}
<section class="ax-section ax-why" aria-labelledby="why-heading">
    <div class="ax-container text-center">
        <p class="ax-eyebrow" data-reveal>{{ $section['eyebrow'] }}</p>
        <h2 id="why-heading" class="ax-heading ax-heading-xl" data-reveal>{{ $section['title'] }}</h2>

        <div class="ax-why-stage">
            <img src="{{ $section['image'] }}" alt="Giraffe among acacia trees" loading="lazy" decoding="async" class="ax-why-photo" data-reveal>
            <ul class="ax-why-list">
                @foreach ($section['items'] as $item)
                    <li class="ax-why-sticker" style="--i: {{ $loop->index }}" data-reveal>
                        <x-icon name="check" class="size-5" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
