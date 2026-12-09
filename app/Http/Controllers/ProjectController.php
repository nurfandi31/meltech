<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(Request $request): Response
    {
        $sector = $request->query('sektor');
        $search = $request->query('q');

        $projects = Project::query()
            ->published()
            ->when($sector, fn ($query) => $query->where('sector', $sector))
            ->when($search, fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->orderBy('sort')
            ->paginate(9)
            ->withQueryString();

        return Inertia::render('Projects', [
            'projects' => $projects,
            'sectors' => Project::published()->whereNotNull('sector')->distinct()->orderBy('sector')->pluck('sector'),
            'filters' => ['sektor' => $sector, 'q' => $search],
        ]);
    }

    public function show(Project $project): Response
    {
        abort_unless($project->is_published, 404);

        return Inertia::render('ProjectShow', [
            'project' => $project,
            'related' => Project::published()
                ->whereKeyNot($project->id)
                ->orderBy('sort')
                ->take(3)
                ->get(),
        ]);
    }
}
