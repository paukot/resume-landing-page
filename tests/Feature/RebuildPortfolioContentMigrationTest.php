<?php

use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

it('keeps old projects in English as unpublished drafts and drops the old resume tables', function () {
    // Arrange: go back to the schema from before the migration.
    Schema::drop('page_contents');
    Schema::drop('projects');
    foreach (['create_projects_table', 'add_media_and_content_to_projects_table', 'create_general_information_table'] as $name) {
        (require glob(database_path("migrations/*_{$name}.php"))[0])->up();
    }
    DB::table('projects')->insert([
        'title' => json_encode(['en' => 'Old app', 'pl' => 'Stara aplikacja']),
        'tagline' => '{}',
        'category' => '{}',
        'description' => json_encode(['en' => 'Uses <b> & more', 'pl' => 'Opis']),
        'technologies' => json_encode(['PHP']),
        'github_url' => 'https://github.com/example/old',
    ]);

    // Act
    (require database_path('migrations/2026_12_28_120000_rebuild_portfolio_content.php'))->up();

    // Assert
    $old = Project::query()->where('title', 'Old app')->sole();

    expect($old->is_published)->toBeFalse()
        ->and($old->summary)->toBe('<p>Uses &lt;b&gt; &amp; more</p>')
        ->and($old->tags)->toBe(['PHP'])
        ->and($old->app_repo_url)->toBe('https://github.com/example/old')
        ->and(Project::query()->published()->pluck('title')->all())->toBe(['Meridian Portal', 'Green Veil Shop'])
        ->and(Schema::hasTable('general_information'))->toBeFalse();
});
