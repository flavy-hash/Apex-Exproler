<?php

namespace App\Filament\Resources\SitePages\Schemas;

use App\Models\SitePage;
use App\Models\Tour;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

/**
 * One tab per section of the page. Field names follow config/{key}.php, so
 * whatever is saved here replaces that default on the website.
 */
class SitePageForm
{
    /** Icons available in the site's <x-icon> component that suit content. */
    private const ICONS = [
        'pin' => 'Map pin', 'users' => 'People', 'route' => 'Route', 'compass' => 'Compass',
        'shield' => 'Shield', 'leaf' => 'Leaf', 'star' => 'Star', 'clock' => 'Clock',
        'check' => 'Check mark', 'calendar' => 'Calendar', 'home' => 'House', 'phone' => 'Phone',
        'mail' => 'Envelope', 'chat' => 'Chat',
    ];

    private const BRAND_HINT = 'Write :brand where the company name should appear.';

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components(fn (?SitePage $record) => [
                Tabs::make('Page')
                    ->statePath('content')
                    ->persistTabInQueryString()
                    ->tabs(match ($record?->key) {
                        'home' => self::home(),
                        'about' => self::about(),
                        'tours' => self::tours(),
                        'accommodations', 'activities' => [self::hero(), self::intro()],
                        'blog' => [self::hero(), self::intro(withText: false)],
                        'contact' => self::contact(),
                        default => [self::hero()],
                    }),
            ]);
    }

    // ---------------------------------------------------------------- pages

    private static function home(): array
    {
        return [
            Tab::make('Hero')->icon('heroicon-o-film')->schema([
                TextInput::make('hero.eyebrow')->label('Small line above the title')->maxLength(120),
                Textarea::make('hero.title')->label('Title')->required()->rows(2)->maxLength(160),
                Grid::make(2)->schema([
                    Fieldset::make('Main button')->columns(1)->schema(self::button('hero.primary')),
                    Fieldset::make('Second button')->columns(1)->schema(self::button('hero.secondary')),
                ]),
                Grid::make(2)->schema([
                    Fieldset::make('Background video')->columns(1)->schema([
                        FileUpload::make('hero.video_upload')
                            ->label('Upload a video')
                            ->disk('public')
                            ->directory('pages')
                            ->acceptedFileTypes(['video/mp4', 'video/webm'])
                            ->maxSize(61440)
                            ->helperText('MP4 or WebM, up to 60 MB. Short (10–30 s), muted, landscape and under 10 MB loads best.'),
                        TextInput::make('hero.video')
                            ->label('…or video link')
                            ->helperText('Used when no video is uploaded.'),
                    ]),
                    Fieldset::make('Poster photo')->columns(1)->schema([
                        ...self::image('hero.poster', 'Upload a photo', 'Shown while the video loads, and instead of it for visitors who turn off animations.'),
                    ]),
                ]),
            ]),

            Tab::make('Ticker')->icon('heroicon-o-arrows-right-left')->schema([
                TagsInput::make('ticker')
                    ->label('Scrolling words under the hero')
                    ->placeholder('Add a phrase and press Enter')
                    ->reorderable(),
            ]),

            Tab::make('About')->icon('heroicon-o-building-office')->schema([
                ...self::heading('about'),
                Repeater::make('about.paragraphs')
                    ->label('Paragraphs')
                    ->simple(Textarea::make('text')->rows(4)->required())
                    ->helperText(self::BRAND_HINT)
                    ->addActionLabel('Add paragraph'),
                TagsInput::make('about.highlights')->label('Highlights (ticks under the text)')->reorderable(),
                Grid::make(2)->schema([
                    TextInput::make('about.cta')->label('Button text'),
                    TextInput::make('about.url')->label('Button link'),
                ]),
                ...self::image('about.image', 'Photo'),
                TextInput::make('about.image_alt')->label('Photo description (for screen readers)'),
            ]),

            Tab::make('Popular tours')->icon('heroicon-o-map')->schema([
                ...self::heading('tours'),
                Textarea::make('tours.text')->label('Text')->rows(2),
                self::note('The tours shown here are the ones marked "Featured on home page" in Tour packages.'),
            ]),

            Tab::make('Numbers band')->icon('heroicon-o-chart-bar')->schema([
                TextInput::make('stats.title')->label('Title'),
                Repeater::make('stats.items')
                    ->label('Numbers')
                    ->schema([
                        TextInput::make('value')->required()->maxLength(10)->placeholder('4.9★'),
                        TextInput::make('label')->required()->placeholder('Average guest rating'),
                    ])
                    ->columns(2)
                    ->maxItems(4)
                    ->reorderable(),
                ...self::image('stats.image', 'Background photo'),
            ]),

            Tab::make('Signature trip')->icon('heroicon-o-star')->schema([
                Select::make('featured.slug')
                    ->label('Tour')
                    ->options(fn () => Tour::orderBy('title')->pluck('title', 'slug'))
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(function (?string $state, Set $set) {
                        if ($tour = Tour::firstWhere('slug', $state)) {
                            $set('featured.url', '/tours/'.$tour->slug);
                            $set('featured.days', $tour->days);
                            $set('featured.price', $tour->price);
                        }
                    })
                    ->helperText('"Book this trip" and "See full itinerary" go to this tour. Picking one fills in its length, price and link.'),
                ...self::heading('featured'),
                TextInput::make('featured.subtitle')->label('Handwritten words after the title'),
                Textarea::make('featured.text')->label('Text')->rows(2),
                Grid::make(3)->schema([
                    TextInput::make('featured.days')->label('Days')->numeric()->minValue(1),
                    TextInput::make('featured.price')->label('Price from (USD)')->numeric()->minValue(0),
                    TextInput::make('featured.url')->label('"See full itinerary" link'),
                ]),
                Repeater::make('featured.itinerary')
                    ->label('Route summary')
                    ->schema([
                        TextInput::make('day')->required()->placeholder('Day 3–4'),
                        TextInput::make('place')->required(),
                        TextInput::make('note'),
                    ])
                    ->columns(3)
                    ->reorderable(),
                ...self::image('featured.image', 'Photo'),
            ]),

            Tab::make('How it works')->icon('heroicon-o-list-bullet')->schema([
                ...self::heading('steps'),
                Repeater::make('steps.items')
                    ->label('Steps')
                    ->schema([
                        TextInput::make('title')->required(),
                        Textarea::make('text')->rows(2),
                        ...self::image('image', 'Photo'),
                    ])
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->collapsible()
                    ->reorderable(),
            ]),

            Tab::make('Why us')->icon('heroicon-o-check-badge')->schema([
                ...self::heading('why'),
                TagsInput::make('why.items')->label('Reasons')->reorderable(),
                ...self::image('why.image', 'Photo'),
            ]),

            Tab::make('Reviews')->icon('heroicon-o-chat-bubble-left-right')->schema([
                TextInput::make('reviews.eyebrow')->label('Small line above the title'),
                Grid::make(3)->schema([
                    TextInput::make('reviews.title.0')->label('Title: start')->required(),
                    TextInput::make('reviews.title.1')->label('Highlighted word')->required(),
                    TextInput::make('reviews.title.2')->label('Title: end')->required(),
                ]),
                self::note('The reviews themselves are managed in Reviews. The TripAdvisor and Google links are set in .env.'),
            ]),

            Tab::make('Destinations')->icon('heroicon-o-globe-europe-africa')->schema([
                ...self::heading('destinations'),
                Repeater::make('destinations.items')
                    ->label('Destinations')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('name')->required(),
                            TextInput::make('note')->placeholder('Great Migration · big cats'),
                            TextInput::make('url')->label('Link')->placeholder('/tours?park=serengeti'),
                        ]),
                        ...self::image('image', 'Photo'),
                    ])
                    ->itemLabel(fn (array $state) => $state['name'] ?? null)
                    ->collapsible()
                    ->reorderable(),
            ]),

            Tab::make('Plan your trip')->icon('heroicon-o-paper-airplane')->schema([
                Grid::make(2)->schema([
                    TextInput::make('request.greeting')->label('Handwritten greeting'),
                    TextInput::make('request.title')->label('Title'),
                ]),
                Textarea::make('request.text')->label('Text')->rows(2),
                ...self::image('request.image', 'Photo'),
            ]),

            Tab::make('Office')->icon('heroicon-o-map-pin')->schema([
                ...self::heading('visit'),
                TextInput::make('visit.address')->label('Address'),
                Grid::make(2)->schema([
                    TextInput::make('visit.lat')->label('Map latitude')->numeric(),
                    TextInput::make('visit.lng')->label('Map longitude')->numeric(),
                ]),
                Repeater::make('visit.hours')
                    ->label('Opening hours')
                    ->schema([
                        TextInput::make('day')->required(),
                        TextInput::make('time')->required(),
                    ])
                    ->columns(2)
                    ->reorderable(),
                self::note('Also shown on the Contact us page. Tip: find the coordinates by right-clicking the spot in Google Maps.'),
            ]),
        ];
    }

    private static function about(): array
    {
        return [
            self::hero(),

            Tab::make('Our story')->icon('heroicon-o-book-open')->schema([
                ...self::heading('story'),
                Repeater::make('story.paragraphs')
                    ->label('Paragraphs')
                    ->simple(Textarea::make('text')->rows(4)->required())
                    ->helperText(self::BRAND_HINT)
                    ->addActionLabel('Add paragraph'),
                Repeater::make('story.facts')
                    ->label('Quick facts')
                    ->schema([
                        Select::make('icon')->options(self::ICONS)->required(),
                        TextInput::make('label')->required(),
                    ])
                    ->columns(2)
                    ->reorderable(),
                Repeater::make('story.images')
                    ->label('Photos (one large, two small)')
                    ->schema([
                        ...self::image('src', 'Photo'),
                        TextInput::make('alt')->label('Photo description'),
                    ])
                    ->maxItems(3)
                    ->collapsible()
                    ->reorderable(),
            ]),

            Tab::make('Mission')->icon('heroicon-o-flag')->schema([
                TextInput::make('mission.eyebrow')->label('Small line above the quote'),
                Textarea::make('mission.quote')->label('Mission statement')->rows(3),
            ]),

            Tab::make('Values')->icon('heroicon-o-heart')->schema([
                ...self::heading('values'),
                Repeater::make('values.items')
                    ->label('Values')
                    ->schema([
                        Select::make('icon')->options(self::ICONS)->required(),
                        TextInput::make('title')->required(),
                        Textarea::make('text')->rows(2)->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->collapsible()
                    ->reorderable(),
            ]),

            Tab::make('Team')->icon('heroicon-o-user-group')->schema([
                ...self::heading('team'),
                Textarea::make('team.text')->label('Text')->rows(2),
                Repeater::make('team.members')
                    ->label('Team members')
                    ->schema([
                        TextInput::make('name')->required(),
                        TextInput::make('role')->required()->placeholder('Head guide'),
                        Textarea::make('bio')->rows(2)->columnSpanFull(),
                        FileUpload::make('photo_upload')
                            ->label('Photo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('pages/team')
                            ->maxSize(4096)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->itemLabel(fn (array $state) => $state['name'] ?? null)
                    ->collapsible()
                    ->reorderable()
                    ->addActionLabel('Add team member')
                    ->helperText('Optional. People added here appear as individual cards above the team photos.'),
                Repeater::make('team.roles')
                    ->label('Team photos')
                    ->schema([
                        TextInput::make('title')->required(),
                        Textarea::make('text')->rows(2),
                        ...self::image('image', 'Photo'),
                    ])
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->collapsible()
                    ->reorderable(),
            ]),

            Tab::make('Call to action')->icon('heroicon-o-megaphone')->schema([
                TextInput::make('cta.title')->label('Title'),
                Textarea::make('cta.text')->label('Text')->rows(2),
                Grid::make(2)->schema([
                    Fieldset::make('Main button')->columns(1)->schema(self::button('cta.primary')),
                    Fieldset::make('Second button')->columns(1)->schema(self::button('cta.secondary')),
                ]),
            ]),
        ];
    }

    private static function tours(): array
    {
        $categories = config('tours.categories');

        return [
            self::hero(note: 'When a category tab is chosen (e.g. Safaris), the title becomes the category name and the photo below is used.'),

            Tab::make('Category photos')->icon('heroicon-o-photo')->schema(
                collect($categories)->map(fn ($label, $key) => Fieldset::make($label)
                    ->columns(1)
                    ->schema(self::image("heroes.{$key}", 'Banner photo')))
                    ->values()
                    ->all()
            ),
        ];
    }

    private static function contact(): array
    {
        return [
            self::hero(note: 'When a guest arrives from a "Book" button, the title changes to "Book your trip".'),

            Tab::make('What happens next')->icon('heroicon-o-list-bullet')->schema([
                Repeater::make('next_steps')
                    ->label('Steps')
                    ->schema([
                        TextInput::make('title')->required(),
                        Textarea::make('text')->rows(2),
                    ])
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->reorderable(),
            ]),

            Tab::make('FAQs')->icon('heroicon-o-question-mark-circle')->schema([
                Repeater::make('faqs')
                    ->label('Questions')
                    ->schema([
                        TextInput::make('q')->label('Question')->required(),
                        Textarea::make('a')->label('Answer')->rows(3)->required(),
                    ])
                    ->itemLabel(fn (array $state) => $state['q'] ?? null)
                    ->collapsible()
                    ->reorderable(),
            ]),
        ];
    }

    // ------------------------------------------------------------- building blocks

    /** The banner at the top of an inner page. */
    private static function hero(?string $note = null): Tab
    {
        return Tab::make('Hero')->icon('heroicon-o-photo')->schema(array_filter([
            TextInput::make('hero.title')->label('Title')->required()->maxLength(120),
            Textarea::make('hero.subtitle')->label('Text under the title')->rows(2)->maxLength(300),
            ...self::image('hero.image', 'Background photo', 'A wide landscape photo, at least 1920 px wide.'),
            $note ? self::note($note) : null,
        ]));
    }

    /** The heading above the list on accommodations, activities and blog. */
    private static function intro(bool $withText = true): Tab
    {
        return Tab::make('Intro')->icon('heroicon-o-bars-3-bottom-left')->schema(array_filter([
            ...self::heading('intro'),
            $withText ? Textarea::make('intro.text')->label('Text')->rows(3) : null,
        ]));
    }

    private static function heading(string $section): array
    {
        return [
            Grid::make(2)->schema([
                TextInput::make("{$section}.eyebrow")->label('Small line above the title'),
                TextInput::make("{$section}.title")->label('Title'),
            ]),
        ];
    }

    private static function button(string $path): array
    {
        return [
            TextInput::make("{$path}.label")->label('Text'),
            TextInput::make("{$path}.url")->label('Link')->placeholder('/contact-us'),
        ];
    }

    /** An upload, with a link as fallback. The upload is saved as "{$name}_upload". */
    private static function image(string $name, string $label, ?string $help = null): array
    {
        return [
            FileUpload::make("{$name}_upload")
                ->label($label)
                ->image()
                ->imageEditor()
                ->disk('public')
                ->directory('pages')
                ->maxSize(5120)
                ->helperText($help),
            TextInput::make($name)
                ->label('…or photo link')
                ->helperText('Used when no photo is uploaded.'),
        ];
    }

    private static function note(string $text): \Filament\Schemas\Components\Text
    {
        return \Filament\Schemas\Components\Text::make($text)->color('gray');
    }
}
