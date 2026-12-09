<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Phase;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    public function allTasks()
    {
        $user = auth()->user();
        $tasks = $user->relatedTasks()
            ->with(['project', 'user', 'assignee'])
            ->latest()
            ->get();

        return view('tasks.allTasks', compact('tasks'));
    }

    public function index(Project $project)
    {
        $this->ensureCanView($project);
        $tasks = $project->tasks()->with(['user', 'assignee', 'phase'])->latest()->get();

        return view('tasks.index', compact('project', 'tasks'));
    }

    public function create(Project $project)
    {
        $this->ensureCanManage($project);
        $users = User::orderBy('name')->get();
        $phases = $project->phases;

        return view('tasks.create', compact('project', 'users', 'phases'));
    }

    public function createAll()
    {
        $projects = auth()->user()->visibleProjects()->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $phases = Phase::whereIn('project_id', $projects->pluck('id'))->orderBy('sort_order')->orderBy('id')->get();

        return view('tasks.create', ['project' => null, 'projects' => $projects, 'users' => $users, 'phases' => $phases]);
    }

    public function store(Project $project, TaskRequest $request)
    {
        $this->ensureCanManage($project);
        $validated = $request->validated();
        unset($validated['project_id']);
        $validated['user_id'] = auth()->id();
        $this->checkPhase($project, $validated);
        $validated['completed_at'] = $validated['status'] === 'completed' ? now() : null;
        $project->tasks()->create($validated);
        $this->addAssigneeToTeam($project, $validated['assigned_to'] ?? null);

        return redirect()->route('projects.tasks.index', $project)->with('success', 'Task created successfully.');
    }

    public function storeAll(TaskRequest $request)
    {
        $validated = $request->validated();
        $project = auth()->user()->visibleProjects()->findOrFail($validated['project_id']);
        $this->ensureCanManage($project);
        unset($validated['project_id']);
        $validated['user_id'] = auth()->id();
        $this->checkPhase($project, $validated);
        $validated['completed_at'] = $validated['status'] === 'completed' ? now() : null;
        $project->tasks()->create($validated);
        $this->addAssigneeToTeam($project, $validated['assigned_to'] ?? null);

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
        $phases = $project->phases;

        return view('tasks.edit', compact('project', 'task', 'users', 'phases'));
    }

    public function update(Project $project, TaskRequest $request, Task $task)
    {
        $this->ensureTaskAccess($project, $task);
        $validated = $request->validated();
        unset($validated['project_id']);
        $this->checkPhase($project, $validated);
        $validated['completed_at'] = $validated['status'] === 'completed'
            ? ($task->completed_at ?? now())
            : null;
        $task->update($validated);
        $this->addAssigneeToTeam($project, $validated['assigned_to'] ?? null);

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
        abort_unless($task->project && auth()->user()->canManageProject($task->project), 403);
        $task->delete();

        return redirect()->route('tasks.allTasks')->with('success', 'Task deleted successfully.');
    }

    private function ensureCanView(Project $project): void
    {
        abort_unless(auth()->user()->canAccessProject($project), 403);
    }

    private function ensureCanManage(Project $project): void
    {
        abort_unless(auth()->user()->canManageProject($project), 403);
    }

    private function ensureTaskAccess(Project $project, Task $task): void
    {
        $this->ensureCanManage($project);
        abort_unless((int) $task->project_id === (int) $project->id, 404);
    }

    /** The chosen phase must belong to the same project as the task. */
    private function checkPhase(Project $project, array $validated): void
    {
        if (! empty($validated['phase_id'])
            && ! Phase::where('id', $validated['phase_id'])->where('project_id', $project->id)->exists()) {
            throw ValidationException::withMessages([
                'phase_id' => 'The selected phase does not belong to this project.',
            ]);
        }
    }

    /** Whoever gets a task becomes part of the project team. */
    private function addAssigneeToTeam(Project $project, $assigneeId): void
    {
        if ($assigneeId && (int) $assigneeId !== (int) $project->user_id) {
            $project->members()->syncWithoutDetaching([(int) $assigneeId]);
        }
    }
}
