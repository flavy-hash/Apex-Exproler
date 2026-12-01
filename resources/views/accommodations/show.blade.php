@extends('layouts.app', ['transparentHeader' => true, 'title' => $stay['name']])

@section('content')
    @php
        $src = fn (string $path, int $w = 0) => str_starts_with($path, 'http')
            ? ($w ? preg_replace('/([?&])w=\d+/', '$1w='.$w, $path) : $path)
            : asset(ltrim($path, '/'));
        $locationLabel = $config['locations'][$stay['location']];
        $levelLabel = $config['levels'][$stay['level']];
        $photos = array_merge([$stay['image']], $stay['gallery'] ?? []);
        $requestUrl = route('contact', ['stay' => $stay['slug']]).'#request';
    @endphp

    <section class="ax-page-hero ax-stay-hero">
        <img src="{{ $src($stay['image'], 1920) }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('accommodations.index') }}">Accommodation</a></li>
                    <li><a href="{{ route('accommodations.index', ['location' => $stay['location']]) }}">{{ $locationLabel }}</a></li>
                    <li aria-current="page">{{ $stay['name'] }}</li>
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ $stay['name'] }}</h1>
            <ul class="ax-stay-hero-chips">
                <li><x-icon name="pin" class="size-4" /> {{ $locationLabel }}</li>
                <li>{{ $stay['type'] }}</li>
                <li>{{ $levelLabel }}</li>
            </ul>
        </div>
    </section>

    <section class="ax-section" aria-labelledby="stay-about">
        <div class="ax-container ax-stay-layout">
            <div>
                <p class="ax-eyebrow">About this stay</p>
                <h2 id="stay-about" class="ax-heading">{{ $stay['summary'] }}</h2>
                <div class="ax-about-text">
                    @foreach ($stay['description'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                @if (! empty($stay['amenities']))
                    <h3 class="ax-stay-subheading">What you'll find</h3>
                    <ul class="ax-stay-amenities">
                        @foreach ($stay['amenities'] as $amenity)
                            <li><x-icon name="check" class="size-5" /> {{ $amenity }}</li>
                        @endforeach
                    </ul>
                @endif

                <h3 class="ax-stay-subheading">Photos</h3>
                <ul class="ax-stay-gallery">
                    @foreach ($photos as $photo)
                        <li>
                            <a href="{{ $src($photo, 1600) }}" target="_blank" rel="noopener">
                                <img src="{{ $src($photo, 900) }}" alt="{{ $stay['name'] }}, photo {{ $loop->iteration }}" loading="lazy" decoding="async">
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <aside class="ax-stay-aside" aria-label="Stay details">
                <div class="ax-stay-facts">
                    <dl>
                        <div><dt>Location</dt><dd>{{ $locationLabel }}</dd></div>
                        <div><dt>Type</dt><dd>{{ $stay['type'] }}</dd></div>
                        <div><dt>Comfort level</dt><dd>{{ $levelLabel }}</dd></div>
                        @if (! empty($stay['best_for']))
                            <div><dt>Best for</dt><dd>{{ $stay['best_for'] }}</dd></div>
                        @endif
                    </dl>
                    <a href="{{ $requestUrl }}" class="ax-btn-accent w-full">Request this stay <x-icon name="arrow-right" class="size-4" /></a>
                    <p class="ax-stay-facts-note">We add this stay to your itinerary and confirm availability for your dates.</p>
                </div>
            </aside>
        </div>
    </section>

    @if ($tours->isNotEmpty())
        <section class="ax-section ax-bg-cream" aria-labelledby="stay-tours">
            <div class="ax-container">
                <p class="ax-eyebrow">Combine it with</p>
                <h2 id="stay-tours" class="ax-heading">Tours that pass nearby</h2>
                <ul class="ax-stay-tours">
                    @foreach ($tours as $tour)
                        <li>
                            <a href="{{ route('tours.show', $tour['slug']) }}" class="ax-stay-tour">
                                <img src="{{ $tour['image'] }}" alt="" loading="lazy" decoding="async">
                                <span>
                                    <strong>{{ $tour['title'] }}</strong>
                                    <small>{{ $tour['days'] }} {{ Str::plural('day', $tour['days']) }} &middot; from ${{ number_format($tour['price']) }}</small>
                                </span>
                                <x-icon name="arrow-right" class="size-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <section class="ax-section" aria-labelledby="stay-related">
        <div class="ax-container">
            <div class="ax-reviews-head">
                <div>
                    <p class="ax-kicker">More places to stay</p>
                    <h2 id="stay-related" class="ax-heading">You might also like</h2>
                </div>
                <a href="{{ route('accommodations.index') }}" class="ax-reviews-all">All stays <span aria-hidden="true">&rarr;</span></a>
            </div>
            <ul class="ax-stay-grid">
                @foreach ($related as $other)
                    <li>@include('accommodations._card', ['stay' => $other])</li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
