<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $projects = $user->visibleProjects()->withCount('tasks')->latest()->get();
        $userTasks = $user->relatedTasks();
        $taskCount = (clone $userTasks)->count();
        $tasks = (clone $userTasks)
            ->whereNotIn('status', ['completed', 'Completed'])
            ->with(['project', 'user', 'assignee'])
            ->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('due_date')
            ->take(5)
            ->get();

        return view('dashboard.index', compact('projects', 'tasks', 'taskCount'));
    }
}
