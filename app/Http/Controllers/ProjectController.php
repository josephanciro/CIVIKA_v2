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
        $project = auth()->user()->visibleProjects()->orderBy('id')->get();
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
        $this->ensureCanView($project);
        return view('projects.show', [
            'project' => $project
        ]);
    }

    public function edit(Project $project)
    {   
        $this->ensureCanManage($project);
        return view('projects.edit', [
            'project' => $project
        ]);
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $this->ensureCanManage($project);
        $validated = $request->validated();
        $project -> update($validated);
        return redirect()->route('projects.index');
    }

    public function confirmDelete(Project $project)
    {
        $this->ensureCanManage($project);
        return view('projects.delete', ['project' => $project]);
    }

    public function destroy(Project $project)
    {
        $this->ensureCanManage($project);
        $project -> delete();
        return redirect()->route('projects.index');
    }
    
    public function timeline(Project $project){
        $this->ensureCanView($project);
        return view('projects.timeline', [
            'project' => $project
        ]);
    }

    private function ensureCanView(Project $project): void
    {
        abort_unless(auth()->user()->canAccessProject($project), 403);
    }

    private function ensureCanManage(Project $project): void
    {
        abort_unless(auth()->user()->canManageProject($project), 403);
    }
}