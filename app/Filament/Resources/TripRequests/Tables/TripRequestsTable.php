<?php

namespace App\Filament\Resources\TripRequests\Tables;

use App\Models\TripRequest;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TripRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (TripRequest $record) => \App\Filament\Resources\TripRequests\TripRequestResource::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('created_at')
                    ->label('Received')
                    ->since()
                    ->dateTimeTooltip('j M Y, H:i')
                    ->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->description(fn (TripRequest $record) => $record->email),
                TextColumn::make('tour_title')
                    ->label('Tour / interest')
                    ->state(fn (TripRequest $record) => $record->tour_title ?? $record->interest ?? 'Custom trip')
                    ->wrap()
                    ->searchable(['tour_title', 'interest']),
                TextColumn::make('travel_date')
                    ->label('Travel')
                    ->placeholder('Flexible')
                    ->toggleable(),
                TextColumn::make('adults')
                    ->label('Guests')
                    ->state(fn (TripRequest $record) => $record->adults + $record->children)
                    ->toggleable(),
                SelectColumn::make('status')
                    ->options(TripRequest::STATUSES)
                    ->selectablePlaceholder(false),
            ])
            ->filters([
                SelectFilter::make('status')->options(TripRequest::STATUSES),
                SelectFilter::make('source')->options(['contact' => 'Contact page', 'home' => 'Home page form']),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->label('Update status'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
