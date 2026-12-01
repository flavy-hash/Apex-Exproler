<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Resources\Reviews\ReviewResource;
use App\Filament\Resources\Tours\TourResource;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Models\Review;
use App\Models\Tour;
use App\Models\TripRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * Top row of the dashboard: inquiries, bookings and published content.
 */
class OverviewStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = null;

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $new = TripRequest::where('status', 'new')->count();
        $last30 = TripRequest::where('created_at', '>=', now()->subDays(30))->count();
        $booked = TripRequest::where('status', 'booked')->count();
        $bookedRecent = TripRequest::where('status', 'booked')->where('updated_at', '>=', now()->subDays(30))->count();
        $tours = Tour::where('is_published', true)->count();
        $featured = Tour::where('is_published', true)->where('is_featured', true)->count();
        $reviews = Review::where('is_published', true)->count();
        $featuredReviews = Review::where('is_published', true)->where('is_featured', true)->count();

        return [
            Stat::make('New inquiries', $new)
                ->description($last30.' in the last 30 days')
                ->descriptionIcon('heroicon-o-inbox-arrow-down')
                ->color($new ? 'warning' : 'gray')
                ->url(TripRequestResource::getUrl('index')),
            Stat::make('Booked trips', $booked)
                ->description($bookedRecent.' marked booked in the last 30 days')
                ->descriptionIcon('heroicon-o-check-badge')
                ->color('success'),
            Stat::make('Published packages', $tours)
                ->description($featured.' featured on the home page')
                ->descriptionIcon('heroicon-o-map')
                ->url(TourResource::getUrl('index')),
            Stat::make('Published reviews', $reviews)
                ->description($featuredReviews.' shown on the home page')
                ->descriptionIcon('heroicon-o-star')
                ->url(ReviewResource::getUrl('index')),
        ];
    }
}
