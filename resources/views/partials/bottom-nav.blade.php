{{-- Mobile-only quick links bar, fixed to the bottom of the viewport. --}}
<nav class="ax-bottom-nav lg:hidden" aria-label="Quick links">
    <div class="ax-bottom-nav-inner">
        <a href="{{ url('/') }}" @class(['ax-bottom-nav-item', 'is-active' => request()->is('/')])
           @if (request()->is('/')) aria-current="page" @endif>
            <x-icon name="home" />
            Home
        </a>

        <a href="{{ url('/safaris') }}" @class(['ax-bottom-nav-item', 'is-active' => request()->is('safaris*', 'tours*')])
           @if (request()->is('safaris*', 'tours*')) aria-current="page" @endif>
            <x-icon name="compass" />
            Safaris
        </a>

        <div class="ax-bottom-nav-feature">
            <a href="{{ $whatsappUrl }}" class="ax-bottom-nav-fab" aria-label="Chat with us on WhatsApp"
               @if (config('navigation.contact.whatsapp')) target="_blank" rel="noopener" @endif>
                <x-icon name="whatsapp" />
            </a>
            <span class="ax-bottom-nav-feature-label" aria-hidden="true">WhatsApp</span>
        </div>

        <a href="{{ $phoneHref ?? url('/contact-us') }}" @class(['ax-bottom-nav-item', 'is-active' => request()->is('contact-us*')])>
            <x-icon name="phone" />
            Call
        </a>

        <button type="button" class="ax-bottom-nav-item" data-mobile-toggle aria-controls="mobileMenu" aria-expanded="false">
            <x-icon name="menu" />
            Menu
        </button>
    </div>
</nav>
