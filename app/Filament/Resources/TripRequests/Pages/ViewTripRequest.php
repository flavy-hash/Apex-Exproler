<?php

namespace App\Filament\Resources\TripRequests\Pages;

use App\Filament\Resources\Quotes\QuoteResource;
use App\Filament\Resources\TripRequests\TripRequestResource;
use App\Models\TripRequest;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewTripRequest extends ViewRecord
{
    protected static string $resource = TripRequestResource::class;

    protected function getHeaderActions(): array
    {
        /** @var TripRequest $request */
        $request = $this->getRecord();
        $phone = preg_replace('/[^\d+]/', '', (string) $request->phone);
        $subject = 'Your Tanzania trip'.($request->tour_title ? ': '.$request->tour_title : '');

        return [
            Action::make('quote')
                ->label('Create quote')
                ->icon('heroicon-o-document-currency-dollar')
                ->url(QuoteResource::getUrl('create', ['inquiry' => $request->id])),
            Action::make('email')
                ->label('Reply by email')
                ->icon('heroicon-o-envelope')
                ->url('mailto:'.$request->email.'?subject='.rawurlencode($subject)),
            Action::make('whatsapp')
                ->label('WhatsApp')
                ->icon('heroicon-o-chat-bubble-left-right')
                ->color('success')
                ->url('https://wa.me/'.ltrim($phone, '+'))
                ->openUrlInNewTab()
                ->visible(strlen($phone) >= 8),
            Action::make('call')
                ->icon('heroicon-o-phone')
                ->color('gray')
                ->url('tel:'.$phone)
                ->visible(strlen($phone) >= 8),
            EditAction::make()->label('Update status'),
        ];
    }
}
