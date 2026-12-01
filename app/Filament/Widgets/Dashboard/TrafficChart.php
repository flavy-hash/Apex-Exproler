<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;

/**
 * Page views and visitors per day.
 */
class TrafficChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Website traffic';

    protected ?string $description = 'Page views and visitors. Visitors are counted once per day.';

    protected ?string $maxHeight = '280px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $days = (int) $this->filter;
        $start = today()->subDays($days - 1);

        $rows = PageView::where('viewed_at', '>=', $start)
            ->selectRaw('DATE(viewed_at) as d, COUNT(*) as views, COUNT(DISTINCT visitor_id) as visitors')
            ->groupBy('d')
            ->get()
            ->keyBy(fn ($row) => substr((string) $row->d, 0, 10));

        $dates = collect(range(0, $days - 1))->map(fn ($i) => $start->copy()->addDays($i));

        return [
            'datasets' => [
                [
                    'label' => 'Page views',
                    'data' => $dates->map(fn ($d) => (int) ($rows[$d->toDateString()]->views ?? 0))->all(),
                    'borderColor' => Palette::ORANGE,
                    'backgroundColor' => Palette::ORANGE.'33',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Visitors',
                    'data' => $dates->map(fn ($d) => (int) ($rows[$d->toDateString()]->visitors ?? 0))->all(),
                    'borderColor' => Palette::GREEN,
                    'backgroundColor' => Palette::GREEN.'40',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $dates->map(fn ($d) => $d->format('j M'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => true, 'position' => 'bottom']],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}
