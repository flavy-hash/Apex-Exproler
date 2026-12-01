<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Tour;
use App\Models\TripRequest;
use Filament\Widgets\ChartWidget;

/**
 * What trip requests are about: the interest ticked on the home form, or the
 * type of the tour chosen on the contact form.
 */
class InterestsChart extends ChartWidget
{
    protected static ?int $sort = 7;

    protected ?string $heading = 'What travellers are interested in';

    protected ?string $description = 'From the interest or tour chosen on trip requests.';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $categories = config('tours.categories');
        $tourTypes = Tour::pluck('categories', 'slug');

        $labels = ['Safari', 'Kilimanjaro', 'Zanzibar', 'Safari + Beach', 'Day trips', 'Not sure yet'];
        $counts = array_fill_keys($labels, 0);

        foreach (TripRequest::get(['interest', 'tour_slug']) as $request) {
            $label = match (true) {
                filled($request->interest) => $request->interest,
                filled($request->tour_slug) => $this->tourLabel($tourTypes[$request->tour_slug] ?? [], $categories),
                default => 'Not sure yet',
            };
            $counts[$label] = ($counts[$label] ?? 0) + 1;
        }

        return [
            'datasets' => [[
                'label' => 'Requests',
                'data' => array_values($counts),
                'backgroundColor' => Palette::GREEN,
                'borderRadius' => 6,
            ]],
            'labels' => array_keys($counts),
        ];
    }

    private function tourLabel(array $types, array $categories): string
    {
        if (in_array('safari', $types, true) && in_array('zanzibar', $types, true)) {
            return 'Safari + Beach';
        }

        return match ($types[0] ?? null) {
            'kilimanjaro' => 'Kilimanjaro',
            'zanzibar' => 'Zanzibar',
            'day-trip' => 'Day trips',
            'safari' => 'Safari',
            default => 'Not sure yet',
        };
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return Palette::axisOptions();
    }
}
