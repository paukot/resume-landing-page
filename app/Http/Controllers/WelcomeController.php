<?php

namespace App\Http\Controllers;

use App\Http\Resources\PageContentResource;
use App\Http\Resources\ProjectResource;
use App\Models\PageContent;
use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class WelcomeController extends Controller
{
    public function __invoke(): Response
    {
        $content = PageContent::current();

        return Inertia::render('Welcome', [
            'content' => PageContentResource::make($content)->resolve(),
            'projects' => ProjectResource::collection(Project::query()->published()->get())->resolve(),
        ])->withViewData([
            'siteName' => $content->name,
            'metaTitle' => $content->meta_title,
            'metaDescription' => $content->meta_description,
        ]);
    }
}
