<?php

namespace App\Filament\Resources\Projects;

use App\Filament\Fields\TextEditor;
use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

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
                TextInput::make('title')->required()->maxLength(255)->columnSpanFull(),
                TextEditor::make('summary')->label('App summary')->required(),
                TextEditor::make('e2e_note')
                    ->label('E2E suite note')
                    ->helperText('Shown in the inner panel. Leave empty to hide the panel.'),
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
            'index' => ManageProjects::route('/'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [];
    }
}
