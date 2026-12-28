<?php

namespace App\Filament\Resources\PageContents\Pages;

use App\Filament\Resources\PageContents\PageContentResource;
use App\Models\PageContent;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;

class EditPageContent extends EditRecord
{
    protected static string $resource = PageContentResource::class;

    public function mount(int|string|null $record = null): void
    {
        parent::mount(PageContent::current()->getKey());
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTitle(): string|Htmlable
    {
        return 'Page text';
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}
