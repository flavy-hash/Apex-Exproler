@extends('layouts.app', ['transparentHeader' => true, 'title' => 'About Us'])

@section('content')
    @php
        $about = \App\Models\SitePage::content('about');
        $home = \App\Models\SitePage::content('home');
        $brand = config('navigation.brand.name');
        // Escape the text, then swap ":brand" for the (untranslated) site name.
        $withBrand = fn (string $text) => str_replace(':brand', '<strong class="notranslate" translate="no">'.e($brand).'</strong>', e($text));
    @endphp

    {{-- Page hero --}}
    <section class="ax-page-hero">
        <img src="{{ $about['hero']['image'] }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li aria-current="page">{{ $about['hero']['title'] }}</li>
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ $about['hero']['title'] }}</h1>
            <p class="ax-page-hero-text">{{ $about['hero']['subtitle'] }}</p>
        </div>
    </section>

    {{-- Our story --}}
    <section id="story" class="ax-section scroll-mt-20" aria-labelledby="story-heading">
        <div class="ax-container ax-story-grid">
            <div data-reveal>
                <p class="ax-eyebrow">{{ $about['story']['eyebrow'] }}</p>
                <h2 id="story-heading" class="ax-heading">{{ $about['story']['title'] }}</h2>
                <div class="ax-about-text">
                    @foreach ($about['story']['paragraphs'] as $paragraph)
                        <p>{!! $withBrand($paragraph) !!}</p>
                    @endforeach
                </div>
                <ul class="ax-story-facts">
                    @foreach ($about['story']['facts'] as $fact)
                        <li><x-icon :name="$fact['icon']" class="size-5" /> {{ $fact['label'] }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="ax-story-collage" data-reveal>
                @foreach ($about['story']['images'] as $image)
                    <img src="{{ $image['src'] }}" alt="{{ $image['alt'] }}" loading="lazy" decoding="async">
                @endforeach
                <span class="ax-about-stamp" aria-hidden="true">Karibu<br>Tanzania</span>
            </div>
        </div>
    </section>

    {{-- Mission --}}
    <section class="ax-mission" aria-label="{{ $about['mission']['eyebrow'] }}">
        <div class="ax-container" data-reveal>
            <p class="ax-eyebrow">{{ $about['mission']['eyebrow'] }}</p>
            <blockquote class="ax-mission-quote">&ldquo;{{ $about['mission']['quote'] }}&rdquo;</blockquote>
        </div>
    </section>

    {{-- Values --}}
    <section class="ax-section" aria-labelledby="values-heading">
        <div class="ax-container">
            <div class="text-center" data-reveal>
                <p class="ax-eyebrow">{{ $about['values']['eyebrow'] }}</p>
                <h2 id="values-heading" class="ax-heading">{{ $about['values']['title'] }}</h2>
            </div>
            <ul class="ax-values-grid">
                @foreach ($about['values']['items'] as $value)
                    <li class="ax-value" data-reveal>
                        <span class="ax-value-icon"><x-icon :name="$value['icon']" class="size-7" /></span>
                        <span class="ax-value-num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="ax-value-title">{{ $value['title'] }}</h3>
                        <p class="ax-value-text">{{ $value['text'] }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Team --}}
    <section id="team" class="ax-section ax-team scroll-mt-20" aria-labelledby="team-heading">
        <div class="ax-container">
            <div class="ax-section-head" data-reveal>
                <div>
                    <p class="ax-eyebrow">{{ $about['team']['eyebrow'] }}</p>
                    <h2 id="team-heading" class="ax-heading">{{ $about['team']['title'] }}</h2>
                </div>
                <div class="ax-section-aside"><p>{{ $about['team']['text'] }}</p></div>
            </div>

            @if ($about['team']['members'])
                <ul class="ax-members-grid">
                    @foreach ($about['team']['members'] as $member)
                        <li class="ax-member" data-reveal>
                            @if (! empty($member['photo']))
                                <img src="{{ $member['photo'] }}" alt="{{ $member['name'] }}" loading="lazy" decoding="async">
                            @else
                                <span class="ax-member-initials" aria-hidden="true">
                                    {{ collect(explode(' ', $member['name']))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
                                </span>
                            @endif
                            <h3 class="ax-member-name">{{ $member['name'] }}</h3>
                            <p class="ax-member-role">{{ $member['role'] }}</p>
                            @if (! empty($member['bio']))
                                <p class="ax-member-bio">{{ $member['bio'] }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            <ul class="ax-roles-grid">
                @foreach ($about['team']['roles'] as $role)
                    <li class="ax-role" data-reveal>
                        <img src="{{ $role['image'] }}" alt="" loading="lazy" decoding="async">
                        <div class="ax-role-body">
                            <h3>{{ $role['title'] }}</h3>
                            <p>{{ $role['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Shared home page sections --}}
    @include('home.reviews', ['section' => $home['reviews']])
    <div class="ax-bg-cream">
        @include('home.steps', ['section' => $home['steps']])
    </div>

    {{-- Call to action --}}
    <section class="ax-cta" aria-labelledby="cta-heading">
        <div class="ax-container">
            <div class="ax-cta-inner" data-reveal>
                <div>
                    <h2 id="cta-heading" class="ax-heading text-white">{{ $about['cta']['title'] }}</h2>
                    <p class="mt-3 max-w-xl text-white/80">{{ $about['cta']['text'] }}</p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <a href="{{ url($about['cta']['primary']['url']) }}" class="ax-btn-accent">
                        {{ $about['cta']['primary']['label'] }} <x-icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ url($about['cta']['secondary']['url']) }}" class="ax-btn-ghost">{{ $about['cta']['secondary']['label'] }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
