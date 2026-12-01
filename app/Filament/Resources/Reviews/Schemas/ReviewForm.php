<?php

namespace App\Filament\Resources\Reviews\Schemas;

use App\Models\Review;
use App\Models\Tour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Review')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Guest name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('country')
                            ->maxLength(80),
                        Select::make('rating')
                            ->options([5 => '★★★★★ (5)', 4 => '★★★★ (4)', 3 => '★★★ (3)', 2 => '★★ (2)', 1 => '★ (1)'])
                            ->default(5)
                            ->required(),
                        TextInput::make('travel_date')
                            ->label('When they travelled')
                            ->maxLength(40)
                            ->placeholder('e.g. Oct 2026'),
                        TextInput::make('trip')
                            ->label('Trip')
                            ->maxLength(255)
                            ->datalist(fn () => Tour::orderBy('title')->pluck('title')->all())
                            ->helperText('Shown in orange at the bottom of the card.'),
                        Select::make('source')
                            ->options(Review::SOURCES)
                            ->default('website'),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('e.g. Every one of us made the summit'),
                        Textarea::make('text')
                            ->label('Review text')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),

                Section::make('Display')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Show on home & about pages')
                            ->default(true)
                            ->helperText('The first 3 featured reviews (by sort order) are shown.'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        FileUpload::make('photos')
                            ->label('Trip photos (up to 2)')
                            ->image()
                            ->multiple()
                            ->maxFiles(2)
                            ->reorderable()
                            ->disk('public')
                            ->directory('reviews')
                            ->maxSize(4096),
                        TagsInput::make('photo_urls')
                            ->label('…or photo links')
                            ->placeholder('Paste a link and press Enter'),
                    ]),
            ]);
    }
}
