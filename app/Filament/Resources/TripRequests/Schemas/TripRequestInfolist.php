<?php

namespace App\Filament\Resources\TripRequests\Schemas;

use App\Models\TripRequest;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TripRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Traveller')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email')
                            ->url(fn (TripRequest $record) => 'mailto:'.$record->email)
                            ->copyable(),
                        TextEntry::make('phone')
                            ->label('Phone / WhatsApp')
                            ->placeholder('—')
                            ->copyable(),
                        TextEntry::make('country')
                            ->placeholder('—'),
                    ]),

                Section::make('Status')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('status')
                            ->formatStateUsing(fn (string $state) => TripRequest::STATUSES[$state] ?? $state)
                            ->badge()
                            ->color(fn (string $state) => self::statusColor($state)),
                        TextEntry::make('created_at')
                            ->label('Received')
                            ->dateTime('j M Y, H:i')
                            ->since(),
                        TextEntry::make('source')
                            ->label('Sent from')
                            ->formatStateUsing(fn (string $state) => $state === 'home' ? 'Home page form' : 'Contact page'),
                    ]),

                Section::make('Trip')
                    ->columnSpan(2)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('tour_title')
                            ->label('Tour')
                            ->placeholder('Custom trip / not sure yet')
                            ->columnSpan(2),
                        TextEntry::make('interest')
                            ->placeholder('—'),
                        TextEntry::make('travel_date')
                            ->label('Arrival / month')
                            ->placeholder('Flexible'),
                        TextEntry::make('days')
                            ->label('Trip length')
                            ->suffix(' days')
                            ->placeholder('—'),
                        TextEntry::make('travellers')
                            ->state(fn (TripRequest $record) => $record->adults.' adult(s)'.($record->children ? ', '.$record->children.' child(ren)' : '')),
                        TextEntry::make('accommodation')
                            ->formatStateUsing(fn (?string $state) => config("contact.accommodation.{$state}", $state))
                            ->placeholder('—'),
                        TextEntry::make('budget')
                            ->label('Budget per person')
                            ->formatStateUsing(fn (?string $state) => config("contact.budgets.{$state}", $state))
                            ->placeholder('—'),
                    ]),

                Section::make('Internal notes')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('notes')
                            ->hiddenLabel()
                            ->placeholder('No notes yet. Use "Update status" to add some.')
                            ->prose(),
                    ]),

                Section::make('Message')
                    ->columnSpan(2)
                    ->schema([
                        TextEntry::make('message')
                            ->hiddenLabel()
                            ->placeholder('No message.')
                            ->prose(),
                    ]),
            ]);
    }

    public static function statusColor(string $status): string
    {
        return match ($status) {
            'new' => 'warning',
            'contacted', 'quoted' => 'info',
            'booked' => 'success',
            default => 'gray',
        };
    }
}
