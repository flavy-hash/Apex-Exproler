<?php

namespace App\Filament\Resources\Accommodations\Tables;

use App\Models\Accommodation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AccommodationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('photo')
                    ->state(fn (Accommodation $record) => $record->mainImage())
                    ->imageSize(48)
                    ->square(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Accommodation $record) => $record->type),
                TextColumn::make('location')
                    ->formatStateUsing(fn (string $state) => config("accommodations.locations.{$state}", $state))
                    ->badge()
                    ->sortable(),
                TextColumn::make('level')
                    ->label('Comfort')
                    ->formatStateUsing(fn (string $state) => config("accommodations.levels.{$state}", $state))
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'luxury' => 'warning',
                        'budget' => 'gray',
                        default => 'info',
                    }),
                ToggleColumn::make('is_published')
                    ->label('Published'),
                TextColumn::make('updated_at')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('location')->options(config('accommodations.locations')),
                SelectFilter::make('level')->label('Comfort level')->options(config('accommodations.levels')),
                TernaryFilter::make('is_published')->label('Published'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('View on site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Accommodation $record) => route('accommodations.show', $record->slug))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
