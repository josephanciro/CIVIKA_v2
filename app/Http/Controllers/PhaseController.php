<?php

namespace App\Http\Controllers;

use App\Models\Phase;
use App\Models\Project;
use Illuminate\Http\Request;

class PhaseController extends Controller
{
    public function index(Project $project)
    {
        $this->ensureCanView($project);

        $phases = $project->phases()->with('tasks.assignee')->get();
        $unassignedTasks = $project->tasks()->whereNull('phase_id')->with('assignee')->get();

        return view('phases.index', compact('project', 'phases', 'unassignedTasks'));
    }

    public function store(Request $request, Project $project)
    {
        $this->ensureCanManage($project);

        $validated = $this->validatePhase($request);
        $validated['sort_order'] = ((int) Phase::where('project_id', $project->id)->max('sort_order')) + 1;
        $project->phases()->create($validated);

        return redirect()->route('projects.phases.index', $project)->with('success', 'Phase added.');
    }

    public function update(Request $request, Project $project, Phase $phase)
    {
        $this->ensureCanManage($project);
        $this->ensurePhaseBelongs($project, $phase);

        $phase->update($this->validatePhase($request));

        return redirect()->route('projects.phases.index', $project)->with('success', 'Phase updated.');
    }

    public function destroy(Project $project, Phase $phase)
    {
        $this->ensureCanManage($project);
        $this->ensurePhaseBelongs($project, $phase);

        $phase->tasks()->update(['phase_id' => null]); // tasks stay in the project
        $phase->delete();

        return redirect()->route('projects.phases.index', $project)->with('success', 'Phase deleted.');
    }

    private function validatePhase(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:start_date'],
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

    private function ensurePhaseBelongs(Project $project, Phase $phase): void
    {
        abort_unless((int) $phase->project_id === (int) $project->id, 404);
    }
}
