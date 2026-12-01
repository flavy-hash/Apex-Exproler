<?php

namespace App\Filament\Resources\Quotes\Pages;

use App\Filament\Resources\Quotes\QuoteResource;
use App\Filament\Resources\Quotes\Schemas\QuoteForm;
use App\Models\Tour;
use App\Models\TripRequest;
use Filament\Resources\Pages\CreateRecord;

class CreateQuote extends CreateRecord
{
    protected static string $resource = QuoteResource::class;

    /** ?inquiry=ID (the "Create quote" button on an inquiry) pre-fills the form. */
    protected function fillForm(): void
    {
        parent::fillForm();

        $request = TripRequest::find(request()->integer('inquiry'));
        if (! $request) {
            return;
        }

        $state = array_merge($this->form->getRawState(), QuoteForm::stateFromInquiry($request));

        if ($tour = Tour::find($state['tour_id'] ?? null)) {
            $state['included'] = $tour->includedList();
            $state['excluded'] = $tour->excludedList();
            $state['items'] = [[
                'description' => "{$tour->title} ({$tour->days} days), private tour, per adult",
                'quantity' => $state['adults'],
                'unit_price' => $tour->price,
            ]];
            if ($state['start_date']) {
                $state['end_date'] = now()->parse($state['start_date'])->addDays(max(0, $tour->days - 1))->toDateString();
            }
        }

        $this->form->fill($state);
    }

    /** After creating, stay on the quote so it can be downloaded or sent. */
    protected function getRedirectUrl(): string
    {
        return QuoteResource::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
