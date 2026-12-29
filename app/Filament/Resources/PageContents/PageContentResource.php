<?php

namespace App\Filament\Resources\PageContents;

use App\Filament\Fields\TextEditor;
use App\Filament\Resources\PageContents\Pages\EditPageContent;
use App\Models\PageContent;
use BackedEnum;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PageContentResource extends Resource
{
    private const string EMPHASIS_HINT = 'Put *asterisks* around the words to show in vermilion italics.';

    protected static ?string $model = PageContent::class;

    protected static ?string $slug = 'page-text';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static \UnitEnum|string|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Page text';

    protected static ?string $pluralModelLabel = 'Page text';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Hero')->schema([
                    TextInput::make('hero_headline')
                        ->label('Headline')
                        ->helperText(self::EMPHASIS_HINT)
                        ->required()
                        ->maxLength(255),
                    Textarea::make('hero_subhead')
                        ->label('Subhead')
                        ->rows(3)
                        ->maxLength(1000),
                ]),
                Section::make('About')->schema([
                    TextInput::make('about_heading')
                        ->label('Heading')
                        ->helperText(self::EMPHASIS_HINT)
                        ->required()
                        ->maxLength(255),
                    TextEditor::make('about_text')->label('Text'),
                    Repeater::make('stack_groups')
                        ->label('Stack list')
                        ->schema([
                            TextInput::make('label')->required()->maxLength(255),
                            TagsInput::make('items')->required()->reorderable(),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->reorderable()
                        ->addActionLabel('Add group'),
                ]),
                Section::make('Projects')
                    ->description('The project cards are edited on the Projects screen.')
                    ->schema([
                        TextInput::make('projects_heading')
                            ->label('Heading')
                            ->helperText(self::EMPHASIS_HINT)
                            ->required()
                            ->maxLength(255),
                    ]),
                Section::make('Contact')->schema([
                    TextInput::make('contact_heading')
                        ->label('Heading')
                        ->helperText(self::EMPHASIS_HINT)
                        ->required()
                        ->maxLength(255),
                    TextEditor::make('contact_text')->label('Text'),
                    TextInput::make('email')->required()->email()->maxLength(255),
                    TextInput::make('github_url')->label('GitHub URL')->url()->maxLength(255),
                    TextInput::make('linkedin_url')->label('LinkedIn URL')->url()->maxLength(255),
                ]),
                Section::make('Name and search results')->schema([
                    TextInput::make('name')
                        ->helperText('Shown in the top nav and footer.')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('meta_title')
                        ->label('Browser title')
                        ->required()
                        ->maxLength(255),
                    Textarea::make('meta_description')
                        ->label('Search description')
                        ->rows(2)
                        ->maxLength(500),
                ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => EditPageContent::route('/'),
        ];
    }
}
