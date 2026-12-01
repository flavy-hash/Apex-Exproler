@props(['name'])

@php
    $stroke = 'fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"';
@endphp

@switch($name)
    @case('caret')
        <svg {{ $attributes }} viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" clip-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z"/></svg>
        @break
    @case('arrow-right')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M4 12h12M12 6l6 6-6 6"/></svg>
        @break
    @case('arrow-left')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M20 12H8M12 6l-6 6 6 6"/></svg>
        @break
    @case('star')
        <svg {{ $attributes }} viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.8l2.47 5.2 5.7.68-4.2 3.92 1.1 5.63L10 14.43l-5.07 2.8 1.1-5.63L1.83 7.68l5.7-.68L10 1.8Z"/></svg>
        @break
    @case('clock')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><circle cx="12" cy="12" r="8.25"/><path d="M12 7.5V12l3 2"/></svg>
        @break
    @case('pin')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z"/><circle cx="12" cy="10" r="2.25"/></svg>
        @break
    @case('check')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
        @break
    @case('calendar')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><rect x="3.75" y="5" width="16.5" height="15" rx="2.5"/><path d="M3.75 10h16.5M8 3v4M16 3v4"/></svg>
        @break
    @case('shield')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M12 3.5 5 6v5.5c0 4.3 2.9 7.9 7 9 4.1-1.1 7-4.7 7-9V6l-7-2.5Z"/><path d="m9 12 2.2 2.2L15.5 10"/></svg>
        @break
    @case('leaf')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M5 19c0-8 5-13 14-14 0 9-5 14-13 14H5Z"/><path d="M5 19c3-4 6-7 10-9"/></svg>
        @break
    @case('users')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><circle cx="9" cy="8.5" r="3.25"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><path d="M15.5 5.5a3.25 3.25 0 0 1 0 6.25M17 13.6a5.5 5.5 0 0 1 3.5 5.4"/></svg>
        @break
    @case('route')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><circle cx="6" cy="18" r="2.25"/><circle cx="18" cy="6" r="2.25"/><path d="M8.25 18H15a3 3 0 0 0 0-6H9a3 3 0 0 1 0-6h6.75"/></svg>
        @break
    @case('menu')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        @break
    @case('close')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        @break
    @case('home')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M4 10.5 12 4l8 6.5"/><path d="M6 9v9.5a1 1 0 0 0 1 1h3v-5h4v5h3a1 1 0 0 0 1-1V9"/></svg>
        @break
    @case('compass')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><circle cx="12" cy="12" r="8.25"/><path d="m14.5 9.5-1.5 5-5 1.5 1.5-5 5-1.5Z"/></svg>
        @break
    @case('phone')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h1.38a1.5 1.5 0 0 1 1.41 1l.81 2.86a1.5 1.5 0 0 1-.46 1.75l-.9.72a11 11 0 0 0 5.23 5.23l.72-.9a1.5 1.5 0 0 1 1.75-.46l2.86.81a1.5 1.5 0 0 1 1 1.41v1.48a1.5 1.5 0 0 1-1.5 1.5h-.38A13.42 13.42 0 0 1 4 5.98v-.48Z"/></svg>
        @break
    @case('mail')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7 8 6 8-6"/></svg>
        @break
    @case('chat')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M20 11.5a8.5 8.5 0 0 1-12.5 7.5L3 20l1.1-4.3A8.5 8.5 0 1 1 20 11.5Z"/></svg>
        @break
    @case('whatsapp')
        <svg {{ $attributes }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.6.13-.14.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.91-2.2-.24-.58-.49-.5-.67-.51l-.57-.01c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.88 1.21 3.07.15.2 2.1 3.2 5.08 4.49.71.3 1.26.49 1.7.63.71.22 1.36.19 1.87.12.57-.09 1.76-.72 2-1.41.25-.7.25-1.29.18-1.41-.08-.13-.27-.2-.57-.35Z"/><path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.49 2 2.01 6.49 2.01 12c0 1.76.46 3.42 1.27 4.85L2 22l5.29-1.25A9.96 9.96 0 0 0 12 21.94c5.51 0 10-4.48 10-9.99a9.93 9.93 0 0 0-2.93-7.07A9.93 9.93 0 0 0 12 2Zm5.89 15.88A8.28 8.28 0 0 1 12 20.32a8.29 8.29 0 0 1-4.23-1.16l-.3-.18-3.14.74.75-3.06-.2-.31A8.3 8.3 0 0 1 3.6 12c0-4.59 3.74-8.32 8.33-8.32a8.27 8.27 0 0 1 5.88 2.44 8.26 8.26 0 0 1 2.44 5.88 8.29 8.29 0 0 1-2.36 5.98Z"/></svg>
        @break
    @case('instagram')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
        @break
    @case('facebook')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8Z"/></svg>
        @break
    @case('linkedin')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10.5V16M8 7.75v.01M11.5 16v-5.5M11.5 13a2.5 2.5 0 0 1 5 0v3"/></svg>
        @break
    @case('tiktok')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.4 2.6 2.3 4.5 5 4.8"/></svg>
        @break
    @case('youtube')
        <svg {{ $attributes }} viewBox="0 0 24 24" {!! $stroke !!} aria-hidden="true"><rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3V9Z" fill="currentColor"/></svg>
        @break
@endswitch
