<?php

namespace App\Filament\Resources\TripRequests\Pages;

use App\Filament\Resources\TripRequests\TripRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListTripRequests extends ListRecords
{
    protected static string $resource = TripRequestResource::class;

    // No "New" button: inquiries arrive from the website forms.
}
