@extends('layouts.app', ['transparentHeader' => true, 'title' => $post['title']])

@section('content')
    <section class="ax-page-hero ax-post-hero">
        @if ($post['image'])
            <img src="{{ \App\Support\Blog::image($post['image']) }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        @endif
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ route('blog.index') }}">Blog</a></li>
                    <li><a href="{{ route('blog.category', $post['category']) }}">{{ $post['category_label'] }}</a></li>
                </ol>
            </nav>
            <h1 class="ax-page-hero-title ax-post-title">{{ $post['title'] }}</h1>
            <p class="ax-post-hero-meta">
                <time datetime="{{ $post['date']->toDateString() }}">{{ $post['date']->format('j F Y') }}</time>
                <span aria-hidden="true">&middot;</span> {{ $post['minutes'] }} min read
                <span aria-hidden="true">&middot;</span> By <span class="notranslate" translate="no">{{ $post['author'] }}</span>
            </p>
        </div>
    </section>

    <article class="ax-section">
        <div class="ax-container">
            <div class="ax-post-layout">
                <p class="ax-post-lead">{{ $post['excerpt'] }}</p>
                <div class="ax-prose">
                    {!! $post['html'] !!}
                </div>

                <div class="ax-post-foot">
                    <a href="{{ route('blog.category', $post['category']) }}" class="ax-link-arrow">
                        More {{ $post['category_label'] }} articles <x-icon name="arrow-right" class="size-4" />
                    </a>
                    <a href="{{ route('blog.index') }}" class="ax-link-arrow">All articles <x-icon name="arrow-right" class="size-4" /></a>
                </div>

                <div class="ax-post-cta">
                    <div>
                        <h2>Planning a trip to Tanzania?</h2>
                        <p>Tell us your dates and wishlist and a local planner will send you a tailored itinerary.</p>
                    </div>
                    <a href="{{ route('contact').'#request' }}" class="ax-btn-accent shrink-0">Plan my trip <x-icon name="arrow-right" class="size-4" /></a>
                </div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="ax-section ax-bg-cream" aria-labelledby="related-heading">
            <div class="ax-container">
                <div class="ax-reviews-head">
                    <div>
                        <p class="ax-kicker">Keep reading</p>
                        <h2 id="related-heading" class="ax-heading">More planning guides</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="ax-reviews-all">All articles <span aria-hidden="true">&rarr;</span></a>
                </div>
                <ul class="ax-stay-grid">
                    @foreach ($related as $other)
                        <li>@include('blog._card', ['post' => $other])</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif
@endsection
