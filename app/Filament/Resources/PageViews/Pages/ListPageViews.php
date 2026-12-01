<?php

namespace App\Filament\Resources\PageViews\Pages;

use App\Filament\Resources\PageViews\PageViewResource;
use App\Filament\Resources\PageViews\Widgets\TopToursChart;
use App\Filament\Resources\PageViews\Widgets\TrafficSourcesChart;
use App\Filament\Resources\PageViews\Widgets\VisitorStats;
use Filament\Resources\Pages\ListRecords;

class ListPageViews extends ListRecords
{
    protected static string $resource = PageViewResource::class;

    public function getSubheading(): string
    {
        $note = 'Who visits the website, which pages they look at and where they came from. No cookies or IP addresses are stored.';

        if (config('visitors.ignore_logged_in')) {
            $note .= ' Your own visits are not counted while you are logged in here: open the website in a private window (or another browser) to test.';
        }

        return $note;
    }

    protected function getHeaderWidgets(): array
    {
        return [
            VisitorStats::class,
            TrafficSourcesChart::class,
            TopToursChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }
}
