<?php

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;

beforeEach(function () {
    Project::query()->delete();
    $this->actingAs(User::factory()->create());
});

it('redirects guests to the login page', function () {
    auth()->logout();

    $this->get(ProjectResource::getUrl())->assertRedirect(filament()->getLoginUrl());
});

it('adds a project after the existing ones and shows every field on the public pages', function () {
    Storage::fake('public');
    Project::factory()->create(['sort_order' => 15]);

    Livewire::test(CreateProject::class)
        ->fillForm([
            'is_published' => true,
            'title' => 'New App',
            'summary' => '<p>New <em>summary</em></p>',
            'description' => '<p>Longer <strong>story</strong></p>',
            'images' => [
                ['path' => [UploadedFile::fake()->image('home.png')], 'caption' => 'Home page'],
                ['path' => [UploadedFile::fake()->image('list.png')], 'caption' => 'Product list'],
            ],
            'e2e_note' => '<p>New note</p>',
            'tags' => ['Laravel', 'Pest'],
            'app_repo_url' => 'https://github.com/new/app',
            'e2e_repo_url' => 'https://github.com/new/app-e2e',
            'live_demo_url' => 'https://app.example.com',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $project = Project::query()->where('title', 'New App')->sole();
    $images = $project->publicImages();

    expect($project->sort_order)->toBe(16)
        ->and(array_column($images, 'caption'))->toBe(['Home page', 'Product list'])
        ->and($images[0]['url'])->toEndWith('.webp')
        ->and($images[0]['preview'])->toStartWith('data:image/webp;base64,');
    Storage::disk('public')->assertExists(array_column($project->images, 'path'));

    $this->get('/')->assertInertia(fn (Assert $page) => $page
        ->where('projects.1', [
            'id' => $project->id,
            'slug' => 'new-app',
            'title' => 'New App',
            'summary' => '<p>New <em>summary</em></p>',
            'tags' => ['Laravel', 'Pest'],
            'cover' => $images[0],
        ])
    );

    $this->get('/projects/new-app')->assertInertia(fn (Assert $page) => $page
        ->component('Project')
        ->where('project', fn ($props) => collect($props)->sortKeys()->all() === collect([
            'id' => $project->id,
            'slug' => 'new-app',
            'title' => 'New App',
            'summary' => '<p>New <em>summary</em></p>',
            'description' => '<p>Longer <strong>story</strong></p>',
            'e2eNote' => '<p>New note</p>',
            'tags' => ['Laravel', 'Pest'],
            'images' => $images,
            'appRepoUrl' => 'https://github.com/new/app',
            'e2eRepoUrl' => 'https://github.com/new/app-e2e',
            'liveDemoUrl' => 'https://app.example.com',
        ])->sortKeys()->all())
    );
});

it('rejects a page address that is taken or not usable in a link', function (string $slug, string $rule) {
    Project::factory()->create(['slug' => 'taken']);

    Livewire::test(CreateProject::class)
        ->fillForm(['title' => 'New App', 'summary' => '<p>Text</p>', 'slug' => $slug])
        ->call('create')
        ->assertHasFormErrors(['slug' => $rule]);
})->with([
    'taken' => ['taken', 'unique'],
    'spaces and capitals' => ['My App', 'regex'],
]);

it('requires a title and summary and valid links', function () {
    Livewire::test(CreateProject::class)
        ->fillForm(['title' => '', 'summary' => null, 'live_demo_url' => 'nope'])
        ->call('create')
        ->assertHasFormErrors(['title' => 'required', 'summary', 'live_demo_url' => 'url']);
});

it('edits a project', function () {
    $project = Project::factory()->create();

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['title' => 'Renamed', 'live_demo_url' => null])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($project->refresh()->title)->toBe('Renamed');
});

it('hides, reorders and deletes projects', function () {
    [$first, $second, $third] = Project::factory()->count(3)->sequence(
        ['sort_order' => 1], ['sort_order' => 2], ['sort_order' => 3],
    )->create();

    Livewire::test(ListProjects::class)
        ->call('updateTableColumnState', 'is_published', (string) $first->id, false)
        ->call('reorderTable', [(string) $third->id, (string) $second->id, (string) $first->id]);

    expect(Project::query()->published()->pluck('id')->all())->toBe([$third->id, $second->id]);

    Livewire::test(ListProjects::class)
        ->callAction(TestAction::make(DeleteAction::class)->table($third));

    expect(Project::query()->published()->pluck('id')->all())->toBe([$second->id]);
});
