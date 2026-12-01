<?php

namespace App\Filament\Resources\PageViews\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;

/**
 * Where visits started (first page of each visit), for the chosen period.
 */
class TrafficSourcesChart extends ChartWidget
{
    protected ?string $heading = 'Where visitors came from';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '30';

    private const COLORS = [
        'youtube' => '#ff0000', 'tiktok' => '#111827', 'instagram' => '#d62976', 'facebook' => '#1877f2',
        'whatsapp' => '#25d366', 'google' => '#4285f4', 'bing' => '#008373', 'x' => '#6b7280',
        'tripadvisor' => '#34e0a1', 'direct' => '#cbd5e1', 'other' => '#f28a0c',
    ];

    protected function getFilters(): ?array
    {
        return ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'];
    }

    protected function getData(): array
    {
        $rows = PageView::where('viewed_at', '>=', now()->subDays((int) $this->filter))
            ->where('is_entry', true)
            ->selectRaw('source, COUNT(*) as visits')
            ->groupBy('source')
            ->orderByDesc('visits')
            ->get();

        return [
            'datasets' => [[
                'label' => 'Visits',
                'data' => $rows->pluck('visits')->all(),
                'backgroundColor' => $rows->map(fn ($r) => self::COLORS[$r->source] ?? '#0b4a33')->all(),
            ]],
            'labels' => $rows->map(fn ($r) => PageView::sourceLabel($r->source))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
