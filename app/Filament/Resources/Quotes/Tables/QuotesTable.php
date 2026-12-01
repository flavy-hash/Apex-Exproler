<?php

namespace App\Filament\Resources\Quotes\Tables;

use App\Filament\Resources\Quotes\QuoteActions;
use App\Models\Quote;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class QuotesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),
                TextColumn::make('guest_name')
                    ->label('Guest')
                    ->searchable(['guest_name', 'guest_email'])
                    ->description(fn (Quote $record) => $record->guest_email),
                TextColumn::make('title')
                    ->label('Trip')
                    ->wrap()
                    ->searchable()
                    ->description(fn (Quote $record) => $record->start_date
                        ? $record->start_date->format('j M Y').' · '.$record->travellers()
                        : $record->travellers()),
                TextColumn::make('total')
                    ->state(fn (Quote $record) => $record->money($record->total()))
                    ->alignEnd(),
                SelectColumn::make('status')
                    ->options(Quote::STATUSES)
                    ->selectablePlaceholder(false),
                TextColumn::make('valid_until')
                    ->date('j M Y')
                    ->sortable()
                    ->color(fn (Quote $record) => $record->valid_until?->isPast() && in_array($record->status, ['draft', 'sent'], true) ? 'danger' : null),
                TextColumn::make('sent_at')
                    ->label('Sent')
                    ->since()
                    ->placeholder('Not sent')
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(Quote::STATUSES),
            ])
            ->recordActions([
                ActionGroup::make([
                    QuoteActions::downloadPdf(),
                    QuoteActions::email(),
                    EditAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
