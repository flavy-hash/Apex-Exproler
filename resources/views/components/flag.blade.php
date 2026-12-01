@props(['country'])

{{-- Simplified national flags, drawn inline so they render the same on every OS (emoji flags do not on Windows). --}}
@switch($country)
    @case('gb')
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 60 30" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="60" height="30" fill="#012169"/>
            <path d="M0 0l60 30M60 0L0 30" stroke="#fff" stroke-width="6"/>
            <path d="M0 0l60 30M60 0L0 30" stroke="#C8102E" stroke-width="2"/>
            <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
            <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
        </svg>
        @break
    @case('de')
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 5 3" preserveAspectRatio="none" aria-hidden="true">
            <rect width="5" height="1" fill="#000"/>
            <rect y="1" width="5" height="1" fill="#DD0000"/>
            <rect y="2" width="5" height="1" fill="#FFCE00"/>
        </svg>
        @break
    @case('fr')
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 3 2" preserveAspectRatio="none" aria-hidden="true">
            <rect width="1" height="2" fill="#002654"/>
            <rect x="1" width="1" height="2" fill="#fff"/>
            <rect x="2" width="1" height="2" fill="#CE1126"/>
        </svg>
        @break
    @case('tz')
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 72 48" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 48V0h72z" fill="#1EB53A"/>
            <path d="M0 48h72V0z" fill="#00A3DD"/>
            <path d="M0 48L72 0" stroke="#FCD116" stroke-width="19"/>
            <path d="M0 48L72 0" stroke="#000" stroke-width="13"/>
        </svg>
        @break
    @case('cn')
        @php $star = '0,-1 .2245,-.309 .9511,-.309 .3633,.118 .5878,.809 0,.382 -.5878,.809 -.3633,.118 -.9511,-.309 -.2245,-.309'; @endphp
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 30 20" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <rect width="30" height="20" fill="#EE1C25"/>
            <g fill="#FFFF00">
                <polygon points="{{ $star }}" transform="translate(5 5) scale(3)"/>
                <polygon points="{{ $star }}" transform="translate(10 2) rotate(239)"/>
                <polygon points="{{ $star }}" transform="translate(12 4) rotate(262)"/>
                <polygon points="{{ $star }}" transform="translate(12 7) rotate(286)"/>
                <polygon points="{{ $star }}" transform="translate(10 9) rotate(309)"/>
            </g>
        </svg>
        @break
    @case('nl')
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 9 6" preserveAspectRatio="none" aria-hidden="true">
            <rect width="9" height="2" fill="#AE1C28"/>
            <rect y="2" width="9" height="2" fill="#fff"/>
            <rect y="4" width="9" height="2" fill="#21468B"/>
        </svg>
        @break
    @case('es')
        <svg {{ $attributes->merge(['class' => 'ax-flag']) }} viewBox="0 0 750 500" preserveAspectRatio="none" aria-hidden="true">
            <rect width="750" height="500" fill="#AA151B"/>
            <rect y="125" width="750" height="250" fill="#F1BF00"/>
        </svg>
        @break
@endswitch
