<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->createPageContents();
        $this->rebuildProjects();

        foreach ([
            'general_information',
            'experiences',
            'education',
            'skill_categories',
            'quick_stats',
            'languages',
            'section_settings',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    public function down(): void
    {
        throw new RuntimeException('The old resume tables were dropped. Restore a database backup instead.');
    }

    private function createPageContents(): void
    {
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('meta_title');
            $table->text('meta_description')->nullable();
            $table->string('hero_headline');
            $table->text('hero_subhead')->nullable();
            $table->string('about_heading');
            $table->text('about_text')->nullable();
            $table->json('stack_groups')->nullable();
            $table->string('projects_heading');
            $table->string('contact_heading');
            $table->text('contact_text')->nullable();
            $table->string('email');
            $table->string('github_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->timestamps();
        });

        DB::table('page_contents')->insert([
            'name' => 'Paulina Kot',
            'meta_title' => 'Paulina Kot | PHP / Laravel and Playwright',
            'meta_description' => 'Software engineer with 3.5+ years of commercial PHP and Laravel experience, working across APIs, databases, and Playwright TypeScript automation.',
            'hero_headline' => 'Building reliable web backends and *end-to-end* tests.',
            'hero_subhead' => 'Software engineer with 3.5+ years of commercial PHP and Laravel experience, working across APIs, databases, and Playwright TypeScript automation.',
            'about_heading' => 'About me',
            'about_text' => "<p>I'm a software engineer with 3.5+ years of commercial experience building and maintaining web applications in PHP and Laravel—working across REST APIs, payment integrations, database performance, and Linux/Docker environments.</p>"
                .'<p>Alongside backend development, I focus on automated testing—combining PHPUnit and Pest at the application layer with Playwright and TypeScript for dependable end-to-end browser coverage.</p>',
            'stack_groups' => json_encode([
                ['label' => 'Backend', 'items' => ['PHP', 'Laravel', 'MySQL', 'Redis', 'REST APIs', 'OpenAPI']],
                ['label' => 'Testing', 'items' => ['Playwright', 'TypeScript', 'PHPUnit', 'Pest']],
                ['label' => 'Infrastructure & Frontend', 'items' => ['Docker', 'Linux', 'Nginx', 'CI/CD', 'Git', 'Vue.js', 'Inertia.js']],
            ]),
            'projects_heading' => 'My projects',
            'contact_heading' => "Let's *connect.*",
            'contact_text' => '<p>Open to remote / B2B opportunities in PHP/Laravel backend development and Playwright TypeScript test automation—or feel free to reach out.</p>',
            'email' => 'contact@paulinakot.dev',
            'github_url' => 'https://github.com/paukot',
            'linkedin_url' => 'https://linkedin.com/in/paulikot',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Existing projects keep their English text, tags and links, but start unpublished after the two new ones.
     */
    private function rebuildProjects(): void
    {
        $oldProjects = DB::table('projects')->orderBy('sort_order')->orderBy('id')->get();

        Schema::drop('projects');
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('summary');
            $table->text('e2e_note')->nullable();
            $table->json('tags')->nullable();
            $table->string('app_repo_url')->nullable();
            $table->string('e2e_repo_url')->nullable();
            $table->string('live_demo_url')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        foreach ($this->newProjects() as $index => $project) {
            DB::table('projects')->insert([
                ...$project,
                'tags' => json_encode($project['tags']),
                'sort_order' => $index + 1,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($oldProjects as $index => $project) {
            DB::table('projects')->insert([
                'title' => $this->english($project->title),
                'summary' => '<p>'.e($this->english($project->description)).'</p>',
                'tags' => $project->technologies,
                'app_repo_url' => $project->github_url,
                'live_demo_url' => $project->live_url,
                'sort_order' => count($this->newProjects()) + $index + 1,
                'is_published' => false,
                'created_at' => $project->created_at,
                'updated_at' => now(),
            ]);
        }
    }

    private function english(string $translations): string
    {
        $decoded = json_decode($translations, true);

        if (! is_array($decoded)) {
            return $translations;
        }

        return (string) ($decoded['en'] ?? reset($decoded));
    }

    /**
     * @return list<array{title: string, summary: string, e2e_note: string, tags: list<string>, app_repo_url: string, e2e_repo_url: string, live_demo_url: string|null}>
     */
    private function newProjects(): array
    {
        return [
            [
                'title' => 'Meridian Portal',
                'summary' => '<p>Wholesale ordering portal where companies buy at contract prices, request quotes, and order against a credit limit. Built with Laravel, Inertia/Vue, and PostgreSQL.</p>',
                'e2e_note' => "<p>Suite in progress. Planned coverage: quotes, orders, credit limits, and keeping each company's data separate.</p>",
                'tags' => ['Laravel', 'Vue / Inertia', 'PostgreSQL', 'Pest', 'Playwright', 'TypeScript'],
                'app_repo_url' => 'https://github.com/paukot/meridian-portal',
                'e2e_repo_url' => 'https://github.com/paukot/meridian-portal-e2e',
                'live_demo_url' => null,
            ],
            [
                'title' => 'Green Veil Shop',
                'summary' => '<p>Full-stack e-commerce platform built with Laravel, Inertia/Vue, and FilamentPHP—featuring catalog filtering, guest and authenticated carts, promo codes, order tracking, and webhook-driven Stripe Checkout backed by a Pest test suite.</p>',
                'e2e_note' => '<p>Covers browsing, filters, bag and promo logic, checkout, and accounts. It found nine bugs in the shop, all since fixed.</p>',
                'tags' => ['Laravel', 'Vue / Inertia', 'FilamentPHP', 'Stripe', 'Pest', 'Playwright', 'TypeScript'],
                'app_repo_url' => 'https://github.com/paukot/green-veil-shop',
                'e2e_repo_url' => 'https://github.com/paukot/green-veil-shop-e2e',
                'live_demo_url' => 'https://greenveil.paulinakot.dev',
            ],
        ];
    }
};
