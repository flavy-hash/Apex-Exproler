<?php

namespace App\Filament\Resources\Tours\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TourForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Tour')
                ->columnSpanFull()
                ->persistTabInQueryString()
                ->tabs([
                    self::overviewTab(),
                    self::itineraryTab(),
                    self::includedTab(),
                    self::publishingTab(),
                ]),
        ]);
    }

    private static function overviewTab(): Tab
    {
        return Tab::make('Overview')
            ->icon('heroicon-o-document-text')
            ->columns(2)
            ->schema([
                TextInput::make('title')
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
                    ->helperText('Used in the web address: /tours/your-slug'),

                CheckboxList::make('categories')
                    ->label('Package type')
                    ->options(config('tours.categories'))
                    ->required()
                    ->columns(2)
                    ->helperText('Safari, Kilimanjaro, Zanzibar or Day trip. A combo trip can be in several. The first one picks the default "Included" list.'),
                CheckboxList::make('styles')
                    ->label('Trip style')
                    ->options(config('tours.styles'))
                    ->columns(2),

                TextInput::make('location')
                    ->label('Route')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Tarangire · Serengeti · Ngorongoro'),
                Grid::make(3)->schema([
                    TextInput::make('days')
                        ->label('Days')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(60)
                        ->required(),
                    TextInput::make('price')
                        ->label('From price (pp)')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('$')
                        ->required(),
                    TextInput::make('rating')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(5)
                        ->step(0.1)
                        ->default(5),
                ]),

                Textarea::make('summary')
                    ->required()
                    ->rows(2)
                    ->columnSpanFull()
                    ->helperText('One sentence for the tour card and the page intro.'),
                Textarea::make('overview')
                    ->label('Package overview')
                    ->rows(4)
                    ->columnSpanFull(),
                TagsInput::make('highlights')
                    ->placeholder('Add a highlight and press Enter')
                    ->columnSpanFull(),
                TextInput::make('start_point')
                    ->label('Starts')
                    ->placeholder('e.g. Kilimanjaro Airport'),
                TextInput::make('end_point')
                    ->label('Ends')
                    ->placeholder('e.g. Arusha'),
                CheckboxList::make('parks')
                    ->label('Destinations visited')
                    ->options(config('tours.parks'))
                    ->columns(4)
                    ->columnSpanFull()
                    ->helperText('Used by the destination filter and to link tours with nearby stays.'),
            ]);
    }

    private static function itineraryTab(): Tab
    {
        return Tab::make('Itinerary')
            ->icon('heroicon-o-map')
            ->schema([
                Repeater::make('itinerary')
                    ->hiddenLabel()
                    ->relationship()
                    ->orderColumn('sort_order')
                    ->collapsible()
                    ->cloneable()
                    ->addActionLabel('Add a day')
                    ->itemLabel(fn (array $state): string => trim(($state['day_label'] ?? 'Day').' · '.($state['title'] ?? ''), ' ·'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('day_label')
                                ->label('Day')
                                ->required()
                                ->maxLength(30)
                                ->placeholder('Day 1 or Day 2–3'),
                            TextInput::make('title')
                                ->required()
                                ->maxLength(255)
                                ->columnSpan(2),
                        ]),
                        Textarea::make('description')
                            ->label('What happens')
                            ->required()
                            ->rows(3),
                        Grid::make(3)->schema([
                            TextInput::make('place')
                                ->label('Place (map label)')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('lat')
                                ->label('Latitude')
                                ->numeric()
                                ->minValue(-90)
                                ->maxValue(90)
                                ->helperText('e.g. -3.3869'),
                            TextInput::make('lng')
                                ->label('Longitude')
                                ->numeric()
                                ->minValue(-180)
                                ->maxValue(180)
                                ->helperText('e.g. 36.6830'),
                        ]),
                        Grid::make(3)->schema([
                            Select::make('accommodation_id')
                                ->label('Overnight stay')
                                ->relationship('accommodation', 'name')
                                ->searchable()
                                ->preload()
                                ->live()
                                ->helperText('Pick from your Accommodations…'),
                            TextInput::make('stay_text')
                                ->label('…or type a stay')
                                ->maxLength(255)
                                ->placeholder('e.g. Barranco Camp (tents)')
                                ->disabled(fn (Get $get) => filled($get('accommodation_id'))),
                            TextInput::make('meals')
                                ->maxLength(255)
                                ->datalist(['Breakfast', 'Breakfast, lunch', 'Breakfast, lunch, dinner', 'Lunch, dinner', 'Dinner', 'Lunch']),
                        ]),
                        Grid::make(2)->schema([
                            FileUpload::make('image')
                                ->label('Photo')
                                ->image()
                                ->disk('public')
                                ->directory('tours/days')
                                ->maxSize(4096),
                            TextInput::make('image_url')
                                ->label('…or photo link')
                                ->url(),
                        ]),
                    ]),
                Section::make('Map coordinates')
                    ->collapsed()
                    ->schema([
                        Text::make('To find a place\'s coordinates, right-click it in Google Maps or OpenStreetMap: the first number is the latitude, the second the longitude. Days without coordinates are left off the map. Consecutive days at the same place become one map stop, e.g. "Day 2–3".'),
                    ]),
            ]);
    }

    private static function includedTab(): Tab
    {
        return Tab::make('Included')
            ->icon('heroicon-o-check-circle')
            ->schema([
                TagsInput::make('included')
                    ->label("What's included")
                    ->placeholder('Add an item and press Enter')
                    ->helperText('Leave empty to use the standard list for the package type (set in config/itineraries.php).'),
                TagsInput::make('excluded')
                    ->label('Not included')
                    ->placeholder('Add an item and press Enter')
                    ->helperText('Leave empty to use the standard list for the package type.'),
            ]);
    }

    private static function publishingTab(): Tab
    {
        return Tab::make('Photo & publishing')
            ->icon('heroicon-o-photo')
            ->columns(2)
            ->schema([
                FileUpload::make('image')
                    ->label('Main photo')
                    ->image()
                    ->imageEditor()
                    ->disk('public')
                    ->directory('tours')
                    ->maxSize(4096),
                TextInput::make('image_url')
                    ->label('…or main photo link')
                    ->url()
                    ->helperText('Used only when no photo is uploaded.'),
                Toggle::make('is_published')
                    ->label('Show on website')
                    ->default(true),
                Toggle::make('is_featured')
                    ->label('Featured on home page')
                    ->helperText('Shown in the "Must-do Tanzania tours" slider.'),
                TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->helperText('Lower numbers appear first ("Most popular" order).'),
            ]);
    }
}
