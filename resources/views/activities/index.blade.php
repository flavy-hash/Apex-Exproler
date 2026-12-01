@extends('layouts.app', ['transparentHeader' => true, 'title' => 'Activities'])

@section('content')
    @php
        $locationLabel = $location ? $config['locations'][$location] : null;
        $src = fn (string $path) => str_starts_with($path, 'http') ? $path : asset(ltrim($path, '/'));
    @endphp

    <section class="ax-page-hero">
        <img src="{{ $config['hero']['image'] }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    @if ($locationLabel)
                        <li><a href="{{ route('activities.index') }}">Activities</a></li>
                        <li aria-current="page">{{ $locationLabel }}</li>
                    @else
                        <li aria-current="page">Activities</li>
                    @endif
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ $locationLabel ? $locationLabel.' experiences' : $config['hero']['title'] }}</h1>
            <p class="ax-page-hero-text">{{ $config['hero']['subtitle'] }}</p>
        </div>
    </section>

    <section class="ax-section" aria-labelledby="activities-heading">
        <div class="ax-container">
            <div class="text-center">
                <p class="ax-kicker">{{ $config['intro']['eyebrow'] }}</p>
                <h2 id="activities-heading" class="ax-heading">{{ $config['intro']['title'] }}</h2>
                <span class="ax-divider" aria-hidden="true"></span>
                <p class="ax-stays-intro">{{ $config['intro']['text'] }}</p>
            </div>

            <nav class="ax-stay-filters" aria-label="Filter activities by location">
                <ul>
                    <li>
                        <a href="{{ route('activities.index') }}" @class(['ax-stay-filter', 'is-active' => ! $location])
                           @if (! $location) aria-current="page" @endif>All activities <small>{{ $total }}</small></a>
                    </li>
                    @foreach ($locationCounts as $key => $count)
                        <li>
                            <a href="{{ route('activities.index', ['location' => $key]) }}" @class(['ax-stay-filter', 'is-active' => $location === $key])
                               @if ($location === $key) aria-current="page" @endif>{{ $config['locations'][$key] }} <small>{{ $count }}</small></a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <ul class="ax-stay-grid">
                @foreach ($activities as $activity)
                    @php $enquire = route('contact', ['activity' => $activity['slug']]).'#request'; @endphp
                    <li>
                        <article class="ax-stay-card">
                            <a href="{{ $enquire }}" class="ax-stay-media" tabindex="-1" aria-hidden="true">
                                <img src="{{ $src($activity['image']) }}" alt="" loading="lazy" decoding="async">
                                <span class="ax-stay-location"><x-icon name="pin" class="size-4" /> {{ $config['locations'][$activity['location']] }}</span>
                            </a>
                            <div class="ax-stay-body">
                                <h3 class="ax-stay-title"><a href="{{ $enquire }}">{{ $activity['title'] }}</a></h3>
                                <ul class="ax-stay-chips">
                                    <li class="is-level"><x-icon name="clock" class="mr-1 inline size-3.5 align-[-2px]" />{{ $activity['duration'] }}</li>
                                    <li>{{ $activity['type'] }}</li>
                                </ul>
                                <p class="ax-stay-text">{{ $activity['summary'] }}</p>
                                <a href="{{ $enquire }}" class="ax-link-arrow ax-stay-link">Enquire <x-icon name="arrow-right" class="size-4" /></a>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>

            <div class="ax-tour-custom">
                <div>
                    <p class="ax-eyebrow">Build your own day</p>
                    <h2 class="ax-heading">Add experiences to any trip</h2>
                    <p class="mt-2 max-w-xl text-slate-600">Tell us where you will be and how much time you have, and we will suggest activities that fit around your safari, climb or beach stay.</p>
                </div>
                <a href="{{ route('contact').'#request' }}" class="ax-btn-primary shrink-0">Ask about activities <x-icon name="arrow-right" class="size-4" /></a>
            </div>
        </div>
    </section>
@endsection
