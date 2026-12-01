<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Resources\PageViews\PageViewResource;
use App\Models\PageView;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * "Website visitors" row of the dashboard.
 */
class VisitorOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Website visitors';

    protected ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        $today = PageView::where('viewed_at', '>=', today());
        $month = PageView::where('viewed_at', '>=', now()->subDays(30));

        // Visitor IDs change daily, so a period's visitors are the daily counts added up.
        $monthVisitors = (clone $month)
            ->selectRaw('DATE(viewed_at) as d, COUNT(DISTINCT visitor_id) as c')
            ->groupBy('d')
            ->get()
            ->sum('c');

        $topTour = (clone $month)
            ->where('page_type', 'tour')
            ->whereNotNull('subject')
            ->selectRaw('subject, COUNT(*) as c')
            ->groupBy('subject')
            ->orderByDesc('c')
            ->first();

        return [
            Stat::make('Visitors today', (clone $today)->distinct()->count('visitor_id'))
                ->description((clone $today)->count().' page views')
                ->descriptionIcon('heroicon-o-users')
                ->url(PageViewResource::getUrl('index')),
            Stat::make('Visitors (last 30 days)', $monthVisitors)
                ->description((clone $month)->count().' page views')
                ->descriptionIcon('heroicon-o-eye'),
            Stat::make('Most viewed tour (30 days)', $topTour?->subject ?? 'No tour views yet')
                ->description($topTour ? $topTour->c.' views' : 'Tour page views will show here')
                ->descriptionIcon('heroicon-o-map'),
        ];
    }
}
