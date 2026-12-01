@php
    $nav = config('navigation');
    $nav['menus'] = \App\Support\Navigation::menus(); // managed in /admin → Navigation menu
    $isActive = fn (array $menu) => request()->is(...$menu['match']);
@endphp

<header @class(['ax-header fixed inset-x-0 top-0 z-40', 'ax-header-scrolled' => $solidHeader])
        data-site-header @if ($solidHeader) data-solid @endif>
    <div class="ax-container">
        <div class="flex h-20 items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center" aria-label="{{ $nav['brand']['name'] }} home">
                <x-logo />
            </a>

            <nav class="hidden self-stretch lg:flex" aria-label="Primary">
                <ul class="flex items-stretch gap-[clamp(.75rem,1.25vw,1.75rem)]" data-menu-group data-menu-hover>
                    @foreach ($nav['menus'] as $menu)
                        @php $id = 'mega-'.Str::slug($menu['label']); @endphp
                        <li class="flex items-center">
                            <button type="button" data-menu-trigger aria-expanded="false" aria-controls="{{ $id }}"
                                    @class(['ax-nav-link ax-nav-trigger', 'ax-nav-active' => $isActive($menu)])>
                                {{ $menu['label'] }}
                                <x-icon name="caret" class="ax-nav-caret" />
                            </button>

                            @php $preview = $menu['preview']; @endphp
                            {{-- data-default-* restore the menu's own preview each time the panel opens. --}}
                            <div class="ax-mega" id="{{ $id }}" hidden data-mega-panel
                                 data-default-title="{{ $preview['title'] }}" data-default-text="{{ $preview['text'] }}"
                                 data-default-image="{{ $preview['image'] }}" data-default-cta="{{ $preview['cta'] }}"
                                 data-default-url="{{ url($preview['url']) }}">
                                <ul class="ax-mega-links">
                                    @foreach ($menu['links'] as $link)
                                        <li>
                                            <a href="{{ url($link['url']) }}" data-mega-link
                                               data-title="{{ $link['title'] ?? $preview['title'] }}"
                                               data-text="{{ $link['text'] ?? $preview['text'] }}"
                                               data-image="{{ $link['image'] ?? $preview['image'] }}"
                                               data-cta="{{ $link['cta'] ?? $preview['cta'] }}">{{ $link['label'] }}</a>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="ax-mega-preview">
                                    <div class="ax-mega-body" data-mega-body>
                                        <h2 class="ax-mega-title" data-mega-title>{{ $preview['title'] }}</h2>
                                        <p class="ax-mega-text" data-mega-text>{{ $preview['text'] }}</p>
                                        <a class="ax-mega-cta" href="{{ url($preview['url']) }}" data-mega-cta>
                                            <span data-mega-cta-label>{{ $preview['cta'] }}</span>
                                            <x-icon name="arrow-right" />
                                        </a>
                                    </div>
                                    <img class="ax-mega-img" src="{{ $preview['image'] }}" alt=""
                                         loading="lazy" decoding="async" draggable="false" data-mega-img>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="hidden items-center gap-3 lg:flex">
                <x-language-picker />
                <a href="{{ url($nav['cta']['url']) }}" class="ax-btn-accent">{{ $nav['cta']['label'] }}</a>
            </div>

            <button type="button" class="ax-mobile-toggle inline-flex h-11 w-11 items-center justify-center lg:hidden"
                    data-mobile-toggle aria-expanded="false" aria-controls="mobileMenu">
                <span class="sr-only">Open menu</span>
                <x-icon name="menu" class="size-7" />
            </button>
        </div>
    </div>
</header>

<div id="mobileMenu" class="ax-mobile-panel lg:hidden" data-mobile-panel aria-hidden="true">
    <div class="ax-mobile-drawer" role="dialog" aria-modal="true" aria-label="Site menu">
        <div class="ax-mobile-drawer-head">
            <x-logo class="ax-logo-sm" />
            <button type="button" class="ax-mobile-drawer-close" data-mobile-close aria-label="Close menu">
                <x-icon name="close" class="size-5" />
            </button>
        </div>

        <nav class="grid gap-1" aria-label="Mobile" data-menu-group>
            @foreach ($nav['menus'] as $menu)
                @php $id = 'mobile-sub-'.Str::slug($menu['label']); @endphp
                <button type="button" data-menu-trigger aria-expanded="false" aria-controls="{{ $id }}"
                        @class(['ax-mobile-link ax-mobile-trigger', 'ax-nav-active' => $isActive($menu)])>
                    {{ $menu['label'] }}
                    <x-icon name="caret" class="ax-nav-caret" />
                </button>
                <div class="ax-mobile-submenu" id="{{ $id }}" hidden>
                    @foreach ($menu['links'] as $link)
                        <a href="{{ url($link['url']) }}">{{ $link['label'] }}</a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="mt-5 grid gap-2">
            <x-language-picker variant="drawer" />
            <a href="{{ url($nav['cta']['url']) }}" class="ax-btn-accent w-full">{{ $nav['cta']['label'] }}</a>
            @if ($phoneHref)
                <a href="{{ $phoneHref }}" class="ax-btn-outline w-full">
                    <x-icon name="phone" class="size-4" />
                    {{ $nav['contact']['phone'] }}
                </a>
            @endif
        </div>
    </div>
</div>
