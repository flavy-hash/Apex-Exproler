<?php

namespace App\Filament\Resources\PageViews\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Str;

/**
 * The most viewed tour packages for the chosen period.
 */
class TopToursChart extends ChartWidget
{
    protected ?string $heading = 'Most viewed tours';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $rows = PageView::where('viewed_at', '>=', now()->subDays((int) $this->filter))
            ->where('page_type', 'tour')
            ->whereNotNull('subject')
            ->selectRaw('subject, COUNT(*) as views')
            ->groupBy('subject')
            ->orderByDesc('views')
            ->limit(8)
            ->get();

        return [
            'datasets' => [[
                'label' => 'Views',
                'data' => $rows->pluck('views')->all(),
                'backgroundColor' => '#0b4a33',
                'borderRadius' => 6,
            ]],
            'labels' => $rows->map(fn ($r) => Str::limit($r->subject, 28))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['ticks' => ['precision' => 0]]],
        ];
    }
}
