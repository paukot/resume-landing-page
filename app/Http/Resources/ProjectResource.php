<?php

namespace App\Http\Resources;

use App\Models\Project;
use App\Services\TextRenderer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Matches `Project` in resources/js/types/portfolio.ts.
 *
 * @mixin Project
 */
class ProjectResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $text = app(TextRenderer::class);

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'summary' => $text->richText($this->summary),
            'description' => $text->richText($this->description),
            'e2eNote' => $text->richText($this->e2e_note),
            'tags' => $this->tags ?? [],
            'images' => $this->publicImages(),
            'appRepoUrl' => $this->app_repo_url,
            'e2eRepoUrl' => $this->e2e_repo_url,
            'liveDemoUrl' => $this->live_demo_url,
        ];
    }
}
