<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\TripRequest;
use Filament\Widgets\ChartWidget;

/**
 * Budget per person chosen on trip requests.
 */
class BudgetsChart extends ChartWidget
{
    protected static ?int $sort = 8;

    protected ?string $heading = 'Inquiry budgets';

    protected ?string $description = 'Budget per person chosen on trip requests.';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $options = config('contact.budgets') + ['' => 'Not given'];
        $counts = TripRequest::selectRaw('budget, COUNT(*) as c')->groupBy('budget')->pluck('c', 'budget');

        return [
            'datasets' => [[
                'data' => array_map(fn ($key) => (int) ($counts[$key === '' ? null : $key] ?? 0), array_keys($options)),
                'backgroundColor' => Palette::take(count($options)),
                'borderWidth' => 0,
            ]],
            'labels' => array_values($options),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => true, 'position' => 'right']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}
