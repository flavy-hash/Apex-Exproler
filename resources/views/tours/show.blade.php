@extends('layouts.app', ['transparentHeader' => true, 'title' => $tour['title']])

@section('content')
    @php
        $hero = preg_replace('/([?&])w=\d+/', '$1w=1920', $tour['image']);
        $mainCategory = $tour['categories'][0];
        $bookUrl = route('contact', ['tour' => $tour['slug']]).'#request';
        $whatsapp = config('navigation.contact.whatsapp');
        $waUrl = $whatsapp
            ? 'https://wa.me/'.preg_replace('/\D/', '', $whatsapp).'?text='.rawurlencode("Hi! I'm interested in the {$tour['title']} ({$tour['days']} days).")
            : null;
        $styles = array_map(fn ($s) => $config['styles'][$s], $tour['styles']);
    @endphp

    <section class="ax-page-hero">
        <img src="{{ $hero }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('tours.index') }}">Tours</a></li>
                    <li><a href="{{ route('tours.index', ['category' => $mainCategory]) }}">{{ $config['categories'][$mainCategory] }}</a></li>
                </ol>
            </nav>
            <h1 class="ax-page-hero-title ax-post-title">{{ $tour['title'] }}</h1>
            <ul class="ax-stay-hero-chips">
                <li><x-icon name="calendar" class="size-4" /> {{ $tour['days'] }} {{ Str::plural('day', $tour['days']) }}</li>
                <li><x-icon name="pin" class="size-4" /> {{ $tour['location'] }}</li>
                <li><x-icon name="star" class="size-4" /> {{ number_format($tour['rating'], 1) }}</li>
                <li>From ${{ number_format($tour['price']) }} pp</li>
            </ul>
        </div>
    </section>

    <section class="ax-section">
        <div class="ax-container ax-stay-layout">
            <div class="min-w-0">
                {{-- Overview --}}
                <p class="ax-eyebrow">Package overview</p>
                <h2 class="ax-heading">{{ $tour['summary'] }}</h2>
                <div class="ax-about-text"><p>{{ $overview }}</p></div>

                <h3 class="ax-stay-subheading">Highlights</h3>
                <ul class="ax-stay-amenities">
                    @foreach ($tour['highlights'] as $highlight)
                        <li><x-icon name="check" class="size-5" /> {{ $highlight }}</li>
                    @endforeach
                </ul>

                {{-- Route map --}}
                @if (count($stops))
                    <h3 class="ax-stay-subheading">Route map</h3>
                    <div class="ax-route">
                        <div class="ax-route-map" data-route-map data-stops='@json($stops)' role="img"
                             aria-label="Map of the route: {{ collect($stops)->pluck('name')->implode(', ') }}"></div>
                        <ol class="ax-route-stops" aria-label="Route">
                            @foreach ($stops as $stop)
                                <li>
                                    <span class="ax-route-num" aria-hidden="true">{{ $loop->iteration }}</span>
                                    <span>
                                        <small>{{ $stop['label'] }}</small>
                                        {{ $stop['name'] }}
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                    <p class="ax-route-note">Map positions are approximate.</p>
                @endif

                {{-- Day by day --}}
                @if ($days->isNotEmpty())
                    <div class="ax-itinerary-head">
                        <h3 class="ax-stay-subheading">Day-by-day itinerary</h3>
                        <button type="button" class="ax-link-arrow" data-itinerary-toggle>Expand all</button>
                    </div>
                    <div class="ax-days" data-itinerary>
                        @foreach ($days as $day)
                            <details class="ax-day" @if ($loop->first) open @endif>
                                <summary>
                                    <span class="ax-day-label">{{ $day['day'] }}</span>
                                    <span class="ax-day-title">{{ $day['title'] }}</span>
                                    <x-icon name="caret" class="ax-day-caret" />
                                </summary>
                                <div class="ax-day-body">
                                    @if (! empty($day['image']))
                                        <figure class="ax-day-media">
                                            <img src="{{ $day['image'] }}" alt="{{ $day['place'] }}" loading="lazy" decoding="async">
                                            <figcaption><x-icon name="pin" class="size-4" /> {{ $day['place'] }}</figcaption>
                                        </figure>
                                    @endif
                                    <p>{{ $day['text'] }}</p>
                                    @if ($day['stay_name'] || ! empty($day['meals']))
                                        <dl class="ax-day-facts">
                                            @if ($day['stay_name'])
                                                <div>
                                                    <dt><x-icon name="home" class="size-4" /> Accommodation</dt>
                                                    <dd>
                                                        @if ($day['stay_url'])
                                                            <a href="{{ $day['stay_url'] }}">{{ $day['stay_name'] }} <x-icon name="arrow-right" class="size-3.5" /></a>
                                                        @else
                                                            {{ $day['stay_name'] }}
                                                        @endif
                                                    </dd>
                                                </div>
                                            @endif
                                            @if (! empty($day['meals']))
                                                <div>
                                                    <dt><x-icon name="clock" class="size-4" /> Meals</dt>
                                                    <dd>{{ $day['meals'] }}</dd>
                                                </div>
                                            @endif
                                        </dl>
                                    @endif
                                </div>
                            </details>
                        @endforeach
                    </div>
                @endif

                {{-- Included / excluded --}}
                <div class="ax-incl">
                    <div>
                        <h3 class="ax-stay-subheading">What's included</h3>
                        <ul class="ax-incl-list is-yes">
                            @foreach ($included as $item)
                                <li><x-icon name="check" class="size-5" /> {{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="ax-stay-subheading">Not included</h3>
                        <ul class="ax-incl-list is-no">
                            @foreach ($excluded as $item)
                                <li><x-icon name="close" class="size-5" /> {{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Price / booking --}}
            <aside class="ax-stay-aside" aria-label="Price and booking">
                <div class="ax-price-card">
                    <p class="ax-price-from">From</p>
                    <p class="ax-price-amount">${{ number_format($tour['price']) }}</p>
                    <p class="ax-price-note">per person, private tour, excluding international flights</p>

                    <dl>
                        <div><dt>Duration</dt><dd>{{ $tour['days'] }} {{ Str::plural('day', $tour['days']) }}</dd></div>
                        @if ($start)<div><dt>Starts</dt><dd>{{ $start }}</dd></div>@endif
                        @if ($end)<div><dt>Ends</dt><dd>{{ $end }}</dd></div>@endif
                        @if ($styles)<div><dt>Style</dt><dd>{{ implode(', ', $styles) }}</dd></div>@endif
                        <div><dt>Group</dt><dd>Private, any size</dd></div>
                    </dl>

                    <a href="{{ $bookUrl }}" class="ax-btn-accent w-full">Book this tour <x-icon name="arrow-right" class="size-4" /></a>
                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="ax-btn-ghost mt-2 w-full"><x-icon name="whatsapp" class="size-4" /> Ask on WhatsApp</a>
                    @endif
                    <p class="ax-price-small">No payment needed now. Every tour can be adjusted to your dates and budget.</p>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="ax-section ax-bg-cream" aria-labelledby="related-tours">
            <div class="ax-container">
                <div class="ax-reviews-head">
                    <div>
                        <p class="ax-kicker">You may also like</p>
                        <h2 id="related-tours" class="ax-heading">Similar tours</h2>
                    </div>
                    <a href="{{ route('tours.index') }}" class="ax-reviews-all">All tours <span aria-hidden="true">&rarr;</span></a>
                </div>
                <ul class="ax-stay-tours">
                    @foreach ($related as $other)
                        <li>
                            <a href="{{ route('tours.show', $other['slug']) }}" class="ax-stay-tour">
                                <img src="{{ $other['image'] }}" alt="" loading="lazy" decoding="async">
                                <span>
                                    <strong>{{ $other['title'] }}</strong>
                                    <small>{{ $other['days'] }} {{ Str::plural('day', $other['days']) }} &middot; from ${{ number_format($other['price']) }}</small>
                                </span>
                                <x-icon name="arrow-right" class="size-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
