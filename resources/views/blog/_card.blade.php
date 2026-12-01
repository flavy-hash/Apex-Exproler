@php $url = route('blog.show', $post['slug']); @endphp

<article class="ax-stay-card">
    <a href="{{ $url }}" class="ax-stay-media" tabindex="-1" aria-hidden="true">
        @if ($post['image'])
            <img src="{{ \App\Support\Blog::image($post['image']) }}" alt="" loading="lazy" decoding="async">
        @endif
        <span class="ax-stay-location">{{ $post['category_label'] }}</span>
    </a>
    <div class="ax-stay-body">
        <p class="ax-post-meta">
            <time datetime="{{ $post['date']->toDateString() }}">{{ $post['date']->format('j M Y') }}</time>
            &middot; {{ $post['minutes'] }} min read
        </p>
        <h3 class="ax-stay-title"><a href="{{ $url }}">{{ $post['title'] }}</a></h3>
        <p class="ax-stay-text">{{ $post['excerpt'] }}</p>
        <a href="{{ $url }}" class="ax-link-arrow ax-stay-link">Read article <x-icon name="arrow-right" class="size-4" /></a>
    </div>
</article>
