<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('theme::projects.index', [
            'projects' => Project::active()->ordered()->paginate(12),
            'seoOverrides' => ['fallback_title' => 'Dự án'],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Dự án', 'url' => url('/projects')],
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::active()->where('slug', $slug)->firstOrFail();

        return view('theme::projects.show', [
            'project' => $project,
            'related' => Project::active()->ordered()->whereKeyNot($project->getKey())->take(3)->get(),
            'seoModel' => $project,
            'seoOverrides' => ['fallback_title' => $project->name],
            'breadcrumbs' => [
                ['name' => 'Trang chủ', 'url' => url('/')],
                ['name' => 'Dự án', 'url' => url('/projects')],
                ['name' => $project->name, 'url' => url('/projects/' . $project->slug)],
            ],
        ]);
    }
}
