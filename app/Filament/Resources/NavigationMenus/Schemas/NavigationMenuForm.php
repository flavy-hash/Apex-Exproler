<?php

namespace App\Filament\Resources\NavigationMenus\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NavigationMenuForm
{
    /** Suggestions for link fields (any address can still be typed). */
    public const URL_SUGGESTIONS = [
        '/', '/tours', '/safaris', '/safaris?type=honeymoon', '/safaris?type=family', '/safaris?type=luxury',
        '/safaris?type=migration', '/tours?category=kilimanjaro', '/tours?category=zanzibar', '/tours?category=day-trip',
        '/accommodations', '/accommodations?location=serengeti', '/accommodations?location=ngorongoro',
        '/accommodations?location=karatu', '/accommodations?location=zanzibar',
        '/activities', '/activities?location=arusha', '/activities?location=materuni', '/activities?location=mto-wa-mbu',
        '/activities?location=zanzibar', '/blog', '/blog/category/safari', '/blog/category/climbing',
        '/blog/category/travel-tips', '/about-us', '/about-us#story', '/about-us#team', '/about-us#reviews',
        '/contact-us', '/contact-us#request',
    ];

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Menu')
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('label')
                            ->label('Menu name')
                            ->required()
                            ->maxLength(40)
                            ->helperText('Shown in the header, e.g. "Safari".'),
                        Toggle::make('is_visible')
                            ->label('Show in the header')
                            ->default(true),
                        TagsInput::make('match')
                            ->label('Highlight on these pages')
                            ->placeholder('e.g. tours* and press Enter')
                            ->helperText('The menu name is underlined on pages whose address matches. Use * as a wildcard: "blog*" covers every blog page.'),
                    ]),

                Section::make('Default preview')
                    ->description('Shown on the right when the dropdown opens, and for links without their own preview.')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('preview_title')
                            ->label('Title')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('preview_cta')
                            ->label('Button text')
                            ->maxLength(40)
                            ->placeholder('Explore'),
                        Textarea::make('preview_text')
                            ->label('Text')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull(),
                        TextInput::make('preview_url')
                            ->label('Button link')
                            ->maxLength(255)
                            ->datalist(self::URL_SUGGESTIONS)
                            ->placeholder('/tours')
                            ->columnSpanFull(),
                        FileUpload::make('preview_image')
                            ->label('Photo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('navigation')
                            ->maxSize(4096),
                        TextInput::make('preview_image_url')
                            ->label('…or photo link')
                            ->url()
                            ->helperText('Used only when no photo is uploaded.'),
                    ]),

                Section::make('Links')
                    ->description('Drag to reorder. Each link can have its own hover preview; leave those fields empty to use the default preview.')
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('links')
                            ->hiddenLabel()
                            ->relationship()
                            ->orderColumn('sort_order')
                            ->collapsible()
                            ->collapsed()
                            ->cloneable()
                            ->addActionLabel('Add a link')
                            ->itemLabel(fn (array $state): string => ($state['label'] ?? 'New link').(empty($state['is_visible']) ? ' (hidden)' : ''))
                            ->schema([
                                Grid::make(3)->schema([
                                    TextInput::make('label')
                                        ->required()
                                        ->maxLength(60),
                                    TextInput::make('url')
                                        ->label('Link')
                                        ->required()
                                        ->maxLength(255)
                                        ->datalist(self::URL_SUGGESTIONS)
                                        ->helperText('A page on this site (e.g. /tours) or a full web address.'),
                                    Toggle::make('is_visible')
                                        ->label('Visible')
                                        ->default(true)
                                        ->inline(false),
                                ]),
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Preview title')
                                        ->maxLength(120),
                                    TextInput::make('cta')
                                        ->label('Preview button text')
                                        ->maxLength(40),
                                    Textarea::make('text')
                                        ->label('Preview text')
                                        ->rows(2)
                                        ->maxLength(300)
                                        ->columnSpanFull(),
                                    FileUpload::make('image')
                                        ->label('Preview photo')
                                        ->image()
                                        ->disk('public')
                                        ->directory('navigation')
                                        ->maxSize(4096),
                                    TextInput::make('image_url')
                                        ->label('…or preview photo link')
                                        ->url(),
                                ]),
                            ]),
                    ]),
            ]);
    }
}
