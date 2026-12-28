<?php

use App\Filament\Resources\PageContents\PageContentResource;
use App\Filament\Resources\PageContents\Pages\EditPageContent;
use App\Models\PageContent;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Inertia\Testing\AssertableInertia as Assert;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('redirects guests to the login page', function () {
    auth()->logout();

    $this->get(PageContentResource::getUrl())->assertRedirect(filament()->getLoginUrl());
});

it('saves every field and shows it on the public page', function () {
    $undoRepeaterFake = Repeater::fake();

    Livewire::test(EditPageContent::class)
        ->fillForm([
            'name' => 'New Name',
            'meta_title' => 'New title',
            'meta_description' => 'New description',
            'hero_headline' => 'New *headline*',
            'hero_subhead' => 'New subhead',
            'about_heading' => 'New *about*',
            'about_text' => '<p>New <strong>about</strong> text</p>',
            'stack_groups' => [['label' => 'Tools', 'items' => ['Git', 'Docker']]],
            'projects_heading' => 'New *projects*',
            'contact_heading' => 'New *contact*',
            'contact_text' => '<p>New contact text</p>',
            'email' => 'new@example.com',
            'github_url' => 'https://github.com/new',
            'linkedin_url' => 'https://linkedin.com/in/new',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $undoRepeaterFake();

    expect(PageContent::count())->toBe(1);

    $this->get('/')
        ->assertSee('<title>New title</title>', false)
        ->assertSee('<meta name="description" content="New description">', false)
        ->assertInertia(fn (Assert $page) => $page
            ->where('content', [
                'name' => 'New Name',
                'heroHeadline' => 'New <em>headline</em>',
                'heroSubhead' => 'New subhead',
                'aboutHeading' => 'New <em>about</em>',
                'aboutText' => '<p>New <strong>about</strong> text</p>',
                'stackGroups' => [['label' => 'Tools', 'items' => ['Git', 'Docker']]],
                'projectsHeading' => 'New <em>projects</em>',
                'contactHeading' => 'New <em>contact</em>',
                'contactText' => '<p>New contact text</p>',
                'email' => 'new@example.com',
                'githubUrl' => 'https://github.com/new',
                'linkedinUrl' => 'https://linkedin.com/in/new',
            ])
        );
});

it('rejects missing required text and invalid contact details', function () {
    Livewire::test(EditPageContent::class)
        ->fillForm(['hero_headline' => '', 'email' => 'nope', 'github_url' => 'nope'])
        ->call('save')
        ->assertHasFormErrors(['hero_headline' => 'required', 'email' => 'email', 'github_url' => 'url']);
});
