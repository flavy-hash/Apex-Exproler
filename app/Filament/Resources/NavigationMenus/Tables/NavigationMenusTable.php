<?php

namespace App\Filament\Resources\NavigationMenus\Tables;

use App\Models\NavigationMenu;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class NavigationMenusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->paginated(false)
            ->description('The dropdown menus in the website header, in order. Drag rows to reorder.')
            ->columns([
                ImageColumn::make('photo')
                    ->state(fn (NavigationMenu $record) => $record->mainImage('preview_image', 'preview_image_url'))
                    ->imageSize(48)
                    ->square(),
                TextColumn::make('label')
                    ->label('Menu')
                    ->weight('semibold')
                    ->description(fn (NavigationMenu $record) => $record->preview_title),
                TextColumn::make('links_list')
                    ->label('Links')
                    ->state(fn (NavigationMenu $record) => $record->links->pluck('label')->implode(' · '))
                    ->wrap()
                    ->color('gray'),
                ToggleColumn::make('is_visible')
                    ->label('Visible'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
