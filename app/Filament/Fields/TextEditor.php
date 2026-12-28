<?php

namespace App\Filament\Fields;

use Filament\Forms\Components\RichEditor;

/**
 * Rich editor limited to the formatting the public page has styles for.
 */
class TextEditor
{
    public static function make(string $name): RichEditor
    {
        return RichEditor::make($name)
            ->toolbarButtons([
                ['bold', 'italic', 'link', 'code'],
                ['blockquote', 'bulletList', 'orderedList'],
                ['undo', 'redo'],
            ])
            ->columnSpanFull();
    }
}
