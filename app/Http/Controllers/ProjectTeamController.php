<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectTeamController extends Controller
{
    public function index(Project $project)
    {
        abort_unless(auth()->user()->canAccessProject($project), 403);

        $owner = $project->user;
        $members = $project->members()->orderBy('name')->get();
        $available = User::whereNotIn('id', $members->pluck('id')->push($project->user_id)->all())
            ->orderBy('name')
            ->get();

        return view('projects.team', compact('project', 'owner', 'members', 'available'));
    }

    public function store(Request $request, Project $project)
    {
        abort_unless(auth()->user()->canManageProject($project), 403);

        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if ((int) $validated['user_id'] !== (int) $project->user_id) {
            $project->members()->syncWithoutDetaching([(int) $validated['user_id']]);
        }

        $name = User::findOrFail($validated['user_id'])->name;

        return redirect()->route('projects.team.index', $project)
            ->with('success', $name . ' was added to the team.');
    }

    public function destroy(Project $project, User $user)
    {
        abort_unless(auth()->user()->canManageProject($project), 403);

        $project->members()->detach($user->id);
        $project->tasks()->where('assigned_to', $user->id)->update(['assigned_to' => null]);

        return redirect()->route('projects.team.index', $project)
            ->with('success', $user->name . ' was removed from the team.');
    }
}