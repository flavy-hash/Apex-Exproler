<?php

namespace App\Filament\Resources\Tours\Tables;

use App\Models\Tour;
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
use Illuminate\Database\Eloquent\Builder;

class ToursTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('photo')
                    ->state(fn (Tour $record) => $record->mainImage())
                    ->imageSize(48)
                    ->square(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn (Tour $record) => $record->location),
                TextColumn::make('categories')
                    ->label('Type')
                    ->formatStateUsing(fn (string $state) => config("tours.categories.{$state}", $state))
                    ->badge(),
                TextColumn::make('days')
                    ->suffix(' days')
                    ->sortable(),
                TextColumn::make('price')
                    ->label('From')
                    ->money('USD', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('itinerary_count')
                    ->label('Itinerary')
                    ->counts('itinerary')
                    ->suffix(' entries')
                    ->toggleable(),
                ToggleColumn::make('is_featured')
                    ->label('Home page'),
                ToggleColumn::make('is_published')
                    ->label('Published'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Package type')
                    ->options(config('tours.categories'))
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null)
                        ? $query->whereJsonContains('categories', $data['value'])
                        : $query),
                SelectFilter::make('style')
                    ->label('Trip style')
                    ->options(config('tours.styles'))
                    ->query(fn (Builder $query, array $data) => filled($data['value'] ?? null)
                        ? $query->whereJsonContains('styles', $data['value'])
                        : $query),
                TernaryFilter::make('is_featured')->label('On home page'),
                TernaryFilter::make('is_published')->label('Published'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('View on site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Tour $record) => route('tours.show', $record->slug))
                    ->openUrlInNewTab()
                    ->visible(fn (Tour $record) => $record->is_published),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
