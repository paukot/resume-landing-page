<?php

namespace App\Models;

use App\Services\ImageOptimizer;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $summary
 * @property string|null $description
 * @property string|null $e2e_note
 * @property list<string>|null $tags
 * @property array<array{path: string, caption: string, preview?: string|null}>|null $images
 * @property string|null $app_repo_url
 * @property string|null $e2e_repo_url
 * @property string|null $live_demo_url
 * @property int $sort_order
 * @property bool $is_published
 */
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'summary',
        'description',
        'e2e_note',
        'tags',
        'images',
        'app_repo_url',
        'e2e_repo_url',
        'live_demo_url',
        'sort_order',
        'is_published',
    ];

    protected static function booted(): void
    {
        static::saving(function (Project $project): void {
            if (blank($project->slug)) {
                $project->slug = $project->freeSlug();
            }

            if ($project->images && $project->isDirty('images')) {
                $project->images = array_map(fn (array $image): array => [
                    ...$image,
                    'preview' => app(ImageOptimizer::class)->preview($image['path']),
                ], array_values($project->images));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'images' => 'array',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * @return list<array{url: string, caption: string, preview: string|null}>
     */
    public function publicImages(): array
    {
        return array_map(fn (array $image): array => [
            'url' => Storage::disk('public')->url($image['path']),
            'caption' => $image['caption'],
            'preview' => $image['preview'] ?? null,
        ], array_values($this->images ?? []));
    }

    private function freeSlug(): string
    {
        $base = Str::slug($this->title) ?: 'project';
        $slug = $base;

        for ($number = 2; static::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists(); $number++) {
            $slug = "{$base}-{$number}";
        }

        return $slug;
    }

    /**
     * @param  Builder<Project>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }
}
