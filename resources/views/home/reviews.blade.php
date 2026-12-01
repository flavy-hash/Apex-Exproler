@php
    [$before, $highlight, $after] = $section['title'];
    $platforms = [
        'tripadvisor' => ['label' => 'Read our reviews on Tripadvisor', 'url' => $section['platforms']['tripadvisor']],
        'google' => ['label' => 'Read our reviews on Google', 'url' => $section['platforms']['google']],
    ];
@endphp

<section id="reviews" class="ax-section ax-reviews scroll-mt-20" aria-labelledby="reviews-heading">
    <div class="ax-container">
        <div class="ax-reviews-head" data-reveal>
            <div>
                <p class="ax-kicker">{{ $section['eyebrow'] }}</p>
                <h2 id="reviews-heading" class="ax-reviews-title">
                    {{ $before }} <em>{{ $highlight }}</em> {{ $after }}
                </h2>
            </div>
            <a href="{{ url($section['all_url']) }}" class="ax-reviews-all"
               @if (str_starts_with($section['all_url'], 'http')) target="_blank" rel="noopener" @endif>
                Read all reviews <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <ul class="ax-reviews-grid">
            @foreach (\App\Models\Review::featuredCards(3) as $review)
                @php
                    $initials = collect(explode(' ', $review['name']))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('');
                    $textId = 'review-text-'.$loop->index;
                @endphp
                <li class="ax-review" data-reveal>
                    <div class="ax-review-photos">
                        @foreach ($review['photos'] as $photo)
                            <img src="{{ $photo }}" alt="" loading="lazy" decoding="async">
                        @endforeach
                    </div>

                    <div class="ax-review-by">
                        <span class="ax-review-avatar" aria-hidden="true">{{ mb_strtoupper($initials) }}</span>
                        <div>
                            <div class="ax-review-stars" aria-label="Rated {{ $review['rating'] }} out of 5">
                                @foreach (range(1, 5) as $i)
                                    <x-icon name="star" @class(['size-4', 'opacity-25' => $i > $review['rating']]) />
                                @endforeach
                            </div>
                            <p class="ax-review-meta">
                                <strong>{{ $review['name'] }}</strong> / {{ $review['from'] }} &middot; {{ $review['date'] }}
                            </p>
                        </div>
                    </div>

                    <h3 class="ax-review-title">{{ $review['title'] }}</h3>
                    <p class="ax-review-text" id="{{ $textId }}">{{ $review['text'] }}</p>

                    <div class="ax-review-foot">
                        <button type="button" class="ax-review-toggle" data-review-toggle
                                aria-expanded="false" aria-controls="{{ $textId }}">Read Review</button>
                        <span class="ax-review-trip">{{ $review['trip'] }}</span>
                    </div>
                </li>
            @endforeach
        </ul>

        <ul class="ax-review-platforms" data-reveal>
            @foreach ($platforms as $key => $platform)
                <li>
                    @if ($platform['url'])
                        <a href="{{ $platform['url'] }}" target="_blank" rel="noopener" class="ax-review-platform">
                    @else
                        <span class="ax-review-platform">
                    @endif

                    @if ($key === 'tripadvisor')
                        <span class="ax-platform-logo ax-platform-tripadvisor" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.006 4.295c-2.67 0-5.338.784-7.645 2.353H0l1.963 2.135a5.997 5.997 0 0 0 4.04 10.43 5.976 5.976 0 0 0 4.075-1.6L12 19.705l1.922-2.09a5.972 5.972 0 0 0 4.072 1.598 6 6 0 0 0 6-5.998 5.982 5.982 0 0 0-1.957-4.432L24 6.648h-4.35a13.573 13.573 0 0 0-7.644-2.353zM12 6.255c1.531 0 3.063.303 4.504.903C13.943 8.138 12 10.43 12 13.1c0-2.671-1.942-4.962-4.504-5.942A11.72 11.72 0 0 1 12 6.256zM6.002 9.157a4.059 4.059 0 1 1 0 8.118 4.059 4.059 0 0 1 0-8.118zm11.992.002a4.057 4.057 0 1 1 .003 8.115 4.057 4.057 0 0 1-.003-8.115zm-11.992 1.93a2.128 2.128 0 0 0 0 4.256 2.128 2.128 0 0 0 0-4.256zm11.992 0a2.128 2.128 0 0 0 0 4.256 2.128 2.128 0 0 0 0-4.256z"/></svg>
                            <span>Tripadvisor</span>
                        </span>
                    @else
                        <span class="ax-platform-logo ax-platform-google" aria-hidden="true">
                            <svg viewBox="0 0 48 48">
                                <path fill="#FBBC05" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                <path fill="#EA4335" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4 16.318 4 9.656 8.337 6.306 14.691z"/>
                                <path fill="#34A853" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                                <path fill="#4285F4" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                            </svg>
                            <span><b style="color:#4285F4">G</b><b style="color:#EA4335">o</b><b style="color:#FBBC05">o</b><b style="color:#4285F4">g</b><b style="color:#34A853">l</b><b style="color:#EA4335">e</b> Reviews</span>
                        </span>
                    @endif

                    <span class="ax-platform-label">{{ $platform['label'] }}</span>

                    @if ($platform['url'])
                        </a>
                    @else
                        </span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</section>
