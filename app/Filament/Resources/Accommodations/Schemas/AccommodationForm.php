<?php

namespace App\Filament\Resources\Accommodations\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AccommodationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Details')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set) {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug((string) $state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Used in the web address: /accommodations/your-slug'),
                        Select::make('location')
                            ->options(config('accommodations.locations'))
                            ->required()
                            ->searchable(),
                        Select::make('level')
                            ->label('Comfort level')
                            ->options(config('accommodations.levels'))
                            ->required(),
                        TextInput::make('type')
                            ->required()
                            ->maxLength(60)
                            ->datalist(['Lodge', 'Tented camp', 'Seasonal camp', 'Farm lodge', 'Hotel', 'Beach resort', 'Beach hotel', 'Beach bungalows'])
                            ->helperText('e.g. Lodge, Tented camp, Hotel'),
                        TextInput::make('best_for')
                            ->maxLength(255)
                            ->placeholder('e.g. Big cats and year-round game drives'),
                        Textarea::make('summary')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull()
                            ->helperText('One or two sentences shown on the card.'),
                    ]),

                Section::make('Visibility')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Show on website')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Lower numbers appear first. You can also drag rows in the list.'),
                        CheckboxList::make('parks')
                            ->label('Nearby parks')
                            ->options(config('tours.parks'))
                            ->helperText('Used to suggest tours that pass nearby.'),
                    ]),

                Section::make('Description')
                    ->columnSpan(2)
                    ->schema([
                        Textarea::make('description')
                            ->rows(8)
                            ->helperText('Separate paragraphs with a blank line.'),
                        TagsInput::make('amenities')
                            ->placeholder('Add an amenity and press Enter')
                            ->helperText('e.g. Swimming pool, Wi-Fi, All meals included'),
                    ]),

                Section::make('Photos')
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Main photo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('stays')
                            ->maxSize(4096),
                        TextInput::make('image_url')
                            ->label('…or main photo link')
                            ->url()
                            ->helperText('Used only when no photo is uploaded.'),
                        FileUpload::make('gallery')
                            ->label('Gallery photos')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('stays')
                            ->maxSize(4096),
                        TagsInput::make('gallery_urls')
                            ->label('…or gallery photo links')
                            ->placeholder('Paste a link and press Enter'),
                    ]),
            ]);
    }
}
