<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Review;
use Filament\Widgets\ChartWidget;

/**
 * Published reviews by star rating.
 */
class ReviewsChart extends ChartWidget
{
    protected static ?int $sort = 10;

    protected ?string $heading = 'Reviews by rating';

    protected ?string $maxHeight = '260px';

    public function getDescription(): ?string
    {
        $count = Review::where('is_published', true)->count();
        $average = $count ? round((float) Review::where('is_published', true)->avg('rating'), 1) : null;

        return $count ? "{$count} published reviews, average {$average} ★" : 'No published reviews yet.';
    }

    protected function getData(): array
    {
        $counts = Review::where('is_published', true)->selectRaw('rating, COUNT(*) as c')->groupBy('rating')->pluck('c', 'rating');
        $ratings = [5, 4, 3, 2, 1];

        return [
            'datasets' => [[
                'label' => 'Reviews',
                'data' => array_map(fn ($r) => (int) ($counts[$r] ?? 0), $ratings),
                'backgroundColor' => Palette::ORANGE,
                'borderRadius' => 6,
            ]],
            'labels' => array_map(fn ($r) => $r.' ★', $ratings),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return ['indexAxis' => 'y'] + Palette::axisOptions(horizontal: true);
    }
}
