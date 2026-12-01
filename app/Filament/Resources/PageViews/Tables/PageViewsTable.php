<?php

namespace App\Filament\Resources\PageViews\Tables;

use App\Models\PageView;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PageViewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('viewed_at', 'desc')
            ->poll('30s')
            ->columns([
                TextColumn::make('viewed_at')
                    ->label('Time')
                    ->dateTime('j M Y, H:i')
                    ->sortable(),
                TextColumn::make('page_type')
                    ->label('Page')
                    ->formatStateUsing(fn (string $state) => PageView::PAGE_TYPES[$state] ?? $state)
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'tour' => 'success',
                        'contact' => 'warning',
                        'stay', 'blog_post' => 'info',
                        default => 'gray',
                    })
                    ->description(fn (PageView $record) => $record->path)
                    ->searchable(['path', 'subject']),
                TextColumn::make('subject')
                    ->label('Tour / item viewed')
                    ->placeholder('-')
                    ->limit(38)
                    ->tooltip(fn (PageView $record) => $record->subject),
                TextColumn::make('device')
                    ->badge()
                    ->color('gray')
                    ->icon(fn (string $state) => match ($state) {
                        'mobile' => 'heroicon-o-device-phone-mobile',
                        'tablet' => 'heroicon-o-device-tablet',
                        default => 'heroicon-o-computer-desktop',
                    }),
                TextColumn::make('country_code')
                    ->label('Country')
                    ->formatStateUsing(fn (?string $state) => $state ? $state.'  '.PageView::countryName($state) : 'Unknown')
                    ->placeholder('Unknown')
                    ->sortable(),
                TextColumn::make('source')
                    ->label('Came from')
                    ->formatStateUsing(fn (string $state) => PageView::sourceLabel($state))
                    ->color(fn (string $state) => $state === 'direct' ? 'gray' : null)
                    ->weight(fn (string $state) => $state === 'direct' ? null : 'semibold')
                    ->description(fn (PageView $record) => $record->utm_campaign ? 'Campaign: '.$record->utm_campaign : ($record->source === 'other' ? $record->referrer_host : null))
                    ->sortable(),
                TextColumn::make('browser')
                    ->description(fn (PageView $record) => $record->os)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_entry')
                    ->label('First page')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('visitor_id')
                    ->label('Visitor')
                    ->fontFamily('mono')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('viewed_at')
                    ->label('Date')
                    ->form([
                        DatePicker::make('from')->label('From'),
                        DatePicker::make('until')->label('Until'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $date) => $q->whereDate('viewed_at', '>=', $date))
                        ->when($data['until'] ?? null, fn ($q, $date) => $q->whereDate('viewed_at', '<=', $date)))
                    ->indicateUsing(fn (array $data) => array_filter([
                        ($data['from'] ?? null) ? 'From '.$data['from'] : null,
                        ($data['until'] ?? null) ? 'Until '.$data['until'] : null,
                    ])),
                SelectFilter::make('source')
                    ->label('Came from')
                    ->multiple()
                    ->options(fn () => PageView::sourceOptions()),
                SelectFilter::make('page_type')
                    ->label('Page')
                    ->multiple()
                    ->options(PageView::PAGE_TYPES),
                SelectFilter::make('device')
                    ->options(PageView::DEVICES),
                SelectFilter::make('country_code')
                    ->label('Country')
                    ->searchable()
                    ->options(fn () => PageView::query()
                        ->whereNotNull('country_code')
                        ->distinct()
                        ->orderBy('country_code')
                        ->pluck('country_code')
                        ->mapWithKeys(fn ($code) => [$code => PageView::countryName($code)])
                        ->all()),
                TernaryFilter::make('is_entry')
                    ->label('First page of visit'),
            ])
            ->recordActions([])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
