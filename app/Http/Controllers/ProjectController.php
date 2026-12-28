<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\PageContent;
use App\Models\Project;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function __invoke(Project $project): Response
    {
        abort_unless($project->is_published, 404);

        $name = PageContent::current()->name;
        $title = "{$project->title} | {$name}";

        return Inertia::render('Project', [
            'title' => $title,
            'name' => $name,
            'project' => ProjectResource::make($project)->resolve(),
        ])->withViewData([
            'siteName' => $name,
            'metaTitle' => $title,
            'metaDescription' => Str::of($project->summary)->replace('<', ' <')->stripTags()->squish()->limit(200)->toString(),
        ]);
    }
}
