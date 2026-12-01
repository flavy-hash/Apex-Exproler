<?php

namespace App\Filament\Resources\SitePages\Pages;

use App\Filament\Resources\SitePages\SitePageResource;
use Filament\Resources\Pages\ListRecords;

class ListSitePages extends ListRecords
{
    protected static string $resource = SitePageResource::class;

    public function getSubheading(): ?string
    {
        return 'Change the hero banner (photo, video, titles, buttons) and the text of each page. Tour package pages are edited in Tour packages.';
    }
}
