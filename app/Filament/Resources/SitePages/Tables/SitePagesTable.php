<?php

namespace App\Filament\Resources\SitePages\Tables;

use App\Models\SitePage;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SitePagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->paginated(false)
            ->columns([
                ImageColumn::make('hero_image')
                    ->label('Hero')
                    ->state(function (SitePage $record) {
                        $hero = SitePage::content($record->key)['hero'] ?? [];

                        return $hero['image'] ?? $hero['poster'] ?? null;
                    })
                    ->imageWidth(96)
                    ->imageHeight(54),
                TextColumn::make('name')
                    ->label('Page')
                    ->weight('bold')
                    ->description(fn (SitePage $record) => parse_url($record->url(), PHP_URL_PATH) ?: '/'),
                TextColumn::make('hero_title')
                    ->label('Hero title')
                    ->state(fn (SitePage $record) => SitePage::content($record->key)['hero']['title'] ?? null)
                    ->wrap()
                    ->limit(70),
                TextColumn::make('updated_at')
                    ->label('Last edited')
                    ->state(fn (SitePage $record) => $record->content ? $record->updated_at : null)
                    ->since()
                    ->placeholder('Not edited yet'),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View page')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (SitePage $record) => $record->url())
                    ->openUrlInNewTab(),
                EditAction::make(),
            ]);
    }
}
