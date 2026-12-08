<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;

class TaskController extends Controller
{
    public function allTasks()
    {
        $tasks = auth()->user()->tasks()->with(['project', 'user'])->latest()->get();

        return view('tasks.allTasks', compact('tasks'));
    }

    public function index(Project $project)
    {
        $this->ensureProjectAccess($project);
        $tasks = $project->tasks()->with('user')->latest()->get();

        return view('tasks.index', compact('project', 'tasks'));
    }

    public function create(Project $project)
    {
        $this->ensureProjectAccess($project);
        $users = User::orderBy('name')->get();

        return view('tasks.create', compact('project', 'users'));
    }

    public function createAll()
    {
        $projects = auth()->user()->projects()->orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('tasks.create', ['project' => null, 'projects' => $projects, 'users' => $users]);
    }

    public function store(Project $project, TaskRequest $request)
    {
        $this->ensureProjectAccess($project);
        $validated = $request->validated();
        unset($validated['project_id']);
        $validated['completed_at'] = $validated['status'] === 'completed' ? now() : null;
        $project->tasks()->create($validated);

        return redirect()->route('projects.tasks.index', $project)->with('success', 'Task created successfully.');
    }

    public function storeAll(TaskRequest $request)
    {
        $validated = $request->validated();
        $project = auth()->user()->projects()->findOrFail($validated['project_id']);
        unset($validated['project_id']);
        $validated['completed_at'] = $validated['status'] === 'completed' ? now() : null;
        $project->tasks()->create($validated);

        return redirect()->route('tasks.allTasks')->with('success', 'Task created successfully.');
    }

    public function show(Project $project, Task $task)
    {
        $this->ensureTaskAccess($project, $task);

        return redirect()->route('projects.tasks.edit', [$project, $task]);
    }

    public function edit(Project $project, Task $task)
    {
        $this->ensureTaskAccess($project, $task);
        $users = User::orderBy('name')->get();

        return view('tasks.edit', compact('project', 'task', 'users'));
    }

    public function update(Project $project, TaskRequest $request, Task $task)
    {
        $this->ensureTaskAccess($project, $task);
        $validated = $request->validated();
        unset($validated['project_id']);
        $validated['completed_at'] = $validated['status'] === 'completed'
            ? ($task->completed_at ?? now())
            : null;
        $task->update($validated);

        return redirect()->route('projects.tasks.index', $project)->with('success', 'Task updated successfully.');
    }

    public function destroy(Project $project, Task $task)
    {
        $this->ensureTaskAccess($project, $task);
        $task->delete();

        return redirect()->route('projects.tasks.index', $project)->with('success', 'Task deleted successfully.');
    }

    public function destroyAll(Task $task)
    {
        abort_unless((int) $task->assigned_to === (int) auth()->id() || (int) $task->project?->user_id === (int) auth()->id(), 403);
        $task->delete();

        return redirect()->route('tasks.allTasks')->with('success', 'Task deleted successfully.');
    }

    private function ensureProjectAccess(Project $project): void
    {
        abort_unless((int) $project->user_id === (int) auth()->id(), 403);
    }

    private function ensureTaskAccess(Project $project, Task $task): void
    {
        $this->ensureProjectAccess($project);
        abort_unless((int) $task->project_id === (int) $project->id, 404);
    }
}
