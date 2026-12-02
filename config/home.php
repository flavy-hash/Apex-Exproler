<?php

/*
|--------------------------------------------------------------------------
| Home Page Content
|--------------------------------------------------------------------------
|
| Defaults for the home page. Everything here can be changed at
| /admin → Pages & heroes → Home page; changes saved there win.
|
| IMPORTANT: prices, ratings, review quotes, stats and the office location
| below are SAMPLE values. Replace them with your real figures before the
| site goes live.
|
*/

$img = fn (string $id, int $w = 900) => "https://images.unsplash.com/photo-{$id}?auto=format&fit=crop&w={$w}&q=70";

return [

    // Full-screen video banner at the top. Video and poster are paths under public/ or full links.
    'hero' => [
        'eyebrow' => 'Tanzania · Kilimanjaro · Zanzibar',
        'title' => 'Safaris planned around you, guided by locals.',
        'video' => '/video/hero.mp4',
        'poster' => '/video/hero-poster.jpg',
        'primary' => ['label' => 'Explore Safaris', 'url' => '/safaris'],
        'secondary' => ['label' => 'Plan My Trip', 'url' => '/contact-us#request'],
    ],

    // Scrolling stripes under the hero.
    'ticker' => [
        'Big Five game drives',
        'Great Migration',
        'Kilimanjaro climbs',
        'Zanzibar beaches',
        'Private 4x4 safari vehicles',
        'Locally owned',
        'Tailor-made itineraries',
    ],

    // Company introduction directly under the hero. ":brand" is replaced with the site name.
    'about' => [
        'eyebrow' => 'Who we are',
        'title' => 'A Tanzanian safari company, run by the people who guide you',
        'paragraphs' => [
            ':brand is a locally owned tour company based in Arusha, the gateway to Tanzania\'s northern safari circuit. Our team of guides, drivers and trip planners grew up around these parks and mountains, and we share them the way we know them best: up close, unhurried and on your terms.',
            'From Serengeti game drives and Ngorongoro Crater days to Kilimanjaro climbs and slow afternoons on Zanzibar\'s beaches, every trip is private and planned around you. We take care of the details, including vehicles, lodges, park fees and transfers, so you can focus on the moments that matter.',
        ],
        'highlights' => ['Locally owned', 'Private tours only', 'Tailor-made itineraries'],
        'image' => $img('1549366021-9f761d450615', 900),
        'image_alt' => 'Elephant among the trees in Tarangire National Park',
        'cta' => 'Read more about us',
        'url' => '/about-us',
    ],

    'tours' => [
        'eyebrow' => 'Popular trips',
        'title' => 'Must-do Tanzania tours',
        'text' => 'Our most-booked routes: classic game drives, summit climbs and beach time. Every trip is private and can be adjusted to your dates.',
        'all_url' => '/tours',
        // The tours shown are the ones marked "Featured on home page" in /admin → Tour packages.
    ],

    'stats' => [
        'image' => $img('1516026672322-bc52d61a55d5', 1920),
        'title' => 'Wild places, close to home',
        'items' => [
            ['value' => '6+', 'label' => 'National parks covered'],
            ['value' => '4.9★', 'label' => 'Average guest rating'],
            ['value' => '100%', 'label' => 'Private, never shared'],
            ['value' => '24h', 'label' => 'Itinerary turnaround'],
        ],
    ],

    'featured' => [
        'slug' => 'big-five-safari', // tour from config/tours.php used by "Book this trip"
        'eyebrow' => 'Signature trip',
        'title' => 'Big Five Safari',
        'subtitle' => 'your way',
        'days' => 6,
        'price' => 2490,
        'image' => $img('1516426122078-c23e76319801', 900),
        'text' => 'Our signature route through the northern circuit: lions in the Serengeti, rhino in the crater and a sundowner every night.',
        'itinerary' => [
            ['day' => 'Day 1', 'place' => 'Arusha', 'note' => 'Airport pickup & lodge'],
            ['day' => 'Day 2', 'place' => 'Tarangire', 'note' => 'Elephants & baobabs'],
            ['day' => 'Day 3–4', 'place' => 'Serengeti', 'note' => 'Big cats & migration'],
            ['day' => 'Day 5', 'place' => 'Ngorongoro Crater', 'note' => 'Black rhino search'],
            ['day' => 'Day 6', 'place' => 'Arusha', 'note' => 'Drop-off or fly to Zanzibar'],
        ],
        'url' => '/tours/big-five-safari',
    ],

    'steps' => [
        'eyebrow' => 'How it works',
        'title' => 'From first message to first sighting',
        'items' => [
            [
                'title' => 'Tell us your dream trip',
                'text' => 'Share your dates, budget and wishlist: Big Five, the migration, a summit or a beach.',
                'image' => $img('1489392191049-fc10c97e64b6', 800),
            ],
            [
                'title' => 'Get a tailored itinerary',
                'text' => 'A local planner sends a day-by-day plan with lodges and a clear price, usually within a day.',
                'image' => $img('1547471080-7cc2caa01a7e', 800),
            ],
            [
                'title' => 'Travel with local guides',
                'text' => 'Your private guide meets you at the airport and stays with you for the whole adventure.',
                'image' => $img('1516426122078-c23e76319801', 800),
            ],
        ],
    ],

    'why' => [
        'eyebrow' => 'Why travel with us',
        'title' => 'Known for the details',
        'image' => $img('1523805009345-7448845a9e53', 600),
        'items' => [
            'Locally owned & operated',
            'Private 4x4 with pop-up roof',
            'Flexible, tailor-made routes',
            'Fast WhatsApp replies',
            'Hand-picked lodges & camps',
            'Clear, upfront pricing',
        ],
    ],

    'reviews' => [
        'eyebrow' => 'Field notes',
        // Heading reads: "What travellers say", with the middle word in orange italics.
        'title' => ['What', 'travellers', 'say'],
        'all_url' => env('REVIEWS_TRIPADVISOR_URL') ?: '/about-us#reviews',

        // "Read our reviews on…" logos under the cards. Set the URLs in .env.
        'platforms' => [
            'tripadvisor' => env('REVIEWS_TRIPADVISOR_URL'),
            'google' => env('REVIEWS_GOOGLE_URL'),
        ],

        // The reviews themselves are stored in the database: manage them at /admin → Reviews.
    ],

    'destinations' => [
        'eyebrow' => 'Where we go',
        'title' => 'Destinations',
        'items' => [
            ['name' => 'Serengeti', 'note' => 'Great Migration · big cats', 'image' => $img('1535941339077-2dd1c7963098', 700), 'url' => '/safaris?location=serengeti'],
            ['name' => 'Ngorongoro Crater', 'note' => 'Black rhino · crater floor', 'image' => $img('1547970810-dc1eac37d174', 700), 'url' => '/safaris?location=ngorongoro'],
            ['name' => 'Tarangire', 'note' => 'Elephant herds · baobabs', 'image' => $img('1549366021-9f761d450615', 700), 'url' => '/safaris?location=tarangire'],
            ['name' => 'Kilimanjaro', 'note' => 'Roof of Africa · 5,895 m', 'image' => $img('1631646109206-4b5616964f84', 700), 'url' => '/tours?category=kilimanjaro'],
            ['name' => 'Zanzibar', 'note' => 'Beaches · Stone Town · spices', 'image' => $img('1586861635167-e5223aadc9fe', 700), 'url' => '/tours?category=zanzibar'],
        ],
    ],

    'request' => [
        'greeting' => 'Karibu!',
        'title' => 'Plan your trip',
        'text' => 'Tell us a little about your trip and we will reply with a tailored itinerary.',
        'image' => $img('1517960413843-0aee8e2b3285', 800),
    ],

    'visit' => [
        'eyebrow' => 'Visit us',
        'title' => 'Our office in Arusha',
        'address' => 'Arusha, Tanzania',
        // Map marker (latitude, longitude).
        'lat' => -3.3869,
        'lng' => 36.6830,
        'hours' => [
            ['day' => 'Monday – Friday', 'time' => '08:00 – 18:00'],
            ['day' => 'Saturday', 'time' => '09:00 – 14:00'],
            ['day' => 'Sunday', 'time' => 'WhatsApp only'],
        ],
    ],

];
