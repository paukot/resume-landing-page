<?php

namespace App\Services;

use Dom\HTMLDocument;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Support\Str;

/**
 * Turns text written in the admin into HTML that is safe to print on the public page.
 */
class TextRenderer
{
    /**
     * One-line headline, where *asterisks* mark the emphasised words.
     */
    public function headline(string $text): string
    {
        $html = Str::inlineMarkdown($text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        return trim(strip_tags($html, ['em', 'strong']));
    }

    /**
     * Rich editor content, sanitized, with external links opening safely in a new tab.
     */
    public function richText(?string $content): ?string
    {
        if (blank($content)) {
            return null;
        }

        $html = RichContentRenderer::make($content)->toHtml();

        if (blank(strip_tags($html))) {
            return null;
        }

        $document = HTMLDocument::createFromString('<!DOCTYPE html><body>'.$html, LIBXML_NOERROR, 'UTF-8');

        foreach ($document->querySelectorAll('a[href^="http"]') as $link) {
            $link->setAttribute('target', '_blank');
            $link->setAttribute('rel', 'noopener noreferrer');
        }

        return $document->body?->innerHTML;
    }
}
