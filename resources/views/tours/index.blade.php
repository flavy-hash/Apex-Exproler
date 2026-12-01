@extends('layouts.app', ['transparentHeader' => true, 'title' => 'Tours & Safaris'])

@section('content')
    @php
        $categoryLabel = $filters['category'] ? $config['categories'][$filters['category']] : null;
        $selects = [
            'style' => ['label' => 'Trip style', 'any' => 'Any style', 'options' => $config['styles']],
            'park' => ['label' => 'Destination', 'any' => 'All destinations', 'options' => $config['parks']],
            'duration' => ['label' => 'Length', 'any' => 'Any length', 'options' => array_map(fn ($d) => $d[0], $config['durations'])],
            'sort' => ['label' => 'Sort by', 'any' => null, 'options' => $sorts],
        ];
    @endphp

    <section class="ax-page-hero">
        <img src="{{ ($filters['category'] ? ($config['heroes'][$filters['category']] ?? null) : null) ?: $config['hero']['image'] }}"
             alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    @if ($categoryLabel)
                        <li><a href="{{ route('tours.index') }}">Tours</a></li>
                        <li aria-current="page">{{ $categoryLabel }}</li>
                    @else
                        <li aria-current="page">Tours</li>
                    @endif
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ $categoryLabel ?? $config['hero']['title'] }}</h1>
            <p class="ax-page-hero-text">{{ $config['hero']['subtitle'] }}</p>
        </div>
    </section>

    <section class="ax-section ax-tours-page" aria-label="All tours">
        <div class="ax-container">
            <form method="GET" action="{{ route('tours.index') }}" class="ax-tour-filters" data-autosubmit role="search">
                <fieldset class="ax-tour-tabs">
                    <legend class="sr-only">Trip type</legend>
                    @foreach (['' => 'All tours'] + $config['categories'] as $key => $label)
                        <label class="ax-tour-tab">
                            <input type="radio" name="category" value="{{ $key }}" @checked(($filters['category'] ?? '') === $key)>
                            <span>{{ $label }} <small>{{ $counts[$key] ?? 0 }}</small></span>
                        </label>
                    @endforeach
                </fieldset>

                <div class="ax-tour-fields">
                    <label class="ax-tour-search">
                        <span class="sr-only">Search tours</span>
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/></svg>
                        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search tours, parks, activities…">
                    </label>

                    @foreach ($selects as $name => $select)
                        <label class="ax-tour-select">
                            <span>{{ $select['label'] }}</span>
                            <select name="{{ $name }}">
                                @if ($select['any'])
                                    <option value="">{{ $select['any'] }}</option>
                                @endif
                                @foreach ($select['options'] as $value => $text)
                                    <option value="{{ $value }}" @selected($filters[$name] === $value)>{{ $text }}</option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach

                    <button type="submit" class="ax-btn-primary ax-tour-apply">Search</button>
                </div>
            </form>

            <div class="ax-tour-results-head">
                <p aria-live="polite">
                    <strong>{{ $tours->count() }}</strong> {{ Str::plural('tour', $tours->count()) }} found
                </p>
                @if ($hasFilters)
                    <a href="{{ route('tours.index') }}" class="ax-link-arrow">Clear all filters</a>
                @endif
            </div>

            @if ($tours->isEmpty())
                <div class="ax-tour-empty">
                    <h2 class="ax-heading">No tours match those filters</h2>
                    <p>Try removing a filter, or tell us what you have in mind. Every trip we run is tailor-made.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('tours.index') }}" class="ax-btn-primary">Show all tours</a>
                        <a href="{{ route('contact').'#request' }}" class="ax-btn-outline">Plan a custom trip</a>
                    </div>
                </div>
            @else
                <ul class="ax-tour-grid">
                    @foreach ($tours as $tour)
                        <li>
                            <article id="{{ $tour['slug'] }}" class="ax-tcard scroll-mt-28">
                                @php $detailUrl = route('tours.show', $tour['slug']); @endphp
                                <a href="{{ $detailUrl }}" class="ax-tcard-media" tabindex="-1" aria-hidden="true">
                                    <img src="{{ $tour['image'] }}" alt="" loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}" decoding="async">
                                    <span class="ax-tcard-days"><x-icon name="calendar" class="size-4" /> {{ $tour['days'] }} {{ Str::plural('day', $tour['days']) }}</span>
                                    <span class="ax-tcard-rating"><x-icon name="star" class="size-4" /> {{ number_format($tour['rating'], 1) }}</span>
                                </a>

                                <div class="ax-tcard-body">
                                    <p class="ax-tcard-location"><x-icon name="pin" class="size-4" /> {{ $tour['location'] }}</p>
                                    <h2 class="ax-tcard-title"><a href="{{ $detailUrl }}">{{ $tour['title'] }}</a></h2>
                                    <p class="ax-tcard-summary">{{ $tour['summary'] }}</p>

                                    <ul class="ax-tcard-highlights">
                                        @foreach ($tour['highlights'] as $highlight)
                                            <li><x-icon name="check" class="size-4" /> {{ $highlight }}</li>
                                        @endforeach
                                    </ul>

                                    @if ($tour['styles'])
                                        <ul class="ax-tcard-tags" aria-label="Trip styles">
                                            @foreach ($tour['styles'] as $style)
                                                <li><a href="{{ route('tours.index', ['style' => $style]) }}">{{ $config['styles'][$style] }}</a></li>
                                            @endforeach
                                        </ul>
                                    @endif

                                    <div class="ax-tcard-foot">
                                        <p class="ax-tcard-price">
                                            <small>From</small>
                                            <strong>${{ number_format($tour['price']) }}</strong>
                                            <small>per person</small>
                                        </p>
                                        <a href="{{ $detailUrl }}" class="ax-btn-accent" aria-label="Read more about {{ $tour['title'] }}">
                                            Read more <x-icon name="arrow-right" class="size-4" />
                                        </a>
                                    </div>
                                    <a href="{{ route('contact', ['tour' => $tour['slug']]).'#request' }}" class="ax-tcard-enquire">or enquire now</a>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="ax-tour-custom">
                <div>
                    <p class="ax-eyebrow">Tailor-made</p>
                    <h2 class="ax-heading">Don't see your perfect trip?</h2>
                    <p class="mt-2 max-w-xl text-slate-600">Mix parks, add a climb or a beach stay, change the pace. We will build an itinerary around you.</p>
                </div>
                <a href="{{ route('contact').'#request' }}" class="ax-btn-primary shrink-0">Plan a custom trip <x-icon name="arrow-right" class="size-4" /></a>
            </div>
        </div>
    </section>
@endsection
