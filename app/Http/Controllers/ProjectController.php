<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::with('tasks')->where('user_id', auth()->id())->get();
        return Inertia('projects/index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia('projects/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        $request->validated();

        auth()->user()->projects()->create($request->only('name'));

        return to_route('projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load('tasks');
        return Inertia('projects/show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        if($project->user_id !== auth()->id()){
            abort(403, 'Unauthorized');
        }
        return Inertia('projects/edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        $request->validated();

        if($project->user_id !== auth()->id()){
            abort(403, 'Unauthorized');
        }

        $project->update($request->only('name'));

        return to_route('projects.index')->with('success', 'Project updated successfully.'); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if($project->user_id !== auth()->id()){
            abort(403, 'Unauthorized');
        }

        $project->delete();

        return to_route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
