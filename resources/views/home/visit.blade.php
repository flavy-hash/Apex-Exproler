@php
    $contact = config('navigation.contact');
    $d = 0.02;
    $bbox = implode(',', [$section['lng'] - $d, $section['lat'] - $d, $section['lng'] + $d, $section['lat'] + $d]);
    $mapSrc = "https://www.openstreetmap.org/export/embed.html?bbox={$bbox}&layer=mapnik&marker={$section['lat']},{$section['lng']}";
    $mapLink = "https://www.openstreetmap.org/?mlat={$section['lat']}&mlon={$section['lng']}#map=14/{$section['lat']}/{$section['lng']}";
@endphp

<section id="visit" class="ax-section scroll-mt-20" aria-labelledby="visit-heading">
    <div class="ax-container ax-visit-grid">
        <div class="ax-visit-map" data-reveal>
            <iframe src="{{ $mapSrc }}" title="Map of our office in {{ $section['address'] }}" loading="lazy"
                    referrerpolicy="no-referrer"></iframe>
            <a href="{{ $mapLink }}" target="_blank" rel="noopener" class="ax-visit-map-link">
                <x-icon name="pin" class="size-4" /> Open larger map
            </a>
        </div>

        <div class="ax-visit-card" data-reveal>
            <p class="ax-eyebrow">{{ $section['eyebrow'] }}</p>
            <h2 id="visit-heading" class="ax-heading">{{ $section['title'] }}</h2>
            <p class="mt-3 flex items-center gap-2 text-slate-600"><x-icon name="pin" class="size-5 text-ax-ochre" /> {{ $section['address'] }}</p>

            <h3 class="mt-8 flex items-center gap-2 text-sm font-bold uppercase tracking-[.16em] text-ax-green">
                <x-icon name="clock" class="size-5" /> Opening hours
            </h3>
            <dl class="ax-hours">
                @foreach ($section['hours'] as $row)
                    <div>
                        <dt>{{ $row['day'] }}</dt>
                        <dd>{{ $row['time'] }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('contact') }}#request" class="ax-btn-primary">Send a request</a>
                @if ($contact['email'])
                    <a href="mailto:{{ $contact['email'] }}" class="ax-btn-outline"><x-icon name="mail" class="size-4" /> Email us</a>
                @endif
            </div>
        </div>
    </div>
</section>
