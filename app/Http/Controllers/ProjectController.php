<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $project = auth()->user()?->projects; 
        return view('projects.index', [
            'projects' => $project
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    public function store(ProjectRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        Project::create($validated);
        return redirect()->route('projects.index');
    }
    
    public function show(Project $project)
    {
        return view('projects.show', [
            'project' => $project
        ]);
    }

    public function edit(Project $project)
    {   
        return view('projects.edit', [
            'project' => $project
        ]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $validated = $request->validated();
        $project -> update($validated);
        return redirect()->route('projects.index');
    }

    public function confirmDelete(Project $project)
    {
        return view('projects.delete', ['project' => $project]);
    }

    public function destroy(Project $project)
    {
        $project -> delete();
        return redirect()->route('projects.index');
    }
    
    public function timeline(Project $project){
        return view('projects.timeline', [
            'project' => $project
        ]);
    }
}
