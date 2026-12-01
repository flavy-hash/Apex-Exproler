<?php

namespace App\Filament\Resources\Quotes\Schemas;

use App\Models\Quote;
use App\Models\Tour;
use App\Models\TripRequest;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;

class QuoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Guest')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Select::make('trip_request_id')
                            ->label('From inquiry (optional)')
                            ->relationship('tripRequest', 'name', fn ($query) => $query->latest())
                            ->getOptionLabelFromRecordUsing(fn (TripRequest $r) => "{$r->name} · {$r->email} · ".$r->created_at->format('j M Y'))
                            ->searchable(['name', 'email'])
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get) {
                                if ($state && ($request = TripRequest::find($state))) {
                                    foreach (self::stateFromInquiry($request) as $key => $value) {
                                        $set($key, $value);
                                    }
                                    self::applyTour($get('tour_id'), $set, $get);
                                }
                            })
                            ->helperText('Fills in the guest and trip details from the request.')
                            ->columnSpanFull(),
                        TextInput::make('guest_name')->label('Name')->required()->maxLength(255),
                        TextInput::make('guest_email')->label('Email')->email()->required()->maxLength(255),
                        TextInput::make('guest_phone')->label('Phone / WhatsApp')->tel()->maxLength(40),
                        TextInput::make('guest_country')->label('Country')->maxLength(80),
                    ]),

                Section::make('Status')
                    ->columnSpan(1)
                    ->schema([
                        Select::make('status')
                            ->options(Quote::STATUSES)
                            ->default('draft')
                            ->required(),
                        DatePicker::make('valid_until')
                            ->default(now()->addDays(config('quotes.valid_days'))),
                        Textarea::make('internal_notes')
                            ->label('Internal notes')
                            ->rows(4)
                            ->helperText('Not shown on the quote.'),
                    ]),

                Section::make('Trip')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Select::make('tour_id')
                            ->label('Tour package (optional)')
                            ->relationship('tour', 'title')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (?string $state, Set $set, Get $get) => self::applyTour($state, $set, $get, overwrite: true))
                            ->helperText('Adds the itinerary to the PDF and fills in the title, end date, included lists and a price line.')
                            ->columnSpanFull(),
                        TextInput::make('title')
                            ->label('Trip title on the quote')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        DatePicker::make('start_date')
                            ->label('Arrival')
                            ->live()
                            ->afterStateUpdated(fn (Set $set, Get $get) => self::applyEndDate($set, $get)),
                        DatePicker::make('end_date')
                            ->label('Departure')
                            ->afterOrEqual('start_date'),
                        TextInput::make('adults')->numeric()->minValue(1)->maxValue(99)->default(2)->required(),
                        TextInput::make('children')->numeric()->minValue(0)->maxValue(99)->default(0)->required(),
                    ]),

                Section::make('Price')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('items')
                            ->label('Price lines')
                            ->schema([
                                TextInput::make('description')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(3),
                                TextInput::make('quantity')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(1)
                                    ->required()
                                    ->live(onBlur: true),
                                TextInput::make('unit_price')
                                    ->label('Unit price')
                                    ->numeric()
                                    ->minValue(0)
                                    ->required()
                                    ->live(onBlur: true),
                            ])
                            ->columns(5)
                            ->defaultItems(1)
                            ->reorderable()
                            ->cloneable()
                            ->addActionLabel('Add a price line')
                            ->live(),
                        Grid::make(4)->schema([
                            Select::make('currency')
                                ->options(['USD' => 'USD ($)', 'EUR' => 'EUR (€)', 'GBP' => 'GBP (£)', 'TZS' => 'TZS'])
                                ->default(config('quotes.currency'))
                                ->required()
                                ->live(),
                            TextInput::make('discount')
                                ->numeric()
                                ->minValue(0)
                                ->default(0)
                                ->live(onBlur: true),
                            TextInput::make('deposit_percent')
                                ->label('Deposit %')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->default(config('quotes.deposit_percent'))
                                ->suffix('%')
                                ->live(onBlur: true),
                            Text::make(fn (Get $get) => self::totalsSummary($get))
                                ->weight('bold'),
                        ]),
                    ]),

                Section::make('Message & terms')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Textarea::make('intro')
                            ->label('Message to the guest')
                            ->rows(4)
                            ->placeholder('Thank you for your request. Here is your personal quote for…')
                            ->columnSpanFull(),
                        TagsInput::make('included')
                            ->label("What's included")
                            ->placeholder('Add an item and press Enter'),
                        TagsInput::make('excluded')
                            ->label('Not included')
                            ->placeholder('Add an item and press Enter'),
                        Textarea::make('terms')
                            ->rows(5)
                            ->default(config('quotes.default_terms'))
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    /** Form values taken from a trip request. */
    public static function stateFromInquiry(TripRequest $request): array
    {
        $tour = $request->tour_slug ? Tour::where('slug', $request->tour_slug)->first() : null;

        $start = null;
        if ($request->travel_date && preg_match('/^\d{4}-\d{2}(-\d{2})?$/', $request->travel_date)) {
            $start = Carbon::parse(strlen($request->travel_date) === 7 ? $request->travel_date.'-01' : $request->travel_date)->toDateString();
        }

        return [
            'trip_request_id' => $request->id,
            'guest_name' => $request->name,
            'guest_email' => $request->email,
            'guest_phone' => $request->phone,
            'guest_country' => $request->country,
            'adults' => max(1, (int) $request->adults),
            'children' => (int) $request->children,
            'start_date' => $start,
            'tour_id' => $tour?->id,
            'title' => $tour?->title ?? ($request->interest ? $request->interest.' trip' : 'Tanzania trip'),
        ];
    }

    /** Fill trip fields from the chosen tour. Without $overwrite, only empty fields are filled. */
    public static function applyTour(?string $tourId, Set $set, Get $get, bool $overwrite = false): void
    {
        $tour = $tourId ? Tour::find($tourId) : null;
        if (! $tour) {
            return;
        }

        $fill = function (string $key, mixed $value) use ($set, $get, $overwrite) {
            if ($overwrite || blank($get($key))) {
                $set($key, $value);
            }
        };

        $fill('title', $tour->title);
        $fill('included', $tour->includedList());
        $fill('excluded', $tour->excludedList());

        $items = collect($get('items') ?? [])->filter(fn ($item) => filled($item['description'] ?? null));
        if ($overwrite || $items->isEmpty()) {
            $adults = max(1, (int) $get('adults'));
            $set('items', [
                ['description' => "{$tour->title} ({$tour->days} days), private tour, per adult", 'quantity' => $adults, 'unit_price' => $tour->price],
            ]);
        }

        self::applyEndDate($set, $get, $tour);
    }

    /** End date = arrival + tour length − 1, when a tour and arrival date are set. */
    public static function applyEndDate(Set $set, Get $get, ?Tour $tour = null): void
    {
        $tour ??= $get('tour_id') ? Tour::find($get('tour_id')) : null;
        if ($tour && $get('start_date')) {
            $set('end_date', Carbon::parse($get('start_date'))->addDays(max(0, $tour->days - 1))->toDateString());
        }
    }

    private static function totalsSummary(Get $get): string
    {
        $quote = new Quote([
            'items' => array_values($get('items') ?? []),
            'discount' => (float) $get('discount'),
            'deposit_percent' => (int) $get('deposit_percent'),
            'currency' => $get('currency') ?: 'USD',
        ]);

        return 'Total '.$quote->money($quote->total()).'  ·  Deposit '.$quote->money($quote->deposit()).'  ·  Balance '.$quote->money($quote->total() - $quote->deposit());
    }
}
