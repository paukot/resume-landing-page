<?php

namespace App\Http\Resources;

use App\Models\Project;
use App\Services\TextRenderer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Matches `ProjectSummary` in resources/js/types/portfolio.ts.
 *
 * @mixin Project
 */
class ProjectCardResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'summary' => app(TextRenderer::class)->richText($this->summary),
            'tags' => $this->tags ?? [],
            'cover' => $this->publicImages()[0] ?? null,
        ];
    }
}
