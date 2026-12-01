<?php

namespace App\Filament\Widgets\Dashboard;

use App\Filament\Resources\PageViews\Widgets\TopToursChart as BaseTopToursChart;

/**
 * "Most viewed tours" on the dashboard (same chart as on Visitor activity).
 */
class TopToursChart extends BaseTopToursChart
{
    protected static ?int $sort = 4;

    protected ?string $description = 'Views of each tour page.';
}
