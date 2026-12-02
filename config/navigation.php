<?php

/*
|--------------------------------------------------------------------------
| Site Navigation
|--------------------------------------------------------------------------
|
| Brand, contact details, the header button, footer links, partner logos
| and social links. The header dropdown menus (Safari, Activities, ...)
| are managed in the admin panel: /admin → Navigation menu.
|
*/

return [

    'brand' => [
        'name' => env('SITE_NAME', 'Apex Explorer'),
        'tagline' => 'Locally guided Tanzanian safaris, Kilimanjaro climbs and Zanzibar escapes, planned around you.',
    ],

    'contact' => [
        'phone' => env('SITE_PHONE'),
        'whatsapp' => env('SITE_WHATSAPP'),
        'whatsapp_message' => 'Hi Apex Explorer! I am interested in booking a safari.',
        'email' => env('SITE_EMAIL'),
    ],

    'cta' => ['label' => 'Send a Request', 'url' => '/contact-us#request'],

    /*
    | Languages offered through Google Translate. Keys are Google language
    | codes; "flag" picks the SVG in resources/views/components/flag.blade.php.
    | The first entry is the page's source language.
    */
    'languages' => [
        'en' => ['name' => 'English', 'short' => 'EN', 'flag' => 'gb'],
        'de' => ['name' => 'Deutsch', 'short' => 'DE', 'flag' => 'de'],
        'fr' => ['name' => 'Français', 'short' => 'FR', 'flag' => 'fr'],
        'sw' => ['name' => 'Kiswahili', 'short' => 'SW', 'flag' => 'tz'],
        'zh-CN' => ['name' => '中文', 'short' => 'ZH', 'flag' => 'cn'],
        'nl' => ['name' => 'Nederlands', 'short' => 'NL', 'flag' => 'nl'],
        'es' => ['name' => 'Español', 'short' => 'ES', 'flag' => 'es'],
    ],

    // The header dropdown menus are stored in the database: manage them at /admin → Navigation menu.

    'footer' => [
        'Explore' => [
            ['label' => 'Safari', 'url' => '/safaris'],
            ['label' => 'Activities', 'url' => '/activities'],
            ['label' => 'Accommodation', 'url' => '/accommodations'],
            ['label' => 'Blog', 'url' => '/blog'],
        ],
        'Company' => [
            ['label' => 'About Us', 'url' => '/about-us'],
            ['label' => 'Our Team', 'url' => '/about-us#team'],
            ['label' => 'Reviews', 'url' => '/about-us#reviews'],
            ['label' => 'Contact Us', 'url' => '/contact-us'],
            ['label' => 'Send a Request', 'url' => '/contact-us#request'],
        ],
    ],

    'legal' => [
        ['label' => 'Privacy Policy', 'url' => '/privacy-policy'],
        ['label' => 'Terms & Conditions', 'url' => '/terms-and-conditions'],
        ['label' => 'Refund Policy', 'url' => '/refund-policy'],
    ],

    /*
    | Footer "Proudly associated with" logos (files in public/image).
    | Add a "url" (e.g. your member profile page) to make a logo clickable.
    */
    'partners' => [
        ['name' => 'Tanzania Association of Tour Operators (TATO)', 'image' => 'Logo-TATO-Tanzania-Association-of-Tour-Operators-tr.webp', 'url' => null],
        ['name' => 'Tanzania Tourist Board', 'image' => 'TTB-Logo.webp', 'url' => null],
        ['name' => 'Tanzania National Parks (TANAPA)', 'image' => 'taifa-logo.webp', 'url' => null],
        ['name' => 'SafariBookings', 'image' => 's-b-logo_pdf.webp', 'url' => null],
        ['name' => 'African Travel & Tourism Association (ATTA)', 'image' => 'tato-ATTA-1024x1024.png', 'url' => null],
        ['name' => 'Tripadvisor Travelers\' Choice', 'image' => 'tripadvisor (1).png', 'url' => env('REVIEWS_TRIPADVISOR_URL')],
    ],

    'payments' => [
        'image' => 'payment-cards.png',
        'alt' => 'Visa, Mastercard, American Express and Discover',
    ],

    // Leave a URL empty to hide that icon.
    'social' => [
        'instagram' => env('SOCIAL_INSTAGRAM'),
        'facebook' => env('SOCIAL_FACEBOOK'),
        'linkedin' => env('SOCIAL_LINKEDIN'),
        'tiktok' => env('SOCIAL_TIKTOK'),
        'youtube' => env('SOCIAL_YOUTUBE'),
    ],

];
