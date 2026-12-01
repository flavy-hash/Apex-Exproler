<?php

namespace App\Filament\Resources\PageViews\Widgets;

use App\Models\PageView;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Headline numbers above the Visitor activity table.
 */
class VisitorStats extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $today = PageView::where('viewed_at', '>=', today());
        $week = PageView::where('viewed_at', '>=', now()->subDays(7));

        // Visitor IDs change daily, so "visitors" over several days are daily visitors added up.
        $visitorsToday = (clone $today)->distinct()->count('visitor_id');
        $weekVisitors = (clone $week)->selectRaw('DATE(viewed_at) as d, COUNT(DISTINCT visitor_id) as c')->groupBy('d')->get()->sum('c');

        $daily = collect(range(6, 0))->map(fn ($ago) => PageView::whereDate('viewed_at', today()->subDays($ago))->distinct()->count('visitor_id'))->all();

        $topSource = PageView::where('viewed_at', '>=', now()->subDays(30))
            ->where('is_entry', true)
            ->where('source', '!=', 'direct')
            ->selectRaw('source, COUNT(*) as c')
            ->groupBy('source')
            ->orderByDesc('c')
            ->first();

        $tourViews = (clone $week)->where('page_type', 'tour')->count();

        return [
            Stat::make('Visitors today', $visitorsToday)
                ->description((clone $today)->count().' page views')
                ->icon('heroicon-o-users')
                ->chart($daily)
                ->color('success'),
            Stat::make('Visitors, last 7 days', $weekVisitors)
                ->description((clone $week)->count().' page views')
                ->icon('heroicon-o-calendar-days'),
            Stat::make('Top source (30 days)', $topSource ? PageView::sourceLabel($topSource->source) : 'No data yet')
                ->description($topSource ? $topSource->c.' visits started there' : 'Social, search and referral visits appear here')
                ->icon('heroicon-o-arrow-trending-up'),
            Stat::make('Tour pages viewed (7 days)', $tourViews)
                ->description((clone $week)->where('page_type', 'contact')->count().' contact page views')
                ->icon('heroicon-o-map'),
        ];
    }
}
