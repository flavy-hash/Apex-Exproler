<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;

/**
 * Where visits started, grouped (direct, search, social, review sites, other).
 */
class SourceGroupsChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected ?string $heading = 'Where visitors come from';

    protected ?string $description = 'Last 30 days, by how each visit started.';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $counts = PageView::where('viewed_at', '>=', now()->subDays(30))
            ->where('is_entry', true)
            ->selectRaw('source, COUNT(*) as c')
            ->groupBy('source')
            ->get()
            ->groupBy(fn ($row) => PageView::sourceGroup($row->source))
            ->map(fn ($rows) => (int) $rows->sum('c'));

        $groups = [...array_keys(PageView::SOURCE_GROUPS), 'Other websites'];

        return [
            'datasets' => [[
                'data' => array_map(fn ($g) => $counts[$g] ?? 0, $groups),
                'backgroundColor' => Palette::take(count($groups)),
                'borderWidth' => 0,
            ]],
            'labels' => $groups,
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
