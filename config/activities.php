<?php

/*
|--------------------------------------------------------------------------
| Activities & Experiences
|--------------------------------------------------------------------------
|
| Page text and the location list for /activities. The activities themselves
| live in the database and are managed in the admin panel (/admin →
| Activities). "Enquire" opens the contact form with the activity named.
|
| 'locations' are the choices offered in the admin form.
|
*/

$img = fn (string $id, int $w = 900) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=70";

return [

    'hero' => [
        'title' => 'Activities & experiences',
        'subtitle' => 'Walking safaris, waterfalls, village visits, balloon flights and island days to add to any journey.',
        'image' => $img('1707410436230-d4b2fba910e7', 1920),
    ],

    'intro' => [
        'eyebrow' => 'Things to do',
        'title' => 'Experiences across Tanzania',
        'text' => 'Add a half day or a full day between game drives, before your climb or after the beach. Every activity can be booked on its own or built into your itinerary.',
    ],

    'locations' => [
        'arusha' => 'Arusha',
        'moshi' => 'Moshi & Kilimanjaro',
        'materuni' => 'Materuni',
        'mto-wa-mbu' => 'Mto wa Mbu',
        'serengeti' => 'Serengeti',
        'ngorongoro' => 'Ngorongoro',
        'zanzibar' => 'Zanzibar',
    ],

    // The stays/activities themselves are stored in the database: manage them at /admin.

];
