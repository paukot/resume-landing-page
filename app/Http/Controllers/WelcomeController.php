<?php

namespace App\Http\Controllers;

use App\Http\Resources\PageContentResource;
use App\Http\Resources\ProjectCardResource;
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
            'title' => $content->meta_title,
            'content' => PageContentResource::make($content)->resolve(),
            'projects' => ProjectCardResource::collection(Project::query()->published()->get())->resolve(),
        ])->withViewData([
            'siteName' => $content->name,
            'metaTitle' => $content->meta_title,
            'metaDescription' => $content->meta_description,
        ]);
    }
}
