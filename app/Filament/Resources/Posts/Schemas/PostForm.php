<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Section::make('Article')
                    ->columnSpan(2)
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
                            ->helperText('Used in the web address: /blog/your-slug'),
                        Textarea::make('excerpt')
                            ->rows(2)
                            ->helperText('One or two sentences for the article card and the intro. Leave empty to use the start of the article.'),
                        MarkdownEditor::make('body')
                            ->label('Article')
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('blog')
                            ->helperText('Use the toolbar for headings, lists, bold text and links.'),
                    ]),

                Section::make('Publishing')
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),
                        DateTimePicker::make('published_at')
                            ->label('Publish date')
                            ->default(now())
                            ->required()
                            ->helperText('A future date keeps the post hidden until then.'),
                        Select::make('category')
                            ->options(config('blog.categories'))
                            ->required(),
                        TextInput::make('author')
                            ->maxLength(255)
                            ->placeholder(config('blog.author')),
                        FileUpload::make('image')
                            ->label('Cover photo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('blog')
                            ->maxSize(4096),
                        TextInput::make('image_url')
                            ->label('…or cover photo link')
                            ->url()
                            ->helperText('Used only when no photo is uploaded.'),
                    ]),
            ]);
    }
}
