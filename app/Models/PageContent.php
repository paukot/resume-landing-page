<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * All editable text on the public page. The table always holds exactly one row, created by its migration.
 *
 * @property int $id
 * @property string $name
 * @property string $meta_title
 * @property string|null $meta_description
 * @property string $hero_headline
 * @property string|null $hero_subhead
 * @property string $about_heading
 * @property string|null $about_text
 * @property list<array{label: string, items: list<string>}>|null $stack_groups
 * @property string $projects_heading
 * @property string $contact_heading
 * @property string|null $contact_text
 * @property string $email
 * @property string|null $github_url
 * @property string|null $linkedin_url
 */
class PageContent extends Model
{
    protected $fillable = [
        'name',
        'meta_title',
        'meta_description',
        'hero_headline',
        'hero_subhead',
        'about_heading',
        'about_text',
        'stack_groups',
        'projects_heading',
        'contact_heading',
        'contact_text',
        'email',
        'github_url',
        'linkedin_url',
    ];

    protected function casts(): array
    {
        return [
            'stack_groups' => 'array',
        ];
    }

    public static function current(): self
    {
        return self::query()->firstOrFail();
    }
}
