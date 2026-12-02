<?php

namespace App\Http\Controllers;

use App\Models\Accommodation;
use App\Models\Tour;
use Illuminate\Http\Request;

class AccommodationController extends Controller
{
    /** /accommodations?location=&level= : every stay, filtered. */
    public function index(Request $request)
    {
        $config = \App\Models\SitePage::content('accommodations');
        $all = Accommodation::cards();

        $location = array_key_exists((string) $request->query('location'), $config['locations']) ? (string) $request->query('location') : null;
        $level = array_key_exists((string) $request->query('level'), $config['levels']) ? (string) $request->query('level') : null;

        // Location tab counts respect the comfort-level filter; only show locations that have stays.
        $byLevel = $level ? $all->where('level', $level) : $all;
        $locationCounts = collect($config['locations'])
            ->map(fn ($label, $key) => $byLevel->where('location', $key)->count())
            ->filter(fn ($count, $key) => $count > 0 || $key === $location);

        $stays = $location ? $byLevel->where('location', $location) : $byLevel;

        return view('accommodations.index', [
            'config' => $config,
            'stays' => $stays->values(),
            'location' => $location,
            'level' => $level,
            'locationCounts' => $locationCounts,
            'total' => $byLevel->count(),
        ]);
    }

    /** /accommodations/{slug}: one stay with photos, amenities and nearby tours. */
    public function show(string $slug)
    {
        $config = \App\Models\SitePage::content('accommodations');
        $stay = Accommodation::cards()->firstWhere('slug', $slug);
        abort_unless($stay, 404);

        $tours = Tour::cards()
            ->filter(fn ($tour) => array_intersect($stay['parks'], $tour['parks']))
            ->take(3)
            ->values();

        $related = Accommodation::cards()
            ->where('slug', '!=', $slug)
            ->sortByDesc(fn ($s) => ($s['location'] === $stay['location'] ? 2 : 0) + ($s['level'] === $stay['level'] ? 1 : 0))
            ->take(3)
            ->values();

        return view('accommodations.show', compact('config', 'stay', 'tours', 'related'));
    }
}
