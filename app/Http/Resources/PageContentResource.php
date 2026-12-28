<?php

namespace App\Http\Resources;

use App\Models\PageContent;
use App\Services\TextRenderer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Matches `PageContent` in resources/js/types/portfolio.ts.
 *
 * @mixin PageContent
 */
class PageContentResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $text = app(TextRenderer::class);

        return [
            'name' => $this->name,
            'heroHeadline' => $text->headline($this->hero_headline),
            'heroSubhead' => $this->hero_subhead,
            'aboutHeading' => $text->headline($this->about_heading),
            'aboutText' => $text->richText($this->about_text),
            'stackGroups' => $this->stack_groups ?? [],
            'projectsHeading' => $text->headline($this->projects_heading),
            'contactHeading' => $text->headline($this->contact_heading),
            'contactText' => $text->richText($this->contact_text),
            'email' => $this->email,
            'githubUrl' => $this->github_url,
            'linkedinUrl' => $this->linkedin_url,
        ];
    }
}
