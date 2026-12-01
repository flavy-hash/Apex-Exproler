<?php

namespace App\Filament\Resources\Quotes\Pages;

use App\Filament\Resources\Quotes\QuoteActions;
use App\Filament\Resources\Quotes\QuoteResource;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Models\Quote;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditQuote extends EditRecord
{
    protected static string $resource = QuoteResource::class;

    public function getTitle(): string
    {
        return 'Quote '.$this->getRecord()->number;
    }

    protected function getHeaderActions(): array
    {
        return [
            QuoteActions::downloadPdf(),
            QuoteActions::email(),
            Action::make('inquiry')
                ->label('View inquiry')
                ->icon('heroicon-o-inbox-arrow-down')
                ->color('gray')
                ->url(fn (Quote $record) => TripRequestResource::getUrl('view', ['record' => $record->trip_request_id]))
                ->visible(fn (Quote $record) => filled($record->trip_request_id)),
            DeleteAction::make(),
        ];
    }
}
