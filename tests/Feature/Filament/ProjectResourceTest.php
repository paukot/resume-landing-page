<?php

use App\Filament\Resources\Projects\Pages\ManageProjects;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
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

it('adds a project after the existing ones and shows every field on the public page', function () {
    Project::factory()->create(['sort_order' => 15]);

    Livewire::test(ManageProjects::class)
        ->callAction('create', [
            'is_published' => true,
            'title' => 'New App',
            'summary' => '<p>New <em>summary</em></p>',
            'e2e_note' => '<p>New note</p>',
            'tags' => ['Laravel', 'Pest'],
            'app_repo_url' => 'https://github.com/new/app',
            'e2e_repo_url' => 'https://github.com/new/app-e2e',
            'live_demo_url' => 'https://app.example.com',
        ])
        ->assertHasNoFormErrors()
        ->assertNotified();

    $project = Project::query()->where('title', 'New App')->sole();

    expect($project->sort_order)->toBe(16);

    $this->get('/')->assertInertia(fn (Assert $page) => $page
        ->where('projects.1', [
            'id' => $project->id,
            'title' => 'New App',
            'summary' => '<p>New <em>summary</em></p>',
            'e2eNote' => '<p>New note</p>',
            'tags' => ['Laravel', 'Pest'],
            'appRepoUrl' => 'https://github.com/new/app',
            'e2eRepoUrl' => 'https://github.com/new/app-e2e',
            'liveDemoUrl' => 'https://app.example.com',
        ])
    );
});

it('requires a title and summary and valid links', function () {
    Livewire::test(ManageProjects::class)
        ->callAction('create', ['title' => '', 'summary' => null, 'live_demo_url' => 'nope'])
        ->assertHasFormErrors(['title' => 'required', 'summary', 'live_demo_url' => 'url']);
});

it('edits a project', function () {
    $project = Project::factory()->create();

    Livewire::test(ManageProjects::class)
        ->callAction(TestAction::make(EditAction::class)->table($project), ['title' => 'Renamed', 'live_demo_url' => null])
        ->assertHasNoFormErrors();

    expect($project->refresh()->title)->toBe('Renamed');
});

it('hides, reorders and deletes projects', function () {
    [$first, $second, $third] = Project::factory()->count(3)->sequence(
        ['sort_order' => 1], ['sort_order' => 2], ['sort_order' => 3],
    )->create();

    Livewire::test(ManageProjects::class)
        ->call('updateTableColumnState', 'is_published', (string) $first->id, false)
        ->call('reorderTable', [(string) $third->id, (string) $second->id, (string) $first->id]);

    expect(Project::query()->published()->pluck('id')->all())->toBe([$third->id, $second->id]);

    Livewire::test(ManageProjects::class)
        ->callAction(TestAction::make(DeleteAction::class)->table($third));

    expect(Project::query()->published()->pluck('id')->all())->toBe([$second->id]);
});
