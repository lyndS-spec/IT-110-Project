<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;
use App\Http\Requests\StoreProjectRequest;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('ManageProjects', [
            'projects' => Project::latest('id')->get(),
        ]);
    }

    public function store(StoreProjectRequest $request): RedirectResponse{
        Project::create($request->validated());
        return back();
    }

    public function update(StoreProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return back();
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return back();
    }
}
