<?php

namespace App\Filament\Resources\TripRequests\Schemas;

use App\Models\TripRequest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * Only the follow-up fields are editable; what the traveller sent stays as received.
 */
class TripRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Follow-up')
                    ->description('What the traveller sent is shown on the inquiry page and cannot be changed here.')
                    ->schema([
                        Select::make('status')
                            ->options(TripRequest::STATUSES)
                            ->required(),
                        Textarea::make('notes')
                            ->label('Internal notes')
                            ->rows(6)
                            ->helperText('Only visible to your team.'),
                    ]),
            ]);
    }
}
