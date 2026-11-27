<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    // The list of programmes, newest ordering controlled from the panel
    public function index(): View
    {
        return view('pages.projects', [
            'projects' => Project::published()->ordered()->get(),
        ]);
    }

    // A single programme page. Unpublished programmes must not be reachable
    // by anyone who guesses the address.
    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        return view('pages.project-show', [
            'project' => $project,
            'projects' => Project::published()->ordered()->get(),
        ]);
    }
}
