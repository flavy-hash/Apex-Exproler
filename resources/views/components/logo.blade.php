{{--
    Brand logo from public/image/apex-logo.png (a trimmed copy of ApexProwler-logo-04-1.png).
    The PNG is used as a CSS mask so the logo takes on currentColor and works on light and dark backgrounds.
--}}
<span {{ $attributes->merge(['class' => 'ax-logo notranslate']) }} translate="no">
    <span class="ax-logo-img" role="img" aria-label="{{ config('navigation.brand.name') }}"
          style="--ax-logo-src: url('{{ asset('image/apex-logo.png') }}')"></span>
</span>
