<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Project> */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'summary' => '<p>'.$this->faker->paragraph().'</p>',
            'e2e_note' => '<p>'.$this->faker->sentence().'</p>',
            'tags' => ['Laravel', 'Playwright'],
            'app_repo_url' => $this->faker->url(),
            'e2e_repo_url' => $this->faker->url(),
            'live_demo_url' => null,
            'sort_order' => $this->faker->numberBetween(10, 100),
            'is_published' => true,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
