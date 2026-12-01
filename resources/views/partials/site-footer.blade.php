@php $nav = config('navigation'); @endphp

<footer class="ax-footer" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Site footer</h2>
    <div class="ax-container">
        <div class="ax-footer-grid">
            <div class="ax-footer-brand">
                <a href="{{ url('/') }}" class="inline-flex" aria-label="{{ $nav['brand']['name'] }} home">
                    <x-logo class="ax-logo-lg" />
                </a>
                <p class="ax-footer-about">{{ $nav['brand']['tagline'] }}</p>

                @if (array_filter($nav['social']))
                    <ul class="ax-footer-social" aria-label="Follow {{ $nav['brand']['name'] }}">
                        @foreach (array_filter($nav['social']) as $network => $href)
                            <li>
                                <a href="{{ $href }}" target="_blank" rel="noopener me"
                                   aria-label="{{ ucfirst($network) }}" title="{{ ucfirst($network) }}">
                                    <x-icon :name="$network" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @foreach ($nav['footer'] as $heading => $links)
                <nav aria-label="{{ $heading }}">
                    <h3 class="ax-footer-heading">{{ $heading }}</h3>
                    <ul class="ax-footer-links">
                        @foreach ($links as $link)
                            <li><a href="{{ url($link['url']) }}">{{ $link['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach

            <div>
                <h3 class="ax-footer-heading">Get in Touch</h3>
                <ul class="ax-footer-contact">
                    @if ($nav['contact']['whatsapp'])
                        <li>
                            <x-icon name="chat" />
                            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener">WhatsApp us</a>
                        </li>
                    @endif
                    @if ($phoneHref)
                        <li>
                            <x-icon name="phone" />
                            <a href="{{ $phoneHref }}">{{ $nav['contact']['phone'] }}</a>
                        </li>
                    @endif
                    @if ($nav['contact']['email'])
                        <li>
                            <x-icon name="mail" />
                            <a href="mailto:{{ $nav['contact']['email'] }}">{{ $nav['contact']['email'] }}</a>
                        </li>
                    @endif
                    <li>
                        <x-icon name="arrow-right" />
                        <a href="{{ url($nav['cta']['url']) }}">Send us a trip request</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="ax-footer-trust">
            <div class="ax-footer-trust-row">
                <h3 class="ax-footer-heading">Proudly associated with</h3>
                <ul class="ax-footer-partners">
                    @foreach ($nav['partners'] as $partner)
                        @php $src = asset('image/'.rawurlencode($partner['image'])); @endphp
                        <li>
                            @if ($partner['url'])
                                <a href="{{ $partner['url'] }}" target="_blank" rel="noopener" title="{{ $partner['name'] }}">
                                    <img src="{{ $src }}" alt="{{ $partner['name'] }}" loading="lazy" decoding="async">
                                </a>
                            @else
                                <img src="{{ $src }}" alt="{{ $partner['name'] }}" title="{{ $partner['name'] }}" loading="lazy" decoding="async">
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="ax-footer-trust-row">
                <h3 class="ax-footer-heading">We accept</h3>
                <img src="{{ asset('image/'.rawurlencode($nav['payments']['image'])) }}" alt="{{ $nav['payments']['alt'] }}"
                     loading="lazy" decoding="async" class="ax-footer-payments">
            </div>
        </div>

        <div class="ax-footer-bottom">
            <p>&copy; {{ now()->year }} <span class="notranslate" translate="no">{{ $nav['brand']['name'] }}</span>. All rights reserved.</p>
            <ul>
                @foreach ($nav['legal'] as $link)
                    <li><a href="{{ url($link['url']) }}">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</footer>
