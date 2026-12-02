<?php

/*
|--------------------------------------------------------------------------
| Tours
|--------------------------------------------------------------------------
|
| Option lists for tour packages: the categories, trip styles, parks and
| length filters on /tours, and the choices in the admin form. The packages
| themselves (prices, itineraries, photos) are managed at /admin → Tour
| packages. The starter prices and ratings are SAMPLES.
|
*/

$img = fn (string $id, int $w = 800) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=70";

return [

    'categories' => [
        'safari' => 'Safaris',
        'kilimanjaro' => 'Kilimanjaro',
        'zanzibar' => 'Zanzibar',
        'day-trip' => 'Day trips',
    ],

    // Banner at the top of /tours. Editable at /admin → Pages & heroes → Tours & safaris.
    'hero' => [
        'title' => 'Tours & safaris',
        'subtitle' => 'Private safaris, Kilimanjaro climbs, Zanzibar escapes and day trips. Every tour can be adjusted to your dates, budget and pace.',
        'image' => $img('1516426122078-c23e76319801', 1920),
    ],

    // Banner photo for each category tab (falls back to the hero photo).
    'heroes' => [
        'safari' => $img('1535941339077-2dd1c7963098', 1920),
        'kilimanjaro' => $img('1631646109206-4b5616964f84', 1920),
        'zanzibar' => $img('1612977423916-8e4bb45b5233', 1920),
        'day-trip' => $img('1489392191049-fc10c97e64b6', 1920),
    ],

    'styles' => [
        'migration' => 'Great Migration',
        'family' => 'Family',
        'honeymoon' => 'Honeymoon',
        'luxury' => 'Luxury',
        'budget' => 'Budget',
        'beach' => 'Safari + Beach',
    ],

    'parks' => [
        'serengeti' => 'Serengeti',
        'ngorongoro' => 'Ngorongoro Crater',
        'tarangire' => 'Tarangire',
        'manyara' => 'Lake Manyara',
        'kilimanjaro' => 'Mount Kilimanjaro',
        'zanzibar' => 'Zanzibar',
        'arusha' => 'Arusha & Moshi',
    ],

    // Length filter: key => [label, min days, max days]
    'durations' => [
        '1' => ['1 day', 1, 1],
        '2-4' => ['2–4 days', 2, 4],
        '5-7' => ['5–7 days', 5, 7],
        '8+' => ['8+ days', 8, 99],
    ],

    // The tour packages themselves are stored in the database: manage them at /admin → Tour packages.

];
