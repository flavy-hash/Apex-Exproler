<?php

namespace App\Http\Controllers;

use App\Models\SitePage;
use App\Models\Tour;
use App\Models\TourDay;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TourController extends Controller
{
    public const SORTS = [
        'popular' => 'Most popular',
        'price-asc' => 'Price: low to high',
        'price-desc' => 'Price: high to low',
        'days-asc' => 'Shortest first',
        'days-desc' => 'Longest first',
    ];

    /**
     * /tours: every tour, filtered by the query string.
     *
     * Accepts category, style, park, duration, sort and q. The menu's older
     * parameter names also work: ?type= (a category or a style) and ?location= (a park).
     */
    public function index(Request $request)
    {
        $config = SitePage::content('tours');

        $filters = $this->filtersFrom($request, $config);

        // Apply every filter except category, so the tab counts reflect the other filters.
        $base = $this->applyFilters(Tour::cards(), array_merge($filters, ['category' => null]), $config);

        $counts = collect($config['categories'])
            ->map(fn ($label, $key) => $base->filter(fn ($t) => in_array($key, $t['categories']))->count())
            ->prepend($base->count(), '');

        $tours = $filters['category']
            ? $base->filter(fn ($t) => in_array($filters['category'], $t['categories']))
            : $base;

        $tours = $this->sort($tours, $filters['sort'])->values();

        return view('tours.index', [
            'tours' => $tours,
            'filters' => $filters,
            'counts' => $counts,
            'config' => $config,
            'sorts' => self::SORTS,
            'hasFilters' => (bool) array_filter(array_diff_key($filters, ['sort' => true])),
        ]);
    }

    /** /tours/{slug}: one tour with overview, route map and day-by-day itinerary. */
    public function show(string $slug)
    {
        $config = config('tours');
        $model = Tour::published()->where('slug', $slug)->with('itinerary.accommodation')->firstOrFail();
        $tour = $model->toCard();

        // Day entries in the shape the view uses. A linked stay becomes a link (if it is published).
        $days = $model->itinerary->map(function (TourDay $day) {
            $stay = $day->accommodation;
            $linked = $stay && $stay->is_published;
            $stayImage = $stay?->mainImage();

            return [
                'day' => $day->day_label,
                'title' => $day->title,
                'place' => $day->place,
                'lat' => $day->lat,
                'lng' => $day->lng,
                'text' => $day->description,
                'meals' => $day->meals,
                // The day's own photo. The stay's photo is shown separately, in the accommodation block.
                'image' => $day->mainImage(),
                'stay_name' => $stay?->name ?? $day->stay_text,
                'stay_url' => $linked ? route('accommodations.show', $stay->slug) : null,
                'stay_image' => $stayImage,
                'stay_meta' => $stay ? implode(' · ', array_filter([
                    $stay->type,
                    config('accommodations.locations')[$stay->location] ?? null,
                    config('accommodations.levels')[$stay->level] ?? null,
                ])) : null,
            ];
        });

        // Map stops: one per day, merging consecutive days at the same place.
        $stops = $days->reduce(function (array $stops, array $day) {
            if (! isset($day['lat'], $day['lng'])) {
                return $stops;
            }
            $last = end($stops);
            if ($last && $last['name'] === $day['place']) {
                $stops[key($stops)]['label'] = $this->mergeDayLabels($last['label'], $day['day']);

                return $stops;
            }
            $stops[] = ['label' => $day['day'], 'name' => $day['place'], 'lat' => $day['lat'], 'lng' => $day['lng']];

            return $stops;
        }, []);

        $related = Tour::cards()
            ->where('slug', '!=', $slug)
            ->sortByDesc(fn ($t) => count(array_intersect($t['categories'], $tour['categories'])) * 10 + count(array_intersect($t['parks'], $tour['parks'])))
            ->take(3)
            ->values();

        return view('tours.show', [
            'tour' => $tour,
            'config' => $config,
            'overview' => $model->overview ?: $tour['summary'],
            'start' => $model->start_point,
            'end' => $model->end_point,
            'days' => $days,
            'stops' => $stops,
            'included' => $model->includedList(),
            'excluded' => $model->excludedList(),
            'related' => $related,
        ]);
    }

    /** "Day 2" + "Day 3" => "Day 2–3"; "Day 6" + "Day 7–9" => "Day 6–9". */
    private function mergeDayLabels(string $first, string $next): string
    {
        preg_match('/(\d+)/', $first, $a);
        preg_match('/(\d+)(?!.*\d)/', $next, $b);

        return isset($a[1], $b[1]) ? "Day {$a[1]}–{$b[1]}" : $first;
    }

    /** Read and validate the query string. Unknown values are ignored. */
    private function filtersFrom(Request $request, array $config): array
    {
        $pick = fn (?string $value, array $allowed) => $value !== null && array_key_exists($value, $allowed) ? $value : null;

        $category = $pick($request->query('category'), $config['categories']);
        $style = $pick($request->query('style'), $config['styles']);

        // Legacy ?type= from the navigation menu: may name a category or a style.
        if ($type = $request->query('type')) {
            $category ??= $pick($type, $config['categories']);
            $style ??= $pick($type, $config['styles']);
        }

        return [
            'category' => $category,
            'style' => $style,
            'park' => $pick($request->query('park', $request->query('location')), $config['parks']),
            'duration' => $pick($request->query('duration'), $config['durations']),
            'q' => Str::limit(trim((string) $request->query('q')), 80, ''),
            'sort' => $pick($request->query('sort'), self::SORTS) ?? 'popular',
        ];
    }

    private function applyFilters(Collection $tours, array $f, array $config): Collection
    {
        return $tours
            ->when($f['category'], fn ($c) => $c->filter(fn ($t) => in_array($f['category'], $t['categories'])))
            ->when($f['style'], fn ($c) => $c->filter(fn ($t) => in_array($f['style'], $t['styles'])))
            ->when($f['park'], fn ($c) => $c->filter(fn ($t) => in_array($f['park'], $t['parks'])))
            ->when($f['duration'], function ($c) use ($f, $config) {
                [, $min, $max] = $config['durations'][$f['duration']];

                return $c->filter(fn ($t) => $t['days'] >= $min && $t['days'] <= $max);
            })
            ->when($f['q'] !== '', function ($c) use ($f) {
                $q = Str::lower($f['q']);

                return $c->filter(fn ($t) => Str::contains(
                    Str::lower(implode(' ', [$t['title'], $t['location'], $t['summary'], implode(' ', $t['highlights'])])),
                    $q,
                ));
            });
    }

    private function sort(Collection $tours, string $sort): Collection
    {
        return match ($sort) {
            'price-asc' => $tours->sortBy('price'),
            'price-desc' => $tours->sortByDesc('price'),
            'days-asc' => $tours->sortBy('days'),
            'days-desc' => $tours->sortByDesc('days'),
            default => $tours,
        };
    }
}
