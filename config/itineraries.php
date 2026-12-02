<?php

/*
|--------------------------------------------------------------------------
| Tour "Included" / "Not included" defaults
|--------------------------------------------------------------------------
|
| Used on a tour page when the tour itself has no included/excluded list
| (set those per tour in /admin → Tour packages → Included). Chosen by the
| tour's first category. Day-by-day itineraries are edited in the admin too.
|
*/

return [

    'defaults' => [
        'safari' => [
            'included' => [
                'Private 4x4 safari vehicle with pop-up roof',
                'Professional English-speaking driver-guide',
                'All park entrance and conservation fees',
                'Accommodation as listed in the itinerary',
                'Meals as listed in the itinerary',
                'Bottled drinking water in the vehicle',
                'Airport pick-up and drop-off',
            ],
            'excluded' => [
                'International flights',
                'Tanzania visa',
                'Travel insurance',
                'Tips for your guide and lodge staff',
                'Drinks and personal items',
                'Optional activities such as balloon safaris',
            ],
        ],
        'kilimanjaro' => [
            'included' => [
                'Park, camping or hut and rescue fees',
                'Certified mountain guides, cook and porters',
                'All meals and treated drinking water on the mountain',
                'Mountain tents and sleeping mats (camping routes)',
                'Hotel nights in Moshi before and after the climb',
                'Airport and gate transfers',
            ],
            'excluded' => [
                'International flights',
                'Tanzania visa',
                'Travel insurance covering trekking up to 6,000 m',
                'Tips for the mountain crew',
                'Personal climbing gear (rental available)',
                'Drinks and personal items',
            ],
        ],
        'zanzibar' => [
            'included' => [
                'Hotel accommodation as listed',
                'Daily breakfast',
                'Airport transfers on the island',
                'Guided tours as listed in the itinerary',
            ],
            'excluded' => [
                'Flights to and from Zanzibar unless stated',
                'Tanzania visa',
                'Travel insurance',
                'Lunches and dinners unless stated',
                'Optional excursions and tips',
            ],
        ],
        'day-trip' => [
            'included' => [
                'Return transport with a driver-guide',
                'Entrance and guide fees',
                'Lunch',
                'Bottled drinking water',
            ],
            'excluded' => [
                'Tips',
                'Drinks and personal expenses',
            ],
        ],
    ],

];
