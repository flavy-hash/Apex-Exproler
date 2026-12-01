<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ActivityForm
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
                            ->helperText('Used when visitors enquire about this activity.'),
                        Select::make('location')
                            ->options(config('activities.locations'))
                            ->required()
                            ->searchable(),
                        TextInput::make('duration')
                            ->required()
                            ->maxLength(40)
                            ->datalist(['2–3 hours', 'Half day', 'Full day', 'Early morning', 'Evening']),
                        TextInput::make('type')
                            ->maxLength(60)
                            ->datalist(['Wildlife', 'Nature', 'Culture', 'Culture & nature', 'Adventure', 'Relaxation', 'Beach']),
                        Textarea::make('summary')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Photo & visibility')
                    ->columnSpan(1)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Photo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('activities')
                            ->maxSize(4096),
                        TextInput::make('image_url')
                            ->label('…or photo link')
                            ->url()
                            ->helperText('Used only when no photo is uploaded.'),
                        Toggle::make('is_published')
                            ->label('Show on website')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ]),
            ]);
    }
}
