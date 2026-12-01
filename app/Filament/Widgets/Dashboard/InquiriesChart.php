<?php

namespace App\Filament\Widgets\Dashboard;

use App\Models\TripRequest;
use Filament\Widgets\ChartWidget;

/**
 * Trip requests per month, and how many of them became bookings.
 */
class InquiriesChart extends ChartWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Inquiries & bookings';

    protected ?string $description = 'Trip requests the website brings in each month, and how many were booked.';

    protected ?string $maxHeight = '260px';

    public ?string $filter = '12';

    protected function getFilters(): ?array
    {
        return ['6' => 'Last 6 months', '12' => 'Last 12 months', '24' => 'Last 24 months'];
    }

    protected function getData(): array
    {
        $months = (int) $this->filter;
        $start = now()->startOfMonth()->subMonths($months - 1);

        // Grouped in PHP so it works the same on MySQL and SQLite.
        $requests = TripRequest::where('created_at', '>=', $start)->get(['created_at', 'status']);
        $byMonth = $requests->groupBy(fn ($r) => $r->created_at->format('Y-m'));

        $periods = collect(range(0, $months - 1))->map(fn ($i) => $start->copy()->addMonths($i));

        return [
            'datasets' => [
                [
                    'label' => 'Inquiries',
                    'data' => $periods->map(fn ($m) => $byMonth->get($m->format('Y-m'))?->count() ?? 0)->all(),
                    'borderColor' => Palette::GREEN,
                    'backgroundColor' => Palette::GREEN.'40',
                    'fill' => true,
                    'tension' => 0.35,
                ],
                [
                    'label' => 'Booked',
                    'data' => $periods->map(fn ($m) => $byMonth->get($m->format('Y-m'))?->where('status', 'booked')->count() ?? 0)->all(),
                    'borderColor' => Palette::ORANGE,
                    'backgroundColor' => Palette::ORANGE.'33',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => $periods->map(fn ($m) => $m->format('M Y'))->all(),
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
