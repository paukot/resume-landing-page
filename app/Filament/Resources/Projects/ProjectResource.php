<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Fields\TextEditor;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Project;
use App\Services\ImageOptimizer;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Http\UploadedFile;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $slug = 'projects';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static \UnitEnum|string|null $navigationGroup = 'Content';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Toggle::make('is_published')
                    ->label('Show on the page')
                    ->default(true)
                    ->columnSpanFull(),
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('slug')
                    ->label('Page address')
                    ->prefix('/projects/')
                    ->helperText('Leave empty to make it from the title. Changing it breaks links people already shared.')
                    ->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                    ->validationMessages(['regex' => 'Use only small letters, numbers and single hyphens.'])
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Repeater::make('images')
                    ->helperText('The first image is also shown on the project card.')
                    ->schema([
                        FileUpload::make('path')
                            ->label('Image')
                            ->image()
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->disk('public')
                            ->directory('projects/images')
                            ->visibility('public')
                            ->maxSize(8192)
                            ->openable()
                            ->helperText('PNG, JPG or WebP, up to 8 MB. Wide 16:9 screenshots fit best.')
                            ->saveUploadedFileUsing(fn (UploadedFile $file): string => app(ImageOptimizer::class)->store($file, 'projects/images'))
                            ->required(),
                        TextInput::make('caption')
                            ->helperText('Shown under the image and read out by screen readers.')
                            ->required()
                            ->maxLength(160),
                    ])
                    ->columns(2)
                    ->defaultItems(0)
                    ->reorderable()
                    ->addActionLabel('Add image')
                    ->columnSpanFull(),
                TextEditor::make('summary')->label('App summary')->required(),
                TextEditor::make('description')
                    ->label('Longer description')
                    ->helperText('Shown on the project page only. Leave empty to hide it.'),
                TextEditor::make('e2e_note')
                    ->label('E2E suite note')
                    ->helperText('Shown in a panel on the project page. Leave empty to hide the panel.'),
                TagsInput::make('tags')->label('Stack tags')->reorderable()->columnSpanFull(),
                TextInput::make('app_repo_url')->label('App repo URL')->url()->maxLength(255),
                TextInput::make('e2e_repo_url')->label('E2E suite URL')->url()->maxLength(255),
                TextInput::make('live_demo_url')
                    ->label('Live demo URL')
                    ->helperText('Leave empty to hide the link.')
                    ->url()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->wrap(),
                TextColumn::make('tags')->badge()->limitList(3)->wrap(),
                ToggleColumn::make('is_published')->label('On the page'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
