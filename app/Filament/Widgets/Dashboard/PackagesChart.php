<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\Tour;
use Filament\Widgets\ChartWidget;

/**
 * Published packages by type and style.
 */
class PackagesChart extends ChartWidget
{
    protected static ?int $sort = 9;

    protected ?string $heading = 'Packages by category';

    protected ?string $description = 'Published packages by type and trip style (a package can count in several).';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $tours = Tour::where('is_published', true)->get(['categories', 'styles']);
        $labels = config('tours.categories') + config('tours.styles');

        $counts = collect($labels)
            ->map(fn ($label, $key) => $tours->filter(fn ($t) => in_array($key, $t->categories ?? [], true) || in_array($key, $t->styles ?? [], true))->count())
            ->filter();

        return [
            'datasets' => [[
                'data' => $counts->values()->all(),
                'backgroundColor' => Palette::take($counts->count()),
                'borderWidth' => 0,
            ]],
            'labels' => $counts->keys()->map(fn ($key) => $labels[$key])->all(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => true, 'position' => 'right']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}
