<?php

use App\Models\PageContent;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

it('returns 404 for hidden and unknown projects', function () {
    Project::factory()->unpublished()->create(['slug' => 'hidden']);

    $this->get('/projects/hidden')->assertNotFound();
    $this->get('/projects/unknown')->assertNotFound();
});

it('strips unsafe markup from the longer description', function () {
    Project::factory()->create([
        'slug' => 'app',
        'description' => '<p onclick="alert(1)"><strong>Bold</strong></p><script>alert(1)</script>',
    ]);

    $this->get('/projects/app')->assertInertia(fn (Assert $page) => $page
        ->where('project.description', fn (string $html) => str_contains($html, '<strong>Bold</strong>')
            && ! preg_match('/script|onclick/i', $html))
    );
});

it('describes the project for link previews', function () {
    PageContent::current()->update(['name' => 'New name']);
    Project::factory()->create(['slug' => 'app', 'title' => 'My App', 'summary' => '<p>First.</p><p>Second.</p>']);

    $this->get('/projects/app')
        ->assertSee('<title>My App | New name</title>', false)
        ->assertSee('<meta property="og:title" content="My App | New name">', false)
        ->assertSee('<meta property="og:description" content="First. Second.">', false)
        ->assertSee('<meta property="og:url" content="'.url('/projects/app').'">', false);
});

it('gives every project its own address and keeps it when the title changes', function () {
    [$first, $second] = Project::factory()->count(2)->create(['title' => 'Same Title']);

    $first->update(['title' => 'Renamed']);

    expect($first->refresh()->slug)->toBe('same-title')
        ->and($second->slug)->toBe('same-title-2');
});

it('gives existing projects an address when migrating', function () {
    Project::query()->delete();
    $migration = require database_path('migrations/2026_12_28_130000_add_page_fields_to_projects_table.php');
    $migration->down();
    DB::table('projects')->insert([
        ['id' => 101, 'title' => 'Old App', 'summary' => '<p>Text</p>'],
        ['id' => 102, 'title' => 'Old App', 'summary' => '<p>Text</p>'],
    ]);

    $migration->up();

    expect(DB::table('projects')->orderBy('id')->pluck('slug')->all())->toBe(['old-app', 'old-app-102']);
});
