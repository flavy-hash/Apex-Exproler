@extends('layouts.app', ['transparentHeader' => true, 'title' => 'Blog'])

@section('content')
    @php $categoryLabel = $category ? $config['categories'][$category] : null; @endphp

    <section class="ax-page-hero">
        <img src="{{ $config['hero']['image'] }}" alt="" class="ax-page-hero-bg" fetchpriority="high">
        <div class="ax-container ax-page-hero-body">
            <nav aria-label="Breadcrumb">
                <ol class="ax-breadcrumb">
                    <li><a href="{{ url('/') }}">Home</a></li>
                    @if ($categoryLabel)
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li aria-current="page">{{ $categoryLabel }}</li>
                    @else
                        <li aria-current="page">Blog</li>
                    @endif
                </ol>
            </nav>
            <h1 class="ax-page-hero-title">{{ $categoryLabel ? $categoryLabel.' articles' : $config['hero']['title'] }}</h1>
            <p class="ax-page-hero-text">{{ $config['hero']['subtitle'] }}</p>
        </div>
    </section>

    <section class="ax-section" aria-labelledby="blog-heading">
        <div class="ax-container">
            <div class="text-center">
                <p class="ax-kicker">{{ $config['intro']['eyebrow'] }}</p>
                <h2 id="blog-heading" class="ax-heading">{{ $config['intro']['title'] }}</h2>
                <span class="ax-divider" aria-hidden="true"></span>
            </div>

            <nav class="ax-stay-filters" aria-label="Filter articles by category">
                <ul>
                    <li>
                        <a href="{{ route('blog.index') }}" @class(['ax-stay-filter', 'is-active' => ! $category])
                           @if (! $category) aria-current="page" @endif>All articles <small>{{ $total }}</small></a>
                    </li>
                    @foreach ($config['categories'] as $key => $label)
                        <li>
                            <a href="{{ route('blog.category', $key) }}" @class(['ax-stay-filter', 'is-active' => $category === $key])
                               @if ($category === $key) aria-current="page" @endif>{{ $label }} <small>{{ $counts[$key] }}</small></a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            @if ($posts->isEmpty())
                <div class="ax-tour-empty">
                    <h2 class="ax-heading">No articles here yet</h2>
                    <p>We are working on new guides. In the meantime, browse all our articles.</p>
                    <div class="mt-6 flex justify-center">
                        <a href="{{ route('blog.index') }}" class="ax-btn-primary">All articles</a>
                    </div>
                </div>
            @else
                <ul class="ax-stay-grid">
                    @foreach ($posts as $post)
                        <li>@include('blog._card', ['post' => $post])</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
@endsection
