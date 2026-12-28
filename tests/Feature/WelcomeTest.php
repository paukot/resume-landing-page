<?php

use App\Models\PageContent;
use App\Models\Project;
use Inertia\Testing\AssertableInertia as Assert;

it('sends the content from the brief on a fresh install', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<title>Paulina Kot | PHP / Laravel and Playwright</title>', false)
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('content.heroHeadline', 'Building reliable web backends and <em>end-to-end</em> tests.')
            ->where('content.email', 'contact@paulinakot.dev')
            ->has('content.stackGroups', 3)
            ->where('projects.0.title', 'Meridian Portal')
            ->where('projects.1.title', 'Green Veil Shop')
            ->has('projects', 2)
        );
});

it('exposes only the fields the page uses', function () {
    $this->get('/')->assertInertia(fn (Assert $page) => $page
        ->has('content', fn (Assert $content) => $content->hasAll([
            'name', 'heroHeadline', 'heroSubhead', 'aboutHeading', 'aboutText', 'stackGroups',
            'projectsHeading', 'contactHeading', 'contactText', 'email', 'githubUrl', 'linkedinUrl',
        ]))
        ->missing('auth')
    );
});

it('shows published projects in order and hides the rest', function () {
    Project::query()->delete();
    Project::factory()->create(['title' => 'Second', 'sort_order' => 2]);
    Project::factory()->create(['title' => 'First', 'sort_order' => 1]);
    Project::factory()->unpublished()->create(['title' => 'Hidden', 'sort_order' => 0]);

    $this->get('/')
        ->assertDontSee('Hidden')
        ->assertInertia(fn (Assert $page) => $page
            ->has('projects', 2)
            ->where('projects.0.title', 'First')
            ->where('projects.1.title', 'Second')
        );
});

it('keeps formatting but strips unsafe markup from admin text', function () {
    PageContent::current()->update([
        'hero_headline' => 'Hi *there* <img src=x onerror=alert(1)>',
        'about_text' => '<p onclick="alert(1)"><strong>Bold</strong> <a href="https://example.com">link</a>'
            .'<a href="javascript:alert(1)">bad</a></p><script>alert(1)</script><ul><li>Item</li></ul>',
    ]);

    $this->get('/')->assertInertia(fn (Assert $page) => $page
        ->where('content.heroHeadline', 'Hi <em>there</em>')
        ->where('content.aboutText', fn (string $html) => str_contains($html, '<strong>Bold</strong>')
            && str_contains($html, '<li>')
            && str_contains($html, 'href="https://example.com" target="_blank" rel="noopener noreferrer"')
            && ! preg_match('/script|onclick/i', $html))
    );
});

it('sends null for rich text left empty in the editor', function () {
    PageContent::current()->update(['contact_text' => '<p></p>']);

    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('content.contactText', null));
});

it('describes the page for link previews with the text from the admin', function () {
    PageContent::current()->update([
        'name' => 'New name',
        'meta_title' => 'New title',
        'meta_description' => 'New description',
    ]);

    $this->get('/')
        ->assertSee('<meta property="og:site_name" content="New name">', false)
        ->assertSee('<meta property="og:title" content="New title">', false)
        ->assertSee('<meta property="og:description" content="New description">', false)
        ->assertSee('<meta property="og:image" content="'.url('/share-preview.png').'">', false);

    expect(getimagesize(public_path('share-preview.png')))->toMatchArray([1200, 630, 'mime' => 'image/png']);
});
