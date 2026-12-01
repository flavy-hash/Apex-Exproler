@extends('layouts.app', ['transparentHeader' => true, 'title' => 'Accommodation'])

@section('content')
    @php
        $locationLabel = $location ? $config['locations'][$location] : null;
        $filterUrl = fn (array $params) => route('accommodations.index', array_filter(array_merge(['location' => $location, 'level' => $level], $params)));
    @endphp

    <section class="ax-page-hero">
        <img src="{{ $config['hero']['image'] }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    @if ($locationLabel)
                        <li><a href="{{ route('accommodations.index') }}">Accommodation</a></li>
                        <li aria-current="page">{{ $locationLabel }}</li>
                    @else
                        <li aria-current="page">Accommodation</li>
                    @endif
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ $locationLabel ? $locationLabel.' stays' : $config['hero']['title'] }}</h1>
            <p class="ax-page-hero-text">{{ $config['hero']['subtitle'] }}</p>
        </div>
    </section>

    <section class="ax-section" aria-labelledby="stays-heading">
        <div class="ax-container">
            <div class="text-center">
                <p class="ax-kicker">{{ $config['intro']['eyebrow'] }}</p>
                <h2 id="stays-heading" class="ax-heading">{{ $config['intro']['title'] }}</h2>
                <span class="ax-divider" aria-hidden="true"></span>
                <p class="ax-stays-intro">{{ $config['intro']['text'] }}</p>
            </div>

            <nav class="ax-stay-filters" aria-label="Filter stays by location">
                <ul>
                    <li>
                        <a href="{{ $filterUrl(['location' => null]) }}" @class(['ax-stay-filter', 'is-active' => ! $location])
                           @if (! $location) aria-current="page" @endif>All stays <small>{{ $total }}</small></a>
                    </li>
                    @foreach ($locationCounts as $key => $count)
                        <li>
                            <a href="{{ $filterUrl(['location' => $key]) }}" @class(['ax-stay-filter', 'is-active' => $location === $key])
                               @if ($location === $key) aria-current="page" @endif>{{ $config['locations'][$key] }} <small>{{ $count }}</small></a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <nav class="ax-stay-levels" aria-label="Filter stays by comfort level">
                <span>Comfort level:</span>
                <a href="{{ $filterUrl(['level' => null]) }}" @class(['is-active' => ! $level])>Any</a>
                @foreach ($config['levels'] as $key => $label)
                    <a href="{{ $filterUrl(['level' => $key]) }}" @class(['is-active' => $level === $key])
                       @if ($level === $key) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>

            @if ($stays->isEmpty())
                <div class="ax-tour-empty">
                    <h2 class="ax-heading">No stays match those filters</h2>
                    <p>Try another location or comfort level, or ask us and we will suggest somewhere suitable.</p>
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <a href="{{ route('accommodations.index') }}" class="ax-btn-primary">Show all stays</a>
                        <a href="{{ route('contact').'#request' }}" class="ax-btn-outline">Ask us</a>
                    </div>
                </div>
            @else
                <ul class="ax-stay-grid">
                    @foreach ($stays as $stay)
                        <li>@include('accommodations._card', ['stay' => $stay])</li>
                    @endforeach
                </ul>
            @endif

            <div class="ax-tour-custom">
                <div>
                    <p class="ax-eyebrow">Not sure where to stay?</p>
                    <h2 class="ax-heading">We match stays to your trip</h2>
                    <p class="mt-2 max-w-xl text-slate-600">Tell us your route, budget and travel style, and we will suggest the lodges and camps that fit best.</p>
                </div>
                <a href="{{ route('contact').'#request' }}" class="ax-btn-primary shrink-0">Get recommendations <x-icon name="arrow-right" class="size-4" /></a>
            </div>
        </div>
    </section>
@endsection
