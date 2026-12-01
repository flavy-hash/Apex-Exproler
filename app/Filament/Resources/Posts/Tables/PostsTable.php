<?php

namespace App\Filament\Resources\Posts\Tables;

use App\Models\Post;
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

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                ImageColumn::make('cover')
                    ->state(fn (Post $record) => $record->mainImage())
                    ->imageSize(48)
                    ->square(),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('category')
                    ->formatStateUsing(fn (string $state) => config("blog.categories.{$state}", $state))
                    ->badge(),
                TextColumn::make('published_at')
                    ->label('Publish date')
                    ->date('j M Y')
                    ->sortable()
                    ->description(fn (Post $record) => $record->published_at?->isFuture() ? 'Scheduled' : null),
                ToggleColumn::make('is_published')
                    ->label('Published'),
            ])
            ->filters([
                SelectFilter::make('category')->options(config('blog.categories')),
                TernaryFilter::make('is_published')->label('Published'),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('View on site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Post $record) => route('blog.show', $record->slug))
                    ->openUrlInNewTab()
                    ->visible(fn (Post $record) => $record->is_published && $record->published_at?->isPast()),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
