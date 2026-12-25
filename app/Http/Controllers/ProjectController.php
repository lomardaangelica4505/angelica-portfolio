<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    // Display the public portfolio
    public function portfolio()
    {
        return Inertia::render('Welcome', [
        'projects' => Project::latest()->get(),
        ]);
    }
    
    // Display all projects
    public function index()
    {
        return Inertia::render('Projects/Index', [
            'projects' => Project::latest()->get(),
        ]);
    }

    // Show the create project form
    public function create()
    {
        return Inertia::render('Projects/Create');
    }

    // Save a new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
        ]);

        Project::create($validated);

        return redirect()->route('projects.index');
    }

    // Display one project
    public function show(string $id)
    {
        return Inertia::render('Projects/Show', [
            'project' => Project::findOrFail($id),
        ]);
    }

    // Show the edit project form
    public function edit(string $id)
    {
        return Inertia::render('Projects/Edit', [
            'project' => Project::findOrFail($id),
        ]);
    }

    // Update a project
    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'project_url' => 'nullable|url|max:255',
        ]);

        $project->update($validated);

        return redirect()->route('projects.index');
    }

    // Delete a project
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        $project->delete();

        return redirect()->route('projects.index');
    }
}