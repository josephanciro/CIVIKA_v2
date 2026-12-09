<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\UploadedFile;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->visibleProjects()->orderBy('id')->get();

        return view('projects.index', ['projects' => $projects]);
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(ProjectRequest $request)
    {
        $validated = $request->validated();
        $image = $validated['project_image'] ?? null;
        unset($validated['project_image']);

        $validated['user_id'] = auth()->id();
        $project = Project::create($validated);

        if ($image instanceof UploadedFile) {
            $this->storeProjectImage($project, $image);
        }

        return redirect()->route('projects.index');
    }

    public function show(Project $project)
    {
        $this->ensureCanView($project);
        $projectImage = $project->files()->where('mime_type', 'like', 'image/%')->latest()->first();

        return view('projects.show', compact('project', 'projectImage'));
    }

    public function edit(Project $project)
    {
        $this->ensureCanManage($project);
        $projectImage = $project->files()->where('mime_type', 'like', 'image/%')->latest()->first();

        return view('projects.edit', compact('project', 'projectImage'));
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $this->ensureCanManage($project);
        $validated = $request->validated();
        $image = $validated['project_image'] ?? null;
        unset($validated['project_image']);

        $project->update($validated);

        if ($image instanceof UploadedFile) {
            $this->storeProjectImage($project, $image);
        }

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
        $project->delete();

        return redirect()->route('projects.index');
    }

    public function timeline(Project $project)
    {
        $this->ensureCanView($project);

        return view('projects.timeline', ['project' => $project]);
    }

    private function storeProjectImage(Project $project, UploadedFile $image): void
    {
        $path = $image->store('project-images', 'public');

        $project->files()->create([
            'user_id' => auth()->id(),
            'original_name' => $image->getClientOriginalName(),
            'path' => $path,
            'mime_type' => $image->getMimeType(),
            'size' => $image->getSize(),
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
