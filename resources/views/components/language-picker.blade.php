@props(['variant' => 'header'])

@php
    $languages = config('navigation.languages');
    $default = array_key_first($languages);
    $panelId = 'lang-panel-'.$variant;
    $labelKey = $variant === 'header' ? 'short' : 'name';
@endphp

{{-- notranslate keeps Google from translating the language names themselves. --}}
<div {{ $attributes->merge(['class' => "ax-lang ax-lang-{$variant} notranslate"]) }} translate="no" data-lang-picker>
    <button type="button" class="ax-lang-toggle" aria-expanded="false" aria-controls="{{ $panelId }}"
            aria-label="Choose language" data-lang-toggle>
        <span class="ax-lang-current">
            <span data-lang-current-flag><x-flag :country="$languages[$default]['flag']" /></span>
            <span data-lang-current-label="{{ $labelKey }}">{{ $languages[$default][$labelKey] }}</span>
        </span>
        <x-icon name="caret" class="ax-nav-caret" />
    </button>

    <div class="ax-lang-panel" id="{{ $panelId }}" hidden data-lang-panel>
        @foreach ($languages as $code => $language)
            <button type="button" class="ax-lang-option" data-lang="{{ $code }}"
                    data-lang-short="{{ $language['short'] }}" data-lang-name="{{ $language['name'] }}"
                    aria-pressed="{{ $code === $default ? 'true' : 'false' }}">
                <x-flag :country="$language['flag']" />
                <span class="flex-1">{{ $language['name'] }}</span>
                <span class="ax-lang-code">{{ $language['short'] }}</span>
            </button>
        @endforeach
    </div>
</div>
