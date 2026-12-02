<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /** /activities?location= : every activity, optionally filtered by location. */
    public function index(Request $request)
    {
        $config = \App\Models\SitePage::content('activities');
        $all = Activity::cards();

        $location = (string) $request->query('location');
        $location = array_key_exists($location, $config['locations']) ? $location : null;

        // Only show location tabs that have activities.
        $locationCounts = collect($config['locations'])
            ->map(fn ($label, $key) => $all->where('location', $key)->count())
            ->filter();

        return view('activities.index', [
            'config' => $config,
            'activities' => ($location ? $all->where('location', $location) : $all)->values(),
            'location' => $location,
            'locationCounts' => $locationCounts,
            'total' => $all->count(),
        ]);
    }
}
