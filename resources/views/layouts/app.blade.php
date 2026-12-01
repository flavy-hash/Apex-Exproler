@php
    $contact = config('navigation.contact');

    // Pages with a full-bleed hero start with a transparent header; everything else gets the solid bar.
    $solidHeader = ! ($transparentHeader ?? false);

    $phoneHref = $contact['phone'] ? 'tel:'.preg_replace('/[^\d+]/', '', $contact['phone']) : null;
    $whatsappUrl = $contact['whatsapp']
        ? 'https://wa.me/'.preg_replace('/\D/', '', $contact['whatsapp']).'?text='.rawurlencode($contact['whatsapp_message'])
        : url('/contact-us#request');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">

        <title>{{ isset($title) ? $title.' | ' : '' }}{{ config('navigation.brand.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Afacad+Flux:wght@100..1000&family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,400&family=Kaushan+Script&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-ax-beige font-sans text-ax-ink antialiased">
        @include('partials.site-header')

        <main @class(['pt-20' => $solidHeader])>
            @yield('content')
        </main>

        @include('partials.site-footer')
        @include('partials.bottom-nav')

        {{-- Google Translate: the widget stays hidden; the language pickers drive it (resources/js/translate.js). --}}
        <div id="google_translate_element" class="notranslate" hidden></div>
        <script>
            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: @js(array_key_first(config('navigation.languages'))),
                    includedLanguages: @js(implode(',', array_slice(array_keys(config('navigation.languages')), 1))),
                    autoDisplay: false,
                }, 'google_translate_element');
            }
        </script>
        <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async></script>
    </body>
</html>
